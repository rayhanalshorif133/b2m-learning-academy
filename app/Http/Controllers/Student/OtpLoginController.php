<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Throwable;

class OtpLoginController extends Controller
{
    private const OTP_TTL_MINUTES = 5;

    private const RESEND_COOLDOWN_SECONDS = 60;

    private const MAX_VERIFY_ATTEMPTS = 5;

    /** Step 1: name + phone -> send OTP. */
    public function send(Request $request, SmsService $sms): JsonResponse
    {
        $request->merge(['phone' => self::normalizePhone((string) $request->input('phone'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
        ], [
            'name.required' => 'আপনার নাম লিখুন।',
            'phone.required' => 'মোবাইল নম্বর লিখুন।',
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন (যেমন 01XXXXXXXXX)।',
        ]);

        $cooldownKey = 'otp-resend:'.$data['phone'];
        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            $seconds = RateLimiter::availableIn($cooldownKey);

            throw ValidationException::withMessages([
                'phone' => "আবার OTP পাঠাতে {$seconds} সেকেন্ড অপেক্ষা করুন।",
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        try {
            $sms->send($data['phone'], "{$otp} হলো আপনার B2M Learning Academy OTP কোড। মেয়াদ ".self::OTP_TTL_MINUTES.' মিনিট।');
        } catch (Throwable) {
            throw ValidationException::withMessages([
                'phone' => 'এই মুহূর্তে SMS পাঠানো যাচ্ছে না। একটু পরে আবার চেষ্টা করুন।',
            ]);
        }

        RateLimiter::hit($cooldownKey, self::RESEND_COOLDOWN_SECONDS);
        Cache::put(self::otpKey($data['phone']), [
            'hash' => Hash::make($otp),
            'name' => $data['name'],
            'attempts' => 0,
        ], now()->addMinutes(self::OTP_TTL_MINUTES));

        $response = [
            'message' => "{$data['phone']} নম্বরে OTP পাঠানো হয়েছে।",
            'phone' => $data['phone'],
            'resend_in' => self::RESEND_COOLDOWN_SECONDS,
        ];

        // No real SMS in local development: show the code in the popup so it can be tested.
        if ($sms->logsOnly() && config('app.debug')) {
            $response['dev_otp'] = $otp;
        }

        return response()->json($response);
    }

    /** Step 2: phone + OTP -> create the student account (first time) and log in. */
    public function verify(Request $request): JsonResponse
    {
        $request->merge(['phone' => self::normalizePhone((string) $request->input('phone'))]);

        $data = $request->validate([
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'OTP কোড লিখুন।',
            'otp.digits' => 'OTP কোড ৬ সংখ্যার।',
        ]);

        $key = self::otpKey($data['phone']);
        $pending = Cache::get($key);

        if (! $pending) {
            throw ValidationException::withMessages(['otp' => 'OTP-এর মেয়াদ শেষ। আবার OTP পাঠান।']);
        }

        if (! Hash::check($data['otp'], $pending['hash'])) {
            $pending['attempts']++;

            if ($pending['attempts'] >= self::MAX_VERIFY_ATTEMPTS) {
                Cache::forget($key);

                throw ValidationException::withMessages(['otp' => 'অনেকবার ভুল হয়েছে। আবার OTP পাঠান।']);
            }

            Cache::put($key, $pending, now()->addMinutes(self::OTP_TTL_MINUTES));

            throw ValidationException::withMessages(['otp' => 'OTP কোড সঠিক নয়।']);
        }

        Cache::forget($key);

        $user = User::firstOrCreate(
            ['phone' => $data['phone']],
            ['name' => $pending['name'], 'phone_verified_at' => now()],
        );

        if (! $user->hasRole('students') && ! $user->is_admin) {
            $user->assignRole('students');
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return response()->json([
            'message' => 'লগইন সফল হয়েছে।',
            'redirect' => route('student.dashboard'),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /** Accepts 01XXXXXXXXX, 8801XXXXXXXXX or +8801XXXXXXXXX (spaces/dashes allowed). */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '880')) {
            $digits = substr($digits, 2);
        }

        return $digits;
    }

    private static function otpKey(string $phone): string
    {
        return 'student-otp:'.$phone;
    }
}
