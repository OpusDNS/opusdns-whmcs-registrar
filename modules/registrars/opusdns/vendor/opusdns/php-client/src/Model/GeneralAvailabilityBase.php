<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class GeneralAvailabilityBase implements ApiModel
{
    /**
     * @param \DateTimeImmutable $startDate Start date of general availability
     * @param list<ContactConfigBase>|null $supportedRoles Supported contact roles in general availability. When
     *     absent, `contacts.supported_roles`
     */
    public function __construct(
        public readonly \DateTimeImmutable $startDate,
        public readonly ?array $supportedRoles = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            startDate: new \DateTimeImmutable($data['start_date']),
            supportedRoles: isset($data['supported_roles']) ? array_map(static fn (array $item): ContactConfigBase => ContactConfigBase::fromArray($item), $data['supported_roles']) : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'start_date' => $this->startDate,
            ],
            optional: [
                'supported_roles' => $this->supportedRoles,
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
