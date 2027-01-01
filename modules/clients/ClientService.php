<?php

declare(strict_types=1);

namespace modules\clients;

use InvalidArgumentException;
use RuntimeException;

final class ClientService
{
    public function __construct(private ClientRepository $clients) {}

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function create(int $actorUserId, array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $phoneNumber = preg_replace('/\D+/', '', (string) ($input['phoneNumber'] ?? '')) ?? '';

        if ($name === '') {
            throw new InvalidArgumentException('Client name is required.');
        }
        if (strlen($phoneNumber) !== 10) {
            throw new InvalidArgumentException('Valid 10-digit phone number is required.');
        }

        $client = $this->clients->create(
            name: $name,
            phoneNumber: $phoneNumber,
            canReceiveAnonymous: (bool) ($input['canReceiveAnonymous'] ?? false),
            address: trim((string) ($input['address'] ?? '')),
            city: trim((string) ($input['city'] ?? '')),
            state: trim((string) ($input['state'] ?? '')),
            gst: $this->nullableTrim($input['gst'] ?? null),
            aadhar: $this->nullableTrim($input['aadhar'] ?? $input['adhar'] ?? null),
            pan: $this->nullableTrim($input['pan'] ?? null),
            createdBy: $actorUserId,
        );

        if ($client === null) {
            throw new RuntimeException('Failed to create client.');
        }

        return $client;
    }

    private static function nullableTrim(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string) $value);
        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function update(int $clientId, array $input): array
    {
        $payload = [];

        foreach (['name', 'phoneNumber', 'address', 'city', 'state'] as $field) {
            if (array_key_exists($field, $input) && $input[$field] !== null) {
                $payload[$field] = trim((string) $input[$field]);
            }
        }
        if (array_key_exists('canReceiveAnonymous', $input) && $input['canReceiveAnonymous'] !== null) {
            $payload['canReceiveAnonymous'] = (bool) $input['canReceiveAnonymous'];
        }
        foreach (['gst', 'pan', 'aadhar'] as $docField) {
            if (array_key_exists($docField, $input)) {
                $payload[$docField] = self::nullableTrim($input[$docField]);
            }
        }
        if (array_key_exists('createdBy', $input) && $input['createdBy'] !== null) {
            $payload['createdBy'] = (int) $input['createdBy'];
        }

        $updated = $this->clients->update($clientId, $payload);
        if ($updated === null) {
            throw new RuntimeException('Client not found.');
        }

        return $updated;
    }

    /** @return list<array<string, mixed>> */
    public function list(int $limit = 500, int $offset = 0): array
    {
        return $this->clients->list($limit, $offset);
    }
}
