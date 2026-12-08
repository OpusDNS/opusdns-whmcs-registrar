<?php

declare(strict_types=1);

namespace WHMCS\Module\Registrar\OpusDNS\Hooks;

use WHMCS\Domain\Domain;
use WHMCS\Module\Registrar\OpusDNS\ApiClientFactory;

/**
 * Redirects the WHMCS DNS Management page to the DNS zone page for OpusDNS domains.
 */
class DnsManagementHooks
{
    /**
     * ClientAreaPageDomainDNSManagement: redirects to the module's DNS zone page.
     *
     * @param array<string, mixed> $vars
     * @return array<string, mixed>
     */
    public static function redirectToZonePage(array $vars): array
    {
        $domain = Domain::find($vars['domainid'] ?? 0);

        if (!$domain instanceof Domain || $domain->registrar !== ApiClientFactory::REGISTRAR) {
            return [];
        }

        header(
            'Location: clientarea.php?action=domaindetails&id=' . $domain->id
            . '&modop=custom&a=dns_zone&token=' . generate_token('plain')
        );
        exit;
    }
}
