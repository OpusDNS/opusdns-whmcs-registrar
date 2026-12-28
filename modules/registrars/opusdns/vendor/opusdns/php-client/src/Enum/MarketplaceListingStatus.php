<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

enum MarketplaceListingStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case WITHDRAWING = 'withdrawing';
    case SOLD = 'sold';
    case WITHDRAWN = 'withdrawn';
    case FAILED = 'failed';
}
