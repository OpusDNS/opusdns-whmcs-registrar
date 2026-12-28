<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DnsZoneRestampVanityNsBulkInstance implements ApiModel
{
    /**
     * @param string $name The DNS zone name to restamp (e.g., example.com)
     * @param string|null $vanityNameserverSetId Override the template's set for this zone: a set id to brand with,
     *     or null to unbrand this zone to system defaults. Omit the field entirely to inherit the template's value.
     */
    public function __construct(
        public readonly string $name,
        public readonly ?string $vanityNameserverSetId = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            name: $data['name'],
            vanityNameserverSetId: $data['vanity_nameserver_set_id'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'name' => $this->name,
            ],
            optional: [
                'vanity_nameserver_set_id' => $this->vanityNameserverSetId,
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
