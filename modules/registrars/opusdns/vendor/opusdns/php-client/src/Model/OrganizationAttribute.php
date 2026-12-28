<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class OrganizationAttribute implements ApiModel
{
    /**
     * @param string $key Key of the attribute.
     * @param \DateTimeImmutable|null $createdOn The date/time the entry was created on
     * @param bool $private When true, the attribute is private and not visible to users.
     * @param bool $protected When true, the attribute is protected and cannot be modified by users.
     * @param \DateTimeImmutable|null $updatedOn The date/time the entry was last updated on
     * @param mixed $value Value of the attribute.
     */
    public function __construct(
        public readonly string $key,
        public readonly int $organizationAttributeId,
        public readonly ?\DateTimeImmutable $createdOn = null,
        public readonly bool $private = false,
        public readonly bool $protected = false,
        public readonly ?\DateTimeImmutable $updatedOn = null,
        public readonly mixed $value = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            key: $data['key'],
            organizationAttributeId: $data['organization_attribute_id'],
            createdOn: isset($data['created_on']) ? new \DateTimeImmutable($data['created_on']) : null,
            private: $data['private'] ?? false,
            protected: $data['protected'] ?? false,
            updatedOn: isset($data['updated_on']) ? new \DateTimeImmutable($data['updated_on']) : null,
            value: $data['value'] ?? null,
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
                'organization_attribute_id' => $this->organizationAttributeId,
            ],
            optional: [
                'created_on' => $this->createdOn,
                'private' => $this->private,
                'protected' => $this->protected,
                'updated_on' => $this->updatedOn,
                'value' => $this->value,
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
