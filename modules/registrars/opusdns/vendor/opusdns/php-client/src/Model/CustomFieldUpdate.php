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
 * The editable part of a field; a property left out is unchanged.
 */
final class CustomFieldUpdate implements ApiModel
{
    /**
     * @param array<string, mixed>|null $config Type-specific configuration, replacing the stored one whole
     * @param string|null $label A human-readable label for the field
     * @param int|null $priority Sort position of the field; not unique
     * @param bool|null $required Whether every object must carry a value for the field
     * @param bool|null $visible Whether the field is shown by default
     */
    public function __construct(
        public readonly ?array $config = null,
        public readonly ?string $label = null,
        public readonly ?int $priority = null,
        public readonly ?bool $required = null,
        public readonly ?bool $visible = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            config: isset($data['config']) ? (array) $data['config'] : null,
            label: $data['label'] ?? null,
            priority: $data['priority'] ?? null,
            required: $data['required'] ?? null,
            visible: $data['visible'] ?? null,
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
                'config' => $this->config === null ? null : ($this->config === [] ? new \stdClass() : $this->config),
                'label' => $this->label,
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
