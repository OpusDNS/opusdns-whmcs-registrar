<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\OrderItemType;
use OpusDNS\Client\Serializer;

/**
 * A requested item the order could not take. Stored with the order: a field added later must be
 * optional.
 */
final class OrderItemRefusal implements ApiModel
{
    /**
     * @param string $domain Domain name (ASCII form)
     * @param OrderProblem $error The error the item gets when ordered alone, with the code's own fields (e.g.
     *     `actual_price` for `ERROR_ORDER_PRICE_CHANGED`)
     * @param int $index The item's position in the request's `items`, from 0
     * @param OrderItemType|string $type Item type
     */
    public function __construct(
        public readonly string $domain,
        public readonly OrderProblem $error,
        public readonly int $index,
        public readonly OrderItemType|string $type,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            domain: $data['domain'],
            error: OrderProblem::fromArray($data['error']),
            index: $data['index'],
            type: OrderItemType::tryFrom($data['type']) ?? $data['type'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'domain' => $this->domain,
                'error' => $this->error,
                'index' => $this->index,
                'type' => $this->type,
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
