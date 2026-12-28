<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class ObjectCustomFieldChangeResult implements ApiModel
{
    /**
     * @param bool $changed Whether any of the object's values changed; true also when its values could not be read
     *     back
     * @param string $name The object's name
     * @param string $objectId The object the changes were applied to TypeID prefix: domain.
     */
    public function __construct(
        public readonly bool $changed,
        public readonly string $name,
        public readonly string $objectId,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            changed: $data['changed'],
            name: $data['name'],
            objectId: $data['object_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'changed' => $this->changed,
                'name' => $this->name,
                'object_id' => $this->objectId,
            ],
            optional: [],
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
