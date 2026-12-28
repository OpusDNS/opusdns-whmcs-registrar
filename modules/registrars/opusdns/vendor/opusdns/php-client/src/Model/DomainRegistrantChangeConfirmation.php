<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

final class DomainRegistrantChangeConfirmation implements ApiModel
{
    /**
     * @param array<string, string> $fields The values the `confirmation_fields` of the TLD declare, such as the auth
     *     code the registry sent to the current registrant; passed to the registry and never stored
     */
    public function __construct(
        public readonly array $fields,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            fields: (array) $data['fields'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'fields' => ($this->fields === [] ? new \stdClass() : $this->fields),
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
