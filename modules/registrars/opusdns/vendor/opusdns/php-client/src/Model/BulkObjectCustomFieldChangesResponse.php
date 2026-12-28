<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class BulkObjectCustomFieldChangesResponse implements ApiModel
{
    /**
     * @param list<ObjectCustomFieldChangeResult> $results One entry per distinct object, in the order each was first
     *     named
     * @param list<string> $unresolved The names sent that match none of the organization's objects
     */
    public function __construct(
        public readonly array $results,
        public readonly array $unresolved,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            results: array_map(static fn (array $item): ObjectCustomFieldChangeResult => ObjectCustomFieldChangeResult::fromArray($item), $data['results']),
            unresolved: $data['unresolved'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'results' => $this->results,
                'unresolved' => $this->unresolved,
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
