<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\Currency;
use OpusDNS\Client\Enum\OrderStatus;
use OpusDNS\Client\Serializer;

final class OrderResponse implements ApiModel
{
    /**
     * @param list<OrderItemResponse> $items The items of the order. Empty only in a `GET /v1/orders` list entry for
     *     an order that cannot be shown: contact support with the order ID.
     * @param string $orderId TypeID prefix: order.
     * @param OrderStatus|string $status `pending` and `in_progress` are open, the others are final. Treat a value
     *     you do not know as open: statuses can be added. An order with several items is open while any item is
     *     open; once all are final it is `completed` if any item completed, else `failed` if any failed, else
     *     `canceled`: read each item for its outcome.
     * @param Currency|string|null $currency Currency of `total_price` and of every item price. Null only in a `GET
     *     /v1/orders` list entry for an order that cannot be shown: contact support with the order ID.
     * @param list<OrderItemRefusal>|null $refused The requested items the order could not take, each with the error
     *     it gets alone; empty when all were taken. Fix them and order them again.
     * @param string|null $totalPrice Sum of the item prices, a decimal string with two decimals. Null only in a `GET
     *     /v1/orders` list entry for an order that cannot be shown: contact support with the order ID.
     */
    public function __construct(
        public readonly \DateTimeImmutable $createdOn,
        public readonly array $items,
        public readonly string $orderId,
        public readonly OrderStatus|string $status,
        public readonly \DateTimeImmutable $updatedOn,
        public readonly Currency|string|null $currency = null,
        public readonly ?array $refused = null,
        public readonly ?string $totalPrice = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            createdOn: new \DateTimeImmutable($data['created_on']),
            items: array_map(static fn (array $item): OrderItemResponse => OrderItemResponse::fromArray($item), $data['items']),
            orderId: $data['order_id'],
            status: OrderStatus::tryFrom($data['status']) ?? $data['status'],
            updatedOn: new \DateTimeImmutable($data['updated_on']),
            currency: isset($data['currency']) ? Currency::tryFrom($data['currency']) ?? $data['currency'] : null,
            refused: isset($data['refused']) ? array_map(static fn (array $item): OrderItemRefusal => OrderItemRefusal::fromArray($item), $data['refused']) : null,
            totalPrice: $data['total_price'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'created_on' => $this->createdOn,
                'items' => $this->items,
                'order_id' => $this->orderId,
                'status' => $this->status,
                'updated_on' => $this->updatedOn,
                'currency' => $this->currency,
                'total_price' => $this->totalPrice,
            ],
            optional: [
                'refused' => $this->refused,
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
