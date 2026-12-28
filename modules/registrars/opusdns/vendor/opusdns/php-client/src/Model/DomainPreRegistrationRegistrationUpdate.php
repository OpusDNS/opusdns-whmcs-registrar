<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\RenewalMode;
use OpusDNS\Client\Serializer;

/**
 * Changes to the stored registration, as on `PATCH /v1/domains/{domain_reference}`: a field left out
 * or `null` keeps its value, and a field sent replaces it as a whole, so `contacts` carries every role
 * to keep and `nameservers` every name server.
 */
final class DomainPreRegistrationRegistrationUpdate implements ApiModel
{
    /**
     * @param array<string, string>|null $attributes Additional attributes of the domain, as on `POST /v1/domains`,
     *     replacing the stored ones. Carries the confirmations the TLD's `legal_requirements` ask for.
     * @param array<string, list<ContactHandle>>|null $contacts The contacts of the domain, replacing the stored
     *     ones. Ignored for Priority Access (`limited_registration`), which takes the matching domain's contacts.
     * @param bool|null $createZone Create a zone for the domain on OpusDNS nameserver infrastructure. `true` needs
     *     `dns:manage`.
     * @param list<Nameserver>|null $nameservers The name servers for the domain, replacing the stored ones; `[]`
     *     removes them
     * @param DomainPeriod|null $period The registration period of the domain
     * @param RenewalMode|string|null $renewalMode The renewal mode of the domain
     */
    public function __construct(
        public readonly ?array $attributes = null,
        public readonly ?array $contacts = null,
        public readonly ?bool $createZone = null,
        public readonly ?array $nameservers = null,
        public readonly ?DomainPeriod $period = null,
        public readonly RenewalMode|string|null $renewalMode = null,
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
            createZone: $data['create_zone'] ?? null,
            nameservers: isset($data['nameservers']) ? array_map(static fn (array $item): Nameserver => Nameserver::fromArray($item), $data['nameservers']) : null,
            period: isset($data['period']) ? DomainPeriod::fromArray($data['period']) : null,
            renewalMode: isset($data['renewal_mode']) ? RenewalMode::tryFrom($data['renewal_mode']) ?? $data['renewal_mode'] : null,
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
                'create_zone' => $this->createZone,
                'nameservers' => $this->nameservers,
                'period' => $this->period,
                'renewal_mode' => $this->renewalMode,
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
