<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Page;
use OpusDNS\Client\Serializer;

/**
 * Pagination[EventResponse]
 *
 * @implements Page<EventResponse>
 */
final class PaginationEventResponse implements ApiModel, Page
{
    /**
     * @param list<EventResponse> $results
     */
    public function __construct(
        public readonly PaginationMetadata $pagination,
        public readonly array $results,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            pagination: PaginationMetadata::fromArray($data['pagination']),
            results: array_map(static fn (array $item): EventResponse => EventResponse::fromArray($item), $data['results']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'pagination' => $this->pagination,
                'results' => $this->results,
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

    /**
     * @return list<EventResponse>
     */
    public function results(): array
    {
        return $this->results;
    }

    public function pagination(): PaginationMetadata
    {
        return $this->pagination;
    }
}
