<?php

declare(strict_types=1);

namespace modules\users;

use infra\mssql\Query;
use PDO;

final class UserRepository
{

    public function __construct(private PDO $pdo) {}

    /** @return array<string, mixed>|null */
    public function fetchByUserId(int|string $userId): ?array
    {
        return Query::one(
            $this->pdo,
            'SELECT * FROM users WHERE id = :id',
            ['id' => $userId]
        );
    }

    /** @return array<string, mixed>|null */
    public function fetchByPhoneNumber(string $phoneNumber): ?array
    {
        return Query::one(
            $this->pdo,
            'SELECT * FROM users WHERE phoneNumber = :phoneNumber',
            ['phoneNumber' => $phoneNumber]
        );
    }

    /** @return array<string, mixed>|null */
    public function fetch(int|string|null $userId, ?string $phoneNumber): ?array
    {
        return $userId !== null && $userId !== ''
            ? $this->fetchByUserId($userId)
            : $this->fetchByPhoneNumber((string)$phoneNumber);
    }
}
