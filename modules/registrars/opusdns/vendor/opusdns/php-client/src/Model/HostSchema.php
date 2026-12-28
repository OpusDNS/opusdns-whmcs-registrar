<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\HostStatus;
use OpusDNS\Client\Serializer;

final class HostSchema implements ApiModel
{
    /**
     * @param string $hostname Hostname of the host object
     * @param \DateTimeImmutable|null $createdOn The date/time the entry was created on
     * @param string|null $domainId The domain that the host object belongs to TypeID prefix: domain.
     * @param string|null $hostId TypeID prefix: host.
     * @param int|null $position The place of this nameserver in the order the customer set.
     * @param string|null $registryAccountId The registry account that the host object belongs to
     * @param HostStatus|string $status Status of the host object
     * @param \DateTimeImmutable|null $updatedOn The date/time the entry was last updated on
     */
    public function __construct(
        public readonly string $hostname,
        public readonly ?\DateTimeImmutable $createdOn = null,
        public readonly ?string $domainId = null,
        public readonly ?string $hostId = null,
        public readonly ?int $position = null,
        public readonly ?string $registryAccountId = null,
        public readonly HostStatus|string $status = HostStatus::INACTIVE,
        public readonly ?\DateTimeImmutable $updatedOn = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            hostname: $data['hostname'],
            createdOn: isset($data['created_on']) ? new \DateTimeImmutable($data['created_on']) : null,
            domainId: $data['domain_id'] ?? null,
            hostId: $data['host_id'] ?? null,
            position: $data['position'] ?? null,
            registryAccountId: $data['registry_account_id'] ?? null,
            status: isset($data['status']) ? HostStatus::tryFrom($data['status']) ?? $data['status'] : HostStatus::INACTIVE,
            updatedOn: isset($data['updated_on']) ? new \DateTimeImmutable($data['updated_on']) : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'hostname' => $this->hostname,
            ],
            optional: [
                'created_on' => $this->createdOn,
                'domain_id' => $this->domainId,
                'host_id' => $this->hostId,
                'position' => $this->position,
                'registry_account_id' => $this->registryAccountId,
                'status' => $this->status,
                'updated_on' => $this->updatedOn,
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
