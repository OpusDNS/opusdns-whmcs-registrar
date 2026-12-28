<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\ContactStatusTagType;
use OpusDNS\Client\Enum\TagColor;
use OpusDNS\Client\Serializer;

final class ContactStatusTagResponse implements ApiModel
{
    /**
     * @param TagColor|string $color The color of the tag
     * @param string $label The label of the tag
     * @param ContactStatusTagType|string $tagType The status tag type identifier
     * @param string|null $description Additional information about this status tag
     */
    public function __construct(
        public readonly TagColor|string $color,
        public readonly string $label,
        public readonly ContactStatusTagType|string $tagType,
        public readonly ?string $description = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            color: TagColor::tryFrom($data['color']) ?? $data['color'],
            label: $data['label'],
            tagType: ContactStatusTagType::tryFrom($data['tag_type']) ?? $data['tag_type'],
            description: $data['description'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'color' => $this->color,
                'label' => $this->label,
                'tag_type' => $this->tagType,
            ],
            optional: [
                'description' => $this->description,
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
