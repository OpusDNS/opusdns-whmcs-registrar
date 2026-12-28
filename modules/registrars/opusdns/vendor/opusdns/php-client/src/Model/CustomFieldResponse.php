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

final class CustomFieldResponse implements ApiModel
{
    /**
     * @param \DateTimeImmutable $createdOn The date/time the field was created on
     * @param string $customFieldId The unique identifier of the field TypeID prefix: custom_field.
     * @param bool $inherited Whether an ancestor organization defines the field, so it is read-only here
     * @param string $key Identifier of the field, unique across the organization's lineage and its sub-organizations
     *     for its object type: lowercase letters, digits and underscores, starting with a letter
     * @param string $label A human-readable label for the field
     * @param string $organizationId The organization that defines the field TypeID prefix: organization.
     * @param CustomFieldType|string $type The type of value the field holds, cannot be changed once created
     * @param \DateTimeImmutable $updatedOn The date/time the field was last updated on
     * @param array<string, mixed>|null $config Type-specific configuration, such as options or a default
     * @param int $priority Sort position of the field; not unique
     * @param bool $required Whether every object must carry a value for the field
     * @param bool $visible Whether the field is shown by default
     */
    public function __construct(
        public readonly \DateTimeImmutable $createdOn,
        public readonly string $customFieldId,
        public readonly bool $inherited,
        public readonly string $key,
        public readonly string $label,
        public readonly string $organizationId,
        public readonly CustomFieldType|string $type,
        public readonly \DateTimeImmutable $updatedOn,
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
            createdOn: new \DateTimeImmutable($data['created_on']),
            customFieldId: $data['custom_field_id'],
            inherited: $data['inherited'],
            key: $data['key'],
            label: $data['label'],
            organizationId: $data['organization_id'],
            type: CustomFieldType::tryFrom($data['type']) ?? $data['type'],
            updatedOn: new \DateTimeImmutable($data['updated_on']),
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
                'created_on' => $this->createdOn,
                'custom_field_id' => $this->customFieldId,
                'inherited' => $this->inherited,
                'key' => $this->key,
                'label' => $this->label,
                'organization_id' => $this->organizationId,
                'type' => $this->type,
                'updated_on' => $this->updatedOn,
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
