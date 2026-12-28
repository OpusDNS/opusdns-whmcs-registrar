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
 * Names one field by id or by key; an id is also a valid key, so the property says which is meant.
 */
final class CustomFieldRef implements ApiModel
{
    /**
     * @param string|null $customFieldId The field's identifier; preferred over `key`
     * @param string|null $key The field's key, resolved to the organization's own field first, then to the nearest
     *     ancestor's
     */
    public function __construct(
        public readonly ?string $customFieldId = null,
        public readonly ?string $key = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            customFieldId: $data['custom_field_id'] ?? null,
            key: $data['key'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [],
            optional: [
                'custom_field_id' => $this->customFieldId,
                'key' => $this->key,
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
