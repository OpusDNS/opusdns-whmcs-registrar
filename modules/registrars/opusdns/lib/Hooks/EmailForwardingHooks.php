<?php

declare(strict_types=1);

namespace WHMCS\Module\Registrar\OpusDNS\Hooks;

use WHMCS\Domain\Domain;
use WHMCS\Module\Registrar\OpusDNS\ApiClientFactory;

/**
 * Redirects the WHMCS Email Forwarding page to the email forwards page for OpusDNS domains.
 */
class EmailForwardingHooks
{
    /**
     * ClientAreaPageDomainEmailForwarding: redirects to the module's email forwards page.
     *
     * @param array<string, mixed> $vars
     * @return array<string, mixed>
     */
    public static function redirectToEmailForwardsPage(array $vars): array
    {
        $domain = Domain::find($vars['domainid'] ?? 0);

        if (!$domain instanceof Domain || $domain->registrar !== ApiClientFactory::REGISTRAR) {
            return [];
        }

        header(
            'Location: clientarea.php?action=domaindetails&id=' . $domain->id
            . '&modop=custom&a=email_forwards&token=' . generate_token('plain')
        );
        exit;
    }
}
