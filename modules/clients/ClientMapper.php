<?php
declare(strict_types=1);

namespace modules\clients;

final class ClientMapper
{
    /**
     * @param array<string, mixed> $rawClientRow
     * @return array{
     *     id: mixed,
     *     name: mixed,
     *     phoneNumber: mixed,
     *     canReceiveAnonymous: mixed,
     *     address: mixed,
     *     cityId: mixed,
     *     stateId: mixed,
     *     gst: mixed,
     *     aadhar: mixed,
     *     pan: mixed
     * }
     */
    public static function toDto(array $rawClientRow): array
    {
        return [
            'id' => $rawClientRow['id'],
            'name' => $rawClientRow['name'],
            'phoneNumber' => $rawClientRow['phoneNumber'],
            'canReceiveAnonymous' => $rawClientRow['canReceiveAnonymous'],
            'address' => $rawClientRow['address'],
            'city' => $rawClientRow['city'],
            'state' => $rawClientRow['state'],
            'gst' => $rawClientRow['gst'],
            'aadhar' => $rawClientRow['aadhar'],
            'pan' => $rawClientRow['pan'],
        ];
    }
}