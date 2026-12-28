<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DnsZoneRrsetsCreate implements ApiModel
{
    /**
     * @param list<DnsRrsetCreate> $rrsets The complete set of user RRsets the zone should hold. Every RRset not
     *     listed is deleted, except the system-managed apex NS and every SOA, DNSKEY and DS, which must not be
     *     included (refused with 409). An empty list deletes all user RRsets. Removing or changing a protected RRset
     *     or record (email forwarding, domain forwarding, whitelabel) is refused with 409. To change single RRsets,
     *     use PATCH.
     */
    public function __construct(
        public readonly array $rrsets,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            rrsets: array_map(static fn (array $item): DnsRrsetCreate => DnsRrsetCreate::fromArray($item), $data['rrsets']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'rrsets' => $this->rrsets,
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
