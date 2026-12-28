<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\AssignablePublicRole;
use OpusDNS\Client\Serializer;

final class PublicRoleAssignmentRequest implements ApiModel
{
    /**
     * @param AssignablePublicRole|string|null $role
     */
    public function __construct(
        public readonly AssignablePublicRole|string|null $role = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            role: isset($data['role']) ? AssignablePublicRole::tryFrom($data['role']) ?? $data['role'] : null,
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
                'role' => $this->role,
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
