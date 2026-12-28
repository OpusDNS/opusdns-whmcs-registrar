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
 * Where the holder of a role reaches: the organization itself, and which of its sub-organizations.
 */
final class OrganizationAccess implements ApiModel
{
    /**
     * @param bool $ownOrganization Whether the organization itself is reachable; false: only sub-organizations
     * @param SubOrganizationAccess|null $subOrganizations Which direct sub-organizations are reachable, with
     *     everything below them
     */
    public function __construct(
        public readonly bool $ownOrganization = true,
        public readonly ?SubOrganizationAccess $subOrganizations = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            ownOrganization: $data['own_organization'] ?? true,
            subOrganizations: isset($data['sub_organizations']) ? SubOrganizationAccess::fromArray($data['sub_organizations']) : null,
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
                'own_organization' => $this->ownOrganization,
                'sub_organizations' => $this->subOrganizations,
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
