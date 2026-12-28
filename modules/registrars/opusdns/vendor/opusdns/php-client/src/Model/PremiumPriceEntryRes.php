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
 * A single premium price entry for a specific action
 */
final class PremiumPriceEntryRes implements ApiModel
{
    /**
     * @param string $action The action (e.g., create, renew, transfer)
     * @param string $currency Currency of the price
     * @param string $price Customer-facing price after markup
     * @param string|null $quoteCurrency ISO 4217 currency of `quote_price`
     * @param string|null $quotePrice `price` before billing converted it: the marked-up price in `quote_currency`,
     *     the registry's quote currency; None when billing could not give one. Internal only
     * @param string|null $registryFee What the registry quoted us for this action, unconverted; None when it quoted
     *     no readable fee. Internal only: must not reach a customer-facing response
     * @param string|null $registryFeeCurrency ISO 4217 currency of `registry_fee`; None when the quote carried none
     */
    public function __construct(
        public readonly string $action,
        public readonly string $currency,
        public readonly string $price,
        public readonly ?string $quoteCurrency = null,
        public readonly ?string $quotePrice = null,
        public readonly ?string $registryFee = null,
        public readonly ?string $registryFeeCurrency = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            action: $data['action'],
            currency: $data['currency'],
            price: $data['price'],
            quoteCurrency: $data['quote_currency'] ?? null,
            quotePrice: $data['quote_price'] ?? null,
            registryFee: $data['registry_fee'] ?? null,
            registryFeeCurrency: $data['registry_fee_currency'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'action' => $this->action,
                'currency' => $this->currency,
                'price' => $this->price,
            ],
            optional: [
                'quote_currency' => $this->quoteCurrency,
                'quote_price' => $this->quotePrice,
                'registry_fee' => $this->registryFee,
                'registry_fee_currency' => $this->registryFeeCurrency,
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
