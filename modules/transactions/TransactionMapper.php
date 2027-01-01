<?php
declare(strict_types=1);

namespace modules\transactions;

final class TransactionMapper
{
    /**
     * @param array<string, mixed> $rawTransactionRow
     * @return array<string, mixed>
     */
    public static function toDto(array $rawTransactionRow): array
    {
        $payeeId = isset($rawTransactionRow['payeeId']) ? (int) $rawTransactionRow['payeeId'] : null;
        $payerId = isset($rawTransactionRow['payerId']) && $rawTransactionRow['payerId'] !== null
            ? (int) $rawTransactionRow['payerId']
            : null;
        return [
            'id' => $rawTransactionRow['id'],
            'payeeId' => $payeeId,
            'payerId' => $payerId,
            'direction' => $rawTransactionRow['direction'] ?? '', // this comes when we get for the listing
            'counterPartyId' => $rawTransactionRow['counterPartyId'] ?? '', // this comes when we get for the listing, it will have either the payeeId or payerId
            'grossAmount' => $rawTransactionRow['grossAmount'],
            'deductionPercentage' => $rawTransactionRow['deductionPercentage'],
            'deductionAmount' => $rawTransactionRow['deductionAmount'],
            'netPayable' => $rawTransactionRow['netPayable'],
            'createdBy' => $rawTransactionRow['createdBy'],
            'createdAt' => $rawTransactionRow['createdAt']
        ];
    }
}