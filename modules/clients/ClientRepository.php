<?php

declare(strict_types=1);

namespace modules\clients;

use infra\mssql\Query;
use InvalidArgumentException;
use PDO;

final class ClientRepository
{
    private const UPDATABLE_COLUMNS = [
        'name',
        'phoneNumber',
        'canReceiveAnonymous',
        'address',
        'cityId',
        'stateId',
        'gst',
        'aadhar',
        'pan',
        'createdBy'
    ];

    public function __construct(private PDO $pdo) {}

    /** @return array<string, mixed>|null */
    public function create(
        string $name,
        string $phoneNumber,
        bool $canReceiveAnonymous,
        string $address,
        string $city,
        int $createdBy,
        string $state,
        ?string $gst = null,
        ?string $aadhar = null,
        ?string $pan = null
    ): ?array {
        $row = Query::one(
            $this->pdo,
            'INSERT INTO clients (name, phoneNumber, canReceiveAnonymous, address, city, state, gst, aadhar, pan, createdBy)
             OUTPUT INSERTED.id, INSERTED.name, INSERTED.phoneNumber, INSERTED.canReceiveAnonymous,
                    INSERTED.address, INSERTED.city, INSERTED.state, INSERTED.gst, INSERTED.aadhar, INSERTED.pan, INSERTED.createdBy
             VALUES (:name, :phoneNumber, :canReceiveAnonymous, :address, :city, :state, :gst, :aadhar, :pan, :createdBy)',
            [
                'name' => $name,
                'phoneNumber' => $phoneNumber,
                'canReceiveAnonymous' => $canReceiveAnonymous ? 1 : 0,
                'address' => $address,
                'city' => $city,
                'state' => $state,
                'gst' => $gst,
                'aadhar' => $aadhar,
                'pan' => $pan,
                'createdBy' => $createdBy
            ]
        );
        return $row === null ? null : ClientMapper::toDto($row);
    }

    /**
     * @param array<string, mixed> $updateData
     * @return array<string, mixed>|null
     */
    public function update(int $clientId, array $updateData): ?array
    {
        $assignments = [];
        $params = ['id' => $clientId];
        foreach ($updateData as $column => $value) {
            if (!in_array($column, self::UPDATABLE_COLUMNS, true)) {
                throw new InvalidArgumentException("Unsupported client column: {$column}");
            }
            $assignments[] = "{$column} = :{$column}";
            $params[$column] = is_bool($value) ? ($value ? 1 : 0) : $value;
        }
        if ($assignments === []) {
            return $this->getById($clientId);
        }
        $sql = sprintf(
            'UPDATE clients SET %s
             OUTPUT INSERTED.id, INSERTED.name, INSERTED.phoneNumber, INSERTED.canReceiveAnonymous,
                    INSERTED.address, INSERTED.cityId, INSERTED.stateId, INSERTED.gst, INSERTED.aadhar, INSERTED.pan, INSERTED.createdBy
             WHERE id = :id',
            implode(', ', $assignments)
        );
        $row = Query::one($this->pdo, $sql, $params);
        return $row === null ? null : ClientMapper::toDto($row);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $clientId): ?array
    {
        $row = Query::one(
            $this->pdo,
            'SELECT id, name, phoneNumber, canReceiveAnonymous, address, cityId, stateId, gst, aadhar, pan, createdBy
             FROM clients
             WHERE id = :id',
            ['id' => $clientId]
        );
        return $row === null ? null : ClientMapper::toDto($row);
    }

    public function list(int $limit = 50, int $offset = 0): array
    {
        $limit = max(1, min($limit, 500));
        $offset = max(0, $offset);

        $rows = Query::all(
            $this->pdo,
            'SELECT id, name, phoneNumber, canReceiveAnonymous, address, city, state, gst, aadhar, pan, createdBy
             FROM clients
             ORDER BY id DESC
             OFFSET :offset ROWS FETCH NEXT :limit ROWS ONLY',
            [
                'offset' => $offset,
                'limit' => $limit,
            ]
        );

        return array_map(
            static fn(array $row): array => ClientMapper::toDto($row),
            $rows
        );
    }
}
