<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class ListBrandingAssetsResponse implements ApiModel
{
    /**
     * @param list<BrandingAsset>|null $assets Uploaded assets, most recent first
     */
    public function __construct(
        public readonly ?array $assets = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            assets: isset($data['assets']) ? array_map(static fn (array $item): BrandingAsset => BrandingAsset::fromArray($item), $data['assets']) : null,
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
                'assets' => $this->assets,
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
