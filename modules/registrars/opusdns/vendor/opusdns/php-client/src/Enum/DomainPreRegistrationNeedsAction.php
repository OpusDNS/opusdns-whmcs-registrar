<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

enum DomainPreRegistrationNeedsAction: string
{
    case SIGNED_MARK_REQUIRED = 'signed_mark_required';
    case SIGNED_MARK_INVALID = 'signed_mark_invalid';
    case CONFIRMATION_REQUIRED = 'confirmation_required';
    case CONTACTS_REQUIRED = 'contacts_required';
    case MATCHING_DOMAIN_NOT_FOUND = 'matching_domain_not_found';
    case MATCHING_DOMAIN_RECENTLY_TRANSFERRED = 'matching_domain_recently_transferred';
    case MATCHING_DOMAIN_TOO_NEW = 'matching_domain_too_new';
    case MATCHING_DOMAIN_IN_ADD_PERIOD = 'matching_domain_in_add_period';
    case PRICE_CHANGED = 'price_changed';
    case INSUFFICIENT_FUNDS = 'insufficient_funds';
    case REGISTRATION_INVALID = 'registration_invalid';
}
