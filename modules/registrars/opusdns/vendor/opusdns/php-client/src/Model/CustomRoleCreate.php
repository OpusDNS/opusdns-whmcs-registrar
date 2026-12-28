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
 * Request body for creating a custom role.
 */
final class CustomRoleCreate implements ApiModel
{
    /**
     * @param string $name Display name of the custom role as provided by the user (e.g. 'Support Staff').
     * @param list<string> $permissions Permissions the role grants, as `resource:scope` (e.g. `domains:read`). The
     *     escalation-bearing admin/owner permissions cannot be granted.
     * @param string|null $description Description of the custom role.
     * @param bool $ownOrganization Whether the role's holders reach the organization itself; false: only its
     *     sub-organizations
     * @param SubOrganizationAccess|null $subOrganizations Which direct sub-organizations the role's holders reach;
     *     omitted: all of them
     */
    public function __construct(
        public readonly string $name,
        public readonly array $permissions,
        public readonly ?string $description = null,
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
            name: $data['name'],
            permissions: $data['permissions'],
            description: $data['description'] ?? null,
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
            required: [
                'name' => $this->name,
                'permissions' => $this->permissions,
            ],
            optional: [
                'description' => $this->description,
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
