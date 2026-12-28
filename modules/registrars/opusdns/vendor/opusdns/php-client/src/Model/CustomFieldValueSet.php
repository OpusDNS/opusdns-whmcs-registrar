<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class CustomFieldValueSet implements ApiModel
{
    /**
     * @param mixed $value The value to set, validated for the field's type; null removes it
     * @param string|null $customFieldId The field's identifier; preferred over `key`
     * @param string|null $key The field's key, resolved to the organization's own field first, then to the nearest
     *     ancestor's
     */
    public function __construct(
        public readonly mixed $value,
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
            value: $data['value'],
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
            required: [
                'value' => $this->value,
            ],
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
