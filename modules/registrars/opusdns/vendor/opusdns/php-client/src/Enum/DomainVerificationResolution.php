<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

/**
 * How a registry case gets resolved, which decides what the registrant or reseller has to do.
 */
enum DomainVerificationResolution: string
{
    case ATTEST = 'ATTEST';
    case REGISTRY_PAGE = 'REGISTRY_PAGE';
    case REGISTRY_DIRECT = 'REGISTRY_DIRECT';
    case REGISTRANT_CHANGE = 'REGISTRANT_CHANGE';
    case CONTACT_SUPPORT = 'CONTACT_SUPPORT';
}
