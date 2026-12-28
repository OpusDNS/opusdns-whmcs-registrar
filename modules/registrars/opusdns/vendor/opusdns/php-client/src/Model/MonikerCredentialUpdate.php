<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class MonikerCredentialUpdate implements ApiModel
{
    /**
     * @param MonikerCredentials $credentials Login details for the account; the fields depend on `registrar`
     * @param string $registrar The registrar the account is at
     */
    public function __construct(
        public readonly MonikerCredentials $credentials,
        public readonly string $registrar = 'MONIKER',
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            credentials: MonikerCredentials::fromArray($data['credentials']),
            registrar: $data['registrar'] ?? 'MONIKER',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'credentials' => $this->credentials,
                'registrar' => $this->registrar,
            ],
            optional: [],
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
