<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

/**
 * An RFC 9457 problem as the API answers it, with the error code's own fields.
 */
final class OrderProblem implements ApiModel
{
    /**
     * @param string $code The error code, e.g. `ERROR_ORDER_ITEM_UNAVAILABLE`
     * @param int $status The HTTP status the item got, as if ordered alone, when the order was created
     */
    public function __construct(
        public readonly string $code,
        public readonly int $status,
        public readonly string $title,
        public readonly ?string $detail = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            code: $data['code'],
            status: $data['status'],
            title: $data['title'],
            detail: $data['detail'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'code' => $this->code,
                'status' => $this->status,
                'title' => $this->title,
            ],
            optional: [
                'detail' => $this->detail,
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
