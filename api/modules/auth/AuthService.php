<?php

declare(strict_types=1);

namespace modules\auth;

use infra\Sms;
use modules\auth\AuthRepository;
use modules\users\UserMapper;
use modules\users\UserRepository;
use RuntimeException;

final class AuthService
{
    public function __construct(
        private UserRepository $userRepo,
        private AuthRepository $authRepo,
        private Sms $smsApi
    ) {}

    public function initiateOtp(string $phoneNumber): void
    {
        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        if ($this->authRepo->setOtp($phoneNumber, $otp)) {
            $this->smsApi->sendOtp($phoneNumber, $otp);
            return;
        }
        throw new RuntimeException('user not found');
    }

    /** @return array<string, mixed> */
    public function validateOtpAndReturnUserModel(string $phoneNumber, string $otp): array
    {
        $user = $this->userRepo->fetch(null, $phoneNumber);
        if ($user === null) {
            throw new RuntimeException('user not found');
        }
        if (!hash_equals((string) ($user['otp'] ?? ''), $otp)) {
            throw new RuntimeException('otp Missmatched');
        }
        $this->authRepo->clearOtp((int) $user['id']);
        return UserMapper::toDto($user);
    }
}
