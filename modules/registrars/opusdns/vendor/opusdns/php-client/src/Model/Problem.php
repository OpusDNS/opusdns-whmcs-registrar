<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class Problem implements ApiModel
{
    /**
     * @param string|null $code Machine-readable error code, when the problem has one. See `ErrorCode`.
     */
    public function __construct(
        public readonly int $status,
        public readonly string $title,
        public readonly string $type,
        public readonly ?string $code = null,
        public readonly ?string $detail = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            status: $data['status'],
            title: $data['title'],
            type: $data['type'],
            code: $data['code'] ?? null,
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
                'status' => $this->status,
                'title' => $this->title,
                'type' => $this->type,
            ],
            optional: [
                'code' => $this->code,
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
