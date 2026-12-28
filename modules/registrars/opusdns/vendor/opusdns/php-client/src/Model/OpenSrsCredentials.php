<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class OpenSrsCredentials implements ApiModel
{
    /**
     * @param string $apiKey Reseller API key at OpenSRS
     * @param string $username Reseller user name at OpenSRS
     * @param string|null $apiUrl API URL of your OpenSRS Hosted Registrar Services (HRS) system
     */
    public function __construct(
        public readonly string $apiKey,
        public readonly string $username,
        public readonly ?string $apiUrl = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            apiKey: $data['api_key'],
            username: $data['username'],
            apiUrl: $data['api_url'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'api_key' => $this->apiKey,
                'username' => $this->username,
            ],
            optional: [
                'api_url' => $this->apiUrl,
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
