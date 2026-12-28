<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\HttpProtocol;
use OpusDNS\Client\Serializer;

final class DomainForwardSetResponse implements ApiModel
{
    /**
     * @param list<HttpRedirectListResponse> $redirects
     */
    public function __construct(
        public readonly \DateTimeImmutable $createdOn,
        public readonly string $hostname,
        public readonly HttpProtocol|string $protocol,
        public readonly array $redirects,
        public readonly \DateTimeImmutable $updatedOn,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            createdOn: new \DateTimeImmutable($data['created_on']),
            hostname: $data['hostname'],
            protocol: HttpProtocol::tryFrom($data['protocol']) ?? $data['protocol'],
            redirects: array_map(static fn (array $item): HttpRedirectListResponse => HttpRedirectListResponse::fromArray($item), $data['redirects']),
            updatedOn: new \DateTimeImmutable($data['updated_on']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'created_on' => $this->createdOn,
                'hostname' => $this->hostname,
                'protocol' => $this->protocol,
                'redirects' => $this->redirects,
                'updated_on' => $this->updatedOn,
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
