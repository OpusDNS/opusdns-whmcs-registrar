<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DomainRegistrantChangeBulkInstance implements ApiModel
{
    /**
     * @param array<string, string>|null $attributes Override attributes for this domain
     * @param array<string, list<ContactHandle>>|null $contacts Override contacts for this domain
     * @param string|null $domainId The ID of the domain whose registrant changes
     * @param string|null $name The name of the domain whose registrant changes
     * @param ContactHandle|string|null $registrant Override the new registrant for this domain
     * @param bool|null $transferLockOptOut Override the transfer lock opt-out for this domain
     */
    public function __construct(
        public readonly ?array $attributes = null,
        public readonly ?array $contacts = null,
        public readonly ?string $domainId = null,
        public readonly ?string $name = null,
        public readonly ContactHandle|string|null $registrant = null,
        public readonly ?bool $transferLockOptOut = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            attributes: isset($data['attributes']) ? (array) $data['attributes'] : null,
            contacts: isset($data['contacts']) ? array_map(static fn (array $value): array => array_map(static fn (array $item): ContactHandle => ContactHandle::fromArray($item), $value), (array) $data['contacts']) : null,
            domainId: $data['domain_id'] ?? null,
            name: $data['name'] ?? null,
            registrant: isset($data['registrant']) ? is_array($data['registrant']) ? ContactHandle::fromArray($data['registrant']) : $data['registrant'] : null,
            transferLockOptOut: $data['transfer_lock_opt_out'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [],
            optional: [
                'attributes' => $this->attributes === null ? null : ($this->attributes === [] ? new \stdClass() : $this->attributes),
                'contacts' => $this->contacts === null ? null : ($this->contacts === [] ? new \stdClass() : $this->contacts),
                'domain_id' => $this->domainId,
                'name' => $this->name,
                'registrant' => $this->registrant,
                'transfer_lock_opt_out' => $this->transferLockOptOut,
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
