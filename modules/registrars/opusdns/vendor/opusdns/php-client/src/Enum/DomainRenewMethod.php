<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

/**
 * How the domain is renewed and who pays for it. With `opusdns`, OpusDNS renews the domain in your
 * account at the renewal price. With `transfer_in`, the domain is transferred from its connected
 * registrar into your OpusDNS account at the transfer price. With `connected_registrar`, the registrar
 * account the domain is connected through renews it and charges that account. OpusDNS charges nothing
 * in your account.
 */
enum DomainRenewMethod: string
{
    case OPUSDNS = 'opusdns';
    case TRANSFER_IN = 'transfer_in';
    case CONNECTED_REGISTRAR = 'connected_registrar';
}
