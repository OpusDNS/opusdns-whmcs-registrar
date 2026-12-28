<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\DnsChangeAction;
use OpusDNS\Client\Enum\DnsRrsetType;
use OpusDNS\Client\Serializer;

final class DnsChangeResponse implements ApiModel
{
    public function __construct(
        public readonly DnsChangeAction|string $action,
        public readonly ?string $recordData = null,
        public readonly ?string $rrsetName = null,
        public readonly DnsRrsetType|string|null $rrsetType = null,
        public readonly ?int $ttl = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            action: DnsChangeAction::tryFrom($data['action']) ?? $data['action'],
            recordData: $data['record_data'] ?? null,
            rrsetName: $data['rrset_name'] ?? null,
            rrsetType: isset($data['rrset_type']) ? DnsRrsetType::tryFrom($data['rrset_type']) ?? $data['rrset_type'] : null,
            ttl: $data['ttl'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'action' => $this->action,
                'record_data' => $this->recordData,
                'rrset_name' => $this->rrsetName,
                'rrset_type' => $this->rrsetType,
                'ttl' => $this->ttl,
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
