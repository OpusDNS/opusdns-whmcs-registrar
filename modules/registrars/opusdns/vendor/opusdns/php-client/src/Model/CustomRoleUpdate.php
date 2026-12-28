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
 * Request body for updating a custom role. Omitted fields are left unchanged; `permissions` is a full
 * replacement set when provided.
 */
final class CustomRoleUpdate implements ApiModel
{
    /**
     * @param string|null $description New description.
     * @param string|null $name New display name.
     * @param bool|null $ownOrganization Whether the role's holders reach the organization itself; omitted: unchanged
     * @param list<string>|null $permissions Full replacement set of `resource:scope` permissions the role grants.
     * @param SubOrganizationAccess|null $subOrganizations Which direct sub-organizations the role's holders reach;
     *     omitted: unchanged
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $name = null,
        public readonly ?bool $ownOrganization = null,
        public readonly ?array $permissions = null,
        public readonly ?SubOrganizationAccess $subOrganizations = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            description: $data['description'] ?? null,
            name: $data['name'] ?? null,
            ownOrganization: $data['own_organization'] ?? null,
            permissions: $data['permissions'] ?? null,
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
                'description' => $this->description,
                'name' => $this->name,
                'own_organization' => $this->ownOrganization,
                'permissions' => $this->permissions,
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
