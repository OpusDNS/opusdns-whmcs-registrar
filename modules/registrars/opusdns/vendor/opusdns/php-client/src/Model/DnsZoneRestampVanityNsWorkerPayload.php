<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DnsZoneRestampVanityNsWorkerPayload implements ApiModel
{
    public function __construct(
        public readonly string $operation,
        public readonly DnsZoneRestampVanityNsBulkInstance $zone,
        public readonly string $type = 'dns_zone_restamp_vanity_ns_bulk',
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            operation: $data['operation'],
            zone: DnsZoneRestampVanityNsBulkInstance::fromArray($data['zone']),
            type: $data['type'] ?? 'dns_zone_restamp_vanity_ns_bulk',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'operation' => $this->operation,
                'zone' => $this->zone,
                'type' => $this->type,
            ],
            optional: [],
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
