<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class ParkingCreateBulkPayload implements ApiModel
{
    /**
     * @param list<ParkingCreateBulkInstance> $instances List of parking entries to create (1-1000)
     * @param ParkingCreateBulkTemplate $template Shared settings for all parking entries
     */
    public function __construct(
        public readonly array $instances,
        public readonly ParkingCreateBulkTemplate $template,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            instances: array_map(static fn (array $item): ParkingCreateBulkInstance => ParkingCreateBulkInstance::fromArray($item), $data['instances']),
            template: ParkingCreateBulkTemplate::fromArray($data['template']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'instances' => $this->instances,
                'template' => $this->template,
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
