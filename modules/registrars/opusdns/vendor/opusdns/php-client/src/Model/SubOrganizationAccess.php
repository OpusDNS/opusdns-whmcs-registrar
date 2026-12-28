<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\SubOrganizationAccessMode;
use OpusDNS\Client\Serializer;

final class SubOrganizationAccess implements ApiModel
{
    /**
     * @param SubOrganizationAccessMode|string $mode all: every sub-organization, as by default. selected: only
     *     organization_ids and what is below them
     * @param list<string>|null $organizationIds The direct sub-organizations the role's holders may enter, when
     *     selected
     */
    public function __construct(
        public readonly SubOrganizationAccessMode|string $mode,
        public readonly ?array $organizationIds = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            mode: SubOrganizationAccessMode::tryFrom($data['mode']) ?? $data['mode'],
            organizationIds: $data['organization_ids'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'mode' => $this->mode,
            ],
            optional: [
                'organization_ids' => $this->organizationIds,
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
