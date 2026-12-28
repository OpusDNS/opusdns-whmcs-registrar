<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class BrandingDesignDiff implements ApiModel
{
    /**
     * @param list<string>|null $changedPaths
     */
    public function __construct(
        public readonly ?array $changedPaths = null,
        public readonly ?bool $mergedWithCurrent = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            changedPaths: $data['changed_paths'] ?? null,
            mergedWithCurrent: $data['merged_with_current'] ?? null,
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
                'changed_paths' => $this->changedPaths,
                'merged_with_current' => $this->mergedWithCurrent,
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
