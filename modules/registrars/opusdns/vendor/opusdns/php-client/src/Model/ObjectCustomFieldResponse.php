<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\CustomFieldType;
use OpusDNS\Client\Serializer;

/**
 * A field as it applies to one object: the definition its owner sees, with the object's value.
 */
final class ObjectCustomFieldResponse implements ApiModel
{
    /**
     * @param string $customFieldId The unique identifier of the field; address the field by it rather than by key
     *     TypeID prefix: custom_field.
     * @param bool $inherited Whether an ancestor of the object's owner defines the field
     * @param string $key Identifier of the field, unique across the organization's lineage and its sub-organizations
     *     for its object type: lowercase letters, digits and underscores, starting with a letter
     * @param string $label A human-readable label for the field
     * @param CustomFieldType|string $type The type of value the field holds, cannot be changed once created
     * @param array<string, mixed>|null $config Type-specific configuration, such as options or a default
     * @param int $priority Sort position of the field; not unique
     * @param bool $required Whether every object must carry a value for the field
     * @param mixed $value The object's value for the field; null when it has none
     * @param bool $visible Whether the field is shown by default
     */
    public function __construct(
        public readonly string $customFieldId,
        public readonly bool $inherited,
        public readonly string $key,
        public readonly string $label,
        public readonly CustomFieldType|string $type,
        public readonly ?array $config = null,
        public readonly int $priority = 0,
        public readonly bool $required = false,
        public readonly mixed $value = null,
        public readonly bool $visible = true,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            customFieldId: $data['custom_field_id'],
            inherited: $data['inherited'],
            key: $data['key'],
            label: $data['label'],
            type: CustomFieldType::tryFrom($data['type']) ?? $data['type'],
            config: isset($data['config']) ? (array) $data['config'] : null,
            priority: $data['priority'] ?? 0,
            required: $data['required'] ?? false,
            value: $data['value'] ?? null,
            visible: $data['visible'] ?? true,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'custom_field_id' => $this->customFieldId,
                'inherited' => $this->inherited,
                'key' => $this->key,
                'label' => $this->label,
                'type' => $this->type,
                'value' => $this->value,
            ],
            optional: [
                'config' => $this->config === null ? null : ($this->config === [] ? new \stdClass() : $this->config),
                'priority' => $this->priority,
                'required' => $this->required,
                'visible' => $this->visible,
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
