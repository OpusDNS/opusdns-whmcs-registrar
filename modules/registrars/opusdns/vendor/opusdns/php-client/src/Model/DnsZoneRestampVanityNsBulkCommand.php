<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DnsZoneRestampVanityNsBulkCommand implements ApiModel
{
    /**
     * @param DnsZoneRestampVanityNsBulkPayload $payload Bulk DNS zone vanity NS restamp payload
     * @param string|null $idempotencyKey Idempotency key for this bulk command
     * @param string $version Command version
     */
    public function __construct(
        public readonly DnsZoneRestampVanityNsBulkPayload $payload,
        public readonly string $command = 'dns_zone_restamp_vanity_ns_bulk',
        public readonly ?string $idempotencyKey = null,
        public readonly string $version = 'v1',
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            payload: DnsZoneRestampVanityNsBulkPayload::fromArray($data['payload']),
            command: $data['command'] ?? 'dns_zone_restamp_vanity_ns_bulk',
            idempotencyKey: $data['idempotency_key'] ?? null,
            version: $data['version'] ?? 'v1',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'payload' => $this->payload,
            ],
            optional: [
                'command' => $this->command,
                'idempotency_key' => $this->idempotencyKey,
                'version' => $this->version,
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
