<?php

declare(strict_types=1);

namespace modules\transactions;

use infra\mssql\Query;
use PDO;
use RuntimeException;
use Throwable;

final class TransactionRepository
{

    public function __construct(private PDO $pdo) {}
    /**
     * @return array{deductionAmount: float, netPayable: float}
     */
    private static function getDeduction(float $amount, float $deductionPercentage): array
    {
        $deductionAmount = ($amount * $deductionPercentage) / 100;
        return [
            'deductionAmount' => $deductionAmount,
            'netPayable' => $amount - $deductionAmount,
        ];
    }

    private function updateClientsBalance(?int $payerId, int $payeeId, float $amount): void
    {
        if ($payerId !== null) {
            $debited = Query::execute(
                $this->pdo,
                'UPDATE clients SET balance = balance - :amount WHERE id = :payerId AND balance >= :amount',
                [
                    'amount' => $amount,
                    'payerId' => $payerId,
                ]
            );
            if ($debited === 0) {
                throw new RuntimeException('Insufficient payer balance or payer not found.');
            }
        }
        $credited = Query::execute(
            $this->pdo,
            'UPDATE clients SET balance = balance + :amount WHERE id = :payeeId',
            [
                'amount' => $amount,
                'payeeId' => $payeeId,
            ]
        );
        if ($credited === 0) {
            throw new RuntimeException('Payee not found.');
        }
    }

    /** @return array<string, mixed>|null */
    public function insert(
        int $actorId,
        ?int $payerId,
        int $payeeId,
        float $grossAmount,
        float $deductionPercentage
    ): ?array {
        $deduction = self::getDeduction($grossAmount, $deductionPercentage);
        $this->pdo->beginTransaction();
        try {
            $row = Query::one(
                $this->pdo,
                'INSERT INTO transactions (payerId, payeeId, grossAmount, deductionPercentage, deductionAmount, netPayable, createdBy)
                 OUTPUT INSERTED.id, INSERTED.payerId, INSERTED.payeeId, INSERTED.grossAmount, INSERTED.deductionPercentage, INSERTED.deductionAmount, INSERTED.netPayable, INSERTED.createdBy, INSERTED.createdAt
                 VALUES (:payerId, :payeeId, :grossAmount, :deductionPercentage, :deductionAmount, :netPayable, :createdBy)',
                [
                    'payerId' => $payerId,
                    'payeeId' => $payeeId,
                    'grossAmount' => $grossAmount,
                    'deductionPercentage' => $deductionPercentage,
                    'deductionAmount' => $deduction['deductionAmount'],
                    'netPayable' => $deduction['netPayable'],
                    'createdBy' => $actorId,
                ]
            );
            if ($row === null) {
                throw new RuntimeException('Failed to insert transaction.');
            }
            $this->updateClientsBalance($payerId, $payeeId, $deduction['netPayable']);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
        return TransactionMapper::toDto($row);
    }

    /** @return list<array<string, mixed>> */
    public function statementByClientId(int $clientId): array
    {
        $sql = "
            SELECT
                id,
                'sent' AS direction,
                payeeId AS counterPartyId,
                grossAmount,
                deductionPercentage,
                deductionAmount,
                netPayable,
                createdBy,
                createdAt
            FROM transactions
            WHERE payerId = :payerId

            UNION ALL

            SELECT
                id,
                'received' AS direction,
                payerId AS counterPartyId,
                grossAmount,
                deductionPercentage,
                deductionAmount,
                netPayable,
                createdBy,
                createdAt
            FROM transactions
            WHERE payeeId = :payeeId

            ORDER BY createdAt DESC, id DESC
        ";

        return Query::all($this->pdo, $sql, [
            'payerId' => $clientId,
            'payeeId' => $clientId
        ]);
    }
}
