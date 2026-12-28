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
 * A role as listed/read through the public API — built-in or custom.
 */
final class PublicRoleDefinition implements ApiModel
{
    /**
     * @param bool $builtIn Built-in roles are immutable; custom roles are organization-owned.
     * @param string $label Per-organization unique identifier (snake_case, e.g. 'support_staff'). Used as the URL
     *     path parameter.
     * @param string $name Display name of the role (e.g. 'Support Staff').
     * @param list<string> $permissions Permissions the role grants, as `resource:scope` strings.
     * @param \DateTimeImmutable|null $createdOn Creation time (custom roles only).
     * @param string|null $description Description of the role.
     * @param bool $ownOrganization Whether the role's holders reach the organization itself (built-in roles: yes).
     * @param SubOrganizationAccess|null $subOrganizations Which direct sub-organizations of the organization the
     *     role's holders reach (built-in roles: all of them).
     * @param \DateTimeImmutable|null $updatedOn Last update time (custom roles only).
     */
    public function __construct(
        public readonly bool $builtIn,
        public readonly string $label,
        public readonly string $name,
        public readonly array $permissions,
        public readonly ?\DateTimeImmutable $createdOn = null,
        public readonly ?string $description = null,
        public readonly bool $ownOrganization = true,
        public readonly ?SubOrganizationAccess $subOrganizations = null,
        public readonly ?\DateTimeImmutable $updatedOn = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            builtIn: $data['built_in'],
            label: $data['label'],
            name: $data['name'],
            permissions: $data['permissions'],
            createdOn: isset($data['created_on']) ? new \DateTimeImmutable($data['created_on']) : null,
            description: $data['description'] ?? null,
            ownOrganization: $data['own_organization'] ?? true,
            subOrganizations: isset($data['sub_organizations']) ? SubOrganizationAccess::fromArray($data['sub_organizations']) : null,
            updatedOn: isset($data['updated_on']) ? new \DateTimeImmutable($data['updated_on']) : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'built_in' => $this->builtIn,
                'label' => $this->label,
                'name' => $this->name,
                'permissions' => $this->permissions,
            ],
            optional: [
                'created_on' => $this->createdOn,
                'description' => $this->description,
                'own_organization' => $this->ownOrganization,
                'sub_organizations' => $this->subOrganizations,
                'updated_on' => $this->updatedOn,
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
