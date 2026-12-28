<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DomainRegistrantChangeBulkTemplate implements ApiModel
{
    /**
     * @param array<string, string>|null $attributes TLD-specific attributes the registry requires for the registrant
     *     change
     * @param array<string, list<ContactHandle>>|null $contacts Other contact changes the registry requires together
     *     with the registrant change
     * @param ContactHandle|string|null $registrant The contact that becomes the registrant of every domain, with the
     *     attributes the registry requires for it when given as a handle. Required here unless every instance sets
     *     its own
     * @param bool $transferLockOptOut Opt out of the transfer lock applied after the registrant change
     */
    public function __construct(
        public readonly ?array $attributes = null,
        public readonly ?array $contacts = null,
        public readonly ContactHandle|string|null $registrant = null,
        public readonly bool $transferLockOptOut = false,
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
            registrant: isset($data['registrant']) ? is_array($data['registrant']) ? ContactHandle::fromArray($data['registrant']) : $data['registrant'] : null,
            transferLockOptOut: $data['transfer_lock_opt_out'] ?? false,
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
