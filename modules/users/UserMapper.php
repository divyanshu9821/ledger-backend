<?php
declare(strict_types=1);

namespace modules\users;

final class UserMapper
{
    /**
     * @param array<string, mixed> $rawUserRow
     * @return array{
     *     id: mixed,
     *     canManageClients: mixed,
     *     canManageTransactions: mixed,
     *     phoneNumber: mixed
     * }
     */
    public static function toDto(array $rawUserRow): array
    {
        return [
            'id' => $rawUserRow['id'],
            'canManageClients' => $rawUserRow['canManageClients'],
            'canManageTransactions' => $rawUserRow['canManageTransactions'],
            'phoneNumber' => $rawUserRow['phoneNumber'],
        ];
    }
}