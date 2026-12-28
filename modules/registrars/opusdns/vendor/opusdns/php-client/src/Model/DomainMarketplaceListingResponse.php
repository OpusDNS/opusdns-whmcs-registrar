<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\Currency;
use OpusDNS\Client\Enum\MarketplaceListingStatus;
use OpusDNS\Client\Enum\MarketplaceName;
use OpusDNS\Client\Serializer;

/**
 * One marketplace listing of a domain, as the domain reads show it.
 */
final class DomainMarketplaceListingResponse implements ApiModel
{
    /**
     * @param Currency|string $currency Currency of `price`
     * @param string $listingId TypeID prefix: marketplace_listing.
     * @param MarketplaceName|string $marketplace Marketplace the domain is listed on. More can be added.
     * @param string $price The asking price, a decimal string with two decimals
     * @param MarketplaceListingStatus|string $status `pending`, `active` or `withdrawing` while the listing is open,
     *     `sold` while its sale is in progress. `withdrawn` and `failed` listings are not shown on a domain.
     */
    public function __construct(
        public readonly Currency|string $currency,
        public readonly string $listingId,
        public readonly MarketplaceName|string $marketplace,
        public readonly string $price,
        public readonly MarketplaceListingStatus|string $status,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            currency: Currency::tryFrom($data['currency']) ?? $data['currency'],
            listingId: $data['listing_id'],
            marketplace: MarketplaceName::tryFrom($data['marketplace']) ?? $data['marketplace'],
            price: $data['price'],
            status: MarketplaceListingStatus::tryFrom($data['status']) ?? $data['status'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'currency' => $this->currency,
                'listing_id' => $this->listingId,
                'marketplace' => $this->marketplace,
                'price' => $this->price,
                'status' => $this->status,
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
