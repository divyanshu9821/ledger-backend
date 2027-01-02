<?php
declare(strict_types=1);

namespace infra;

use RuntimeException;

final class Sms
{
    public static function sendOtp(string $phoneNumber, string $otp): void
    {
        self::send(
            $phoneNumber,
            "Your OTP for log in MakLife App is : {$otp}."
        );
    }

    public static function send(string $phoneNumber, string $message): void
    {
        $endpoint = "https://pixabits.ai/api/sms/send";
        $apiKey = "4f5efd0f16e58d4da5c9908590df1f1eb1c1b37a";

        if ($endpoint === '' || $apiKey === '') {
            throw new RuntimeException('SMS provider credentials are not configured.');
        }

        $payload = json_encode([
            'api_key' => $apiKey,
            'dltTemplateId' => '1207162366194576833',
            'senderId' => 'MAKLIF',
            'to' => "91{$phoneNumber}",
            'message' => $message,
            'filterDnd' => false
        ], JSON_THROW_ON_ERROR);

        $ch = curl_init($endpoint);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize SMS HTTP client.');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);

        $response = curl_exec($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException("SMS request failed: {$curlError}");
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new RuntimeException("SMS provider returned HTTP {$statusCode}.");
        }
    }
}
