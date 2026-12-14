<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

enum DomainPreRegistrationSignedMarkStatus: string
{
    case VALID = 'valid';
    case NOT_VERIFIED = 'not_verified';
    case MALFORMED = 'malformed';
    case BAD_SIGNATURE = 'bad_signature';
    case UNTRUSTED_ISSUER = 'untrusted_issuer';
    case CERT_REVOKED = 'cert_revoked';
    case NOT_YET_VALID = 'not_yet_valid';
    case EXPIRED = 'expired';
    case REVOKED = 'revoked';
    case LABEL_MISMATCH = 'label_mismatch';
}
