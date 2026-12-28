<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\DomainRenewMethod;
use OpusDNS\Client\Enum\DomainRenewStatus;
use OpusDNS\Client\Serializer;

final class DomainRenewResponse implements ApiModel
{
    /**
     * @param DomainRenewMethod|string $method `opusdns` | `transfer_in` | `connected_registrar`
     * @param string $name The domain name the renewal was requested for.
     * @param DomainPeriod $periodExtended The period you asked for. With `already_renewed`, nothing was added.
     * @param DomainRenewStatus|string $status `renewed` | `already_renewed` | `pending`
     * @param \DateTimeImmutable|null $newExpiryDate The new expiry date. It is missing while the renewal is pending.
     * @param string|null $requestId The id of the transfer job, when the domain is transferred in and the renewal is
     *     pending.
     */
    public function __construct(
        public readonly DomainRenewMethod|string $method,
        public readonly string $name,
        public readonly DomainPeriod $periodExtended,
        public readonly DomainRenewStatus|string $status,
        public readonly ?\DateTimeImmutable $newExpiryDate = null,
        public readonly ?string $requestId = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            method: DomainRenewMethod::tryFrom($data['method']) ?? $data['method'],
            name: $data['name'],
            periodExtended: DomainPeriod::fromArray($data['period_extended']),
            status: DomainRenewStatus::tryFrom($data['status']) ?? $data['status'],
            newExpiryDate: isset($data['new_expiry_date']) ? new \DateTimeImmutable($data['new_expiry_date']) : null,
            requestId: $data['request_id'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'method' => $this->method,
                'name' => $this->name,
                'period_extended' => $this->periodExtended,
                'status' => $this->status,
            ],
            optional: [
                'new_expiry_date' => $this->newExpiryDate,
                'request_id' => $this->requestId,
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
