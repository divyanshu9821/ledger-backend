<?php

namespace modules\transactions;

use modules\transactions\TransactionRepository;
use modules\transactions\TransactionMapper;
use RuntimeException;

final class TransactionService
{
    public function __construct(private TransactionRepository $transactionRepo) {}
    public function insert(
        int $actorId,
        ?int $payerId,
        int $payeeId,
        float $grossAmount,
        float $deductionPercentage
    ): array {
        $tx = $this->transactionRepo->insert(
            $actorId,
            $payerId,
            $payeeId,
            $grossAmount,
            $deductionPercentage
        );
        if ($tx === null) {
            throw new RuntimeException('Failed to insert transaction.');
        }
        return $tx;
    }

    public function statementByClientId(int $clientId): array
    {
        $rows = $this->transactionRepo->statementByClientId($clientId);
        return array_map(
            static fn(array $row): array => TransactionMapper::toDto($row),
            $rows
        );
    }
}
