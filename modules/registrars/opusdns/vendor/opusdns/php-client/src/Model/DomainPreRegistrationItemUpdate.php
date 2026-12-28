<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\DomainPreRegistrationPhase;
use OpusDNS\Client\Serializer;

/**
 * Changes to a requested `domain_pre_registration` item; a field left out keeps its value. The changed
 * item is checked again as on creation.
 */
final class DomainPreRegistrationItemUpdate implements ApiModel
{
    /**
     * @param string|null $expectedPrice Confirms a new price: the `new_price` of `price_changed`, sent without
     *     another `phase` or `registration.period`, is locked as sent; any other price is priced again and must
     *     match, as on creation. Left out, the item keeps the price it locked, unless another `phase` or
     *     `registration.period` is priced again.
     * @param DomainPreRegistrationPhase|string|null $phase Another launch phase to submit in
     * @param DomainPreRegistrationRegistrationUpdate|null $registration The registration fields to change; the
     *     others keep their value
     * @param string|null $signedMark The SMD file from the Trademark Clearinghouse; `null` removes the stored one
     * @param string $type Item type
     */
    public function __construct(
        public readonly ?string $expectedPrice = null,
        public readonly DomainPreRegistrationPhase|string|null $phase = null,
        public readonly ?DomainPreRegistrationRegistrationUpdate $registration = null,
        public readonly ?string $signedMark = null,
        public readonly string $type = 'domain_pre_registration',
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            expectedPrice: $data['expected_price'] ?? null,
            phase: isset($data['phase']) ? DomainPreRegistrationPhase::tryFrom($data['phase']) ?? $data['phase'] : null,
            registration: isset($data['registration']) ? DomainPreRegistrationRegistrationUpdate::fromArray($data['registration']) : null,
            signedMark: $data['signed_mark'] ?? null,
            type: $data['type'] ?? 'domain_pre_registration',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'type' => $this->type,
            ],
            optional: [
                'expected_price' => $this->expectedPrice,
                'phase' => $this->phase,
                'registration' => $this->registration,
                'signed_mark' => $this->signedMark,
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
