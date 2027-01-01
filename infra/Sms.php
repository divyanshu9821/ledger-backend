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
            "Your verification code is {$otp}."
        );
    }

    public static function send(string $phoneNumber, string $message): void
    {
        $endpoint = $_ENV['SMS_API_URL'] ?? getenv('SMS_API_URL') ?: '';
        $apiKey = $_ENV['SMS_API_KEY'] ?? getenv('SMS_API_KEY') ?: '';
        $senderId = $_ENV['SMS_SENDER_ID'] ?? getenv('SMS_SENDER_ID') ?: '';

        if ($endpoint === '' || $apiKey === '') {
            throw new RuntimeException('SMS provider credentials are not configured.');
        }

        $payload = json_encode([
            'to' => $phoneNumber,
            'message' => $message,
            'sender' => $senderId,
        ], JSON_THROW_ON_ERROR);

        $ch = curl_init($endpoint);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize SMS HTTP client.');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey,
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
