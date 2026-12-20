<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Sends SMS through the driver set in config/services.php (SMS_DRIVER).
 *
 * - log:  writes the message to storage/logs/laravel.log (local development).
 * - http: sends a GET request to SMS_API_URL (B2M bulk SMS gateway:
 *         https://bulk.b2m-tech.com/api/sendsms?api_key=..&mobile_number=8801XXXXXXXXX&message=..).
 *         Success: {"code":200,"msg":"Successful sent SMS.",...}
 */
class SmsService
{
    public function send(string $phone, string $message): void
    {
        $config = config('services.sms');

        if (($config['driver'] ?? 'log') === 'log') {
            Log::info("[SMS] to {$phone}: {$message}");

            return;
        }

        $response = Http::timeout(10)->get($config['api_url'], [
            'api_key' => $config['api_key'],
            'mobile_number' => '88'.$phone,
            'message' => $message,
        ]);

        if ($response->failed() || (int) $response->json('code') !== 200) {
            Log::error('[SMS] send failed', ['phone' => $phone, 'status' => $response->status(), 'body' => $response->body()]);

            throw new RuntimeException('SMS could not be sent.');
        }
    }

    public function logsOnly(): bool
    {
        return (config('services.sms.driver') ?? 'log') === 'log';
    }
}
