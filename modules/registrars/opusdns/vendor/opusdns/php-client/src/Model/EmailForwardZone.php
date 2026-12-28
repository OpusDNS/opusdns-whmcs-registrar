<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class EmailForwardZone implements ApiModel
{
    /**
     * @param list<EmailForwardResponse> $emailForwards
     * @param string $zoneId TypeID prefix: zone.
     */
    public function __construct(
        public readonly array $emailForwards,
        public readonly string $zoneId,
        public readonly string $zoneName,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            emailForwards: array_map(static fn (array $item): EmailForwardResponse => EmailForwardResponse::fromArray($item), $data['email_forwards']),
            zoneId: $data['zone_id'],
            zoneName: $data['zone_name'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'email_forwards' => $this->emailForwards,
                'zone_id' => $this->zoneId,
                'zone_name' => $this->zoneName,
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
