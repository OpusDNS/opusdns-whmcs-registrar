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
 * Values to set and remove on one object; a field left out keeps its value.
 */
final class CustomFieldChanges implements ApiModel
{
    /**
     * @param list<CustomFieldValueSet>|null $add Values to set, replacing a value the field already has
     * @param list<CustomFieldRef>|null $remove Fields whose value to remove; a required field cannot be removed
     */
    public function __construct(
        public readonly ?array $add = null,
        public readonly ?array $remove = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            add: isset($data['add']) ? array_map(static fn (array $item): CustomFieldValueSet => CustomFieldValueSet::fromArray($item), $data['add']) : null,
            remove: isset($data['remove']) ? array_map(static fn (array $item): CustomFieldRef => CustomFieldRef::fromArray($item), $data['remove']) : null,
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
                'add' => $this->add,
                'remove' => $this->remove,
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
