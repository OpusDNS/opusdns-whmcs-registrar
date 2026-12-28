<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DomainRegistrantChangeBulkPayload implements ApiModel
{
    /**
     * @param list<DomainRegistrantChangeBulkInstance> $instances List of domains whose registrant changes (1-1000)
     * @param DomainRegistrantChangeBulkTemplate $template Shared settings for all registrant changes
     */
    public function __construct(
        public readonly array $instances,
        public readonly DomainRegistrantChangeBulkTemplate $template,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            instances: array_map(static fn (array $item): DomainRegistrantChangeBulkInstance => DomainRegistrantChangeBulkInstance::fromArray($item), $data['instances']),
            template: DomainRegistrantChangeBulkTemplate::fromArray($data['template']),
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
