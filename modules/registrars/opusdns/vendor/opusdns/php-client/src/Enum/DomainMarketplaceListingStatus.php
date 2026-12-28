<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

/**
 * The listing statuses the domain list can be filtered by: those `marketplace_listings` shows.
 */
enum DomainMarketplaceListingStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case WITHDRAWING = 'withdrawing';
    case SOLD = 'sold';
}
