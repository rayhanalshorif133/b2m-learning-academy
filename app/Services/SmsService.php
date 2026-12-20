<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Sends SMS through the driver set in config/services.php (SMS_DRIVER).
 *
 * - log:  writes the message to storage/logs/laravel.log (local development).
 * - http: sends a GET request to SMS_API_URL with the provider's query parameters.
 *         Most Bangladeshi gateways (BulkSMSBD, SSL Wireless, etc.) accept this shape;
 *         adjust the parameter names in send() to match your provider.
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
            'senderid' => $config['sender_id'],
            'number' => '88'.$phone,
            'message' => $message,
        ]);

        if ($response->failed()) {
            Log::error('[SMS] send failed', ['phone' => $phone, 'status' => $response->status(), 'body' => $response->body()]);

            throw new RuntimeException('SMS could not be sent.');
        }
    }

    public function logsOnly(): bool
    {
        return (config('services.sms.driver') ?? 'log') === 'log';
    }
}
