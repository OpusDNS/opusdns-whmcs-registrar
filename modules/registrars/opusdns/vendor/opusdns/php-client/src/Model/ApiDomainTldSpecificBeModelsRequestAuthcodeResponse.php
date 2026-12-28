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
 * RequestAuthcodeResponse
 */
final class ApiDomainTldSpecificBeModelsRequestAuthcodeResponse implements ApiModel
{
    /**
     * @param string $name The domain name that had the auth code requested
     * @param bool $success Whether the request had a successful result from DNS Belgium
     * @param string|null $detail Additional information about the result in case of failure
     */
    public function __construct(
        public readonly string $name,
        public readonly bool $success,
        public readonly ?string $detail = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            name: $data['name'],
            success: $data['success'],
            detail: $data['detail'] ?? null,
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
                'success' => $this->success,
            ],
            optional: [
                'detail' => $this->detail,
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
