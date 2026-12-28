<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class VerificationRegistrantDetails implements ApiModel
{
    public function __construct(
        public readonly string $contactId,
        public readonly string $name,
        public readonly ?string $email = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            contactId: $data['contact_id'],
            name: $data['name'],
            email: $data['email'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'contact_id' => $this->contactId,
                'name' => $this->name,
            ],
            optional: [
                'email' => $this->email,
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
