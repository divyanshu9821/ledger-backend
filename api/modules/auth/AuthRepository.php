<?php

declare(strict_types=1);

namespace modules\auth;

use infra\mssql\Query;
use PDO;

final class AuthRepository
{
    public function __construct(private PDO $pdo) {}
    public function setOtp(string $phoneNumber, string $otp): bool
    {
        $affected = Query::execute(
            $this->pdo,
            'UPDATE users SET otp = :otp WHERE phoneNumber = :phoneNumber',
            [
                'otp' => $otp,
                'phoneNumber' => $phoneNumber,
            ]
        );
        return $affected > 0;
    }

    public function clearOtp(int $userId): void
    {
        Query::execute(
            $this->pdo,
            'UPDATE users SET otp = NULL WHERE id = :id',
            ['id' => $userId]
        );
    }
}
