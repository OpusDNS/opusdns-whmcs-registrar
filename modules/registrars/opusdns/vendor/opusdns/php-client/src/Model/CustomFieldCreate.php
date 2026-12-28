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

final class CustomFieldCreate implements ApiModel
{
    /**
     * @param string $key Identifier of the field, unique across the organization's lineage and its sub-organizations
     *     for its object type: lowercase letters, digits and underscores, starting with a letter
     * @param string $label A human-readable label for the field
     * @param CustomFieldType|string $type The type of value the field holds, cannot be changed once created
     * @param array<string, mixed>|null $config Type-specific configuration, such as options or a default
     * @param int $priority Sort position of the field; not unique
     * @param bool $required Whether every object must carry a value for the field
     * @param bool $visible Whether the field is shown by default
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly CustomFieldType|string $type,
        public readonly ?array $config = null,
        public readonly int $priority = 0,
        public readonly bool $required = false,
        public readonly bool $visible = true,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            key: $data['key'],
            label: $data['label'],
            type: CustomFieldType::tryFrom($data['type']) ?? $data['type'],
            config: isset($data['config']) ? (array) $data['config'] : null,
            priority: $data['priority'] ?? 0,
            required: $data['required'] ?? false,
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
                'key' => $this->key,
                'label' => $this->label,
                'type' => $this->type,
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
