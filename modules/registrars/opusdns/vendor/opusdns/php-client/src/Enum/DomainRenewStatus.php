<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

/**
 * The result of the renewal. With `renewed`, this request renewed the domain. With `already_renewed`,
 * the domain had already been renewed and this request renewed and charged nothing. With `pending`,
 * the renewal was accepted but is not finished yet. Do not send it again.
 */
enum DomainRenewStatus: string
{
    case RENEWED = 'renewed';
    case ALREADY_RENEWED = 'already_renewed';
    case PENDING = 'pending';
}
