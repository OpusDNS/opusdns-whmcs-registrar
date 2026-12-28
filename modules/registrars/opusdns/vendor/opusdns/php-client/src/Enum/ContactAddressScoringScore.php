<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

/**
 * The first digit is 1 for a contradiction with reference data and 2 for none; the second is the
 * deepest part of the address that was confirmed: area (1), locality (2), street (3) or premise (4).
 */
enum ContactAddressScoringScore: string
{
    case AE00 = 'AE00';
    case ERROR = 'ERROR';
    case AC11 = 'AC11';
    case AC12 = 'AC12';
    case AC13 = 'AC13';
    case AC14 = 'AC14';
    case AC21 = 'AC21';
    case AC22 = 'AC22';
    case AC23 = 'AC23';
    case AC24 = 'AC24';
}
