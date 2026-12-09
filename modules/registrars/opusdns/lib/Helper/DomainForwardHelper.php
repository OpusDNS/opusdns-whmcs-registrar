<?php

declare(strict_types=1);

namespace WHMCS\Module\Registrar\OpusDNS\Helper;

use OpusDNS\Client\Model\DomainForward;
use OpusDNS\Client\Model\DomainForwardZone;
use OpusDNS\Client\Model\HttpRedirectListResponse;

class DomainForwardHelper
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function redirectRows(DomainForwardZone $forwardZone): array
    {
        $rows = [];

        foreach ($forwardZone->domainForwards as $forward) {
            foreach ([$forward->http, $forward->https] as $protocolSet) {
                $redirects = $protocolSet->redirects ?? [];
                $setIsProtected = array_filter(
                    $redirects,
                    static fn (HttpRedirectListResponse $redirect): bool => $redirect->protected,
                ) !== [];

                foreach ($redirects as $redirect) {
                    $rows[] = self::redirectRow($forward, $redirect, $setIsProtected);
                }
            }
        }

        return $rows;
    }

    /**
     * @return array<string, mixed>
     */
    private static function redirectRow(
        DomainForward $forward,
        HttpRedirectListResponse $redirect,
        bool $setIsProtected,
    ): array {
        $redirectData = $redirect->toArray();
        $hostname = rtrim($forward->hostname, '.');
        $targetHostname = rtrim($redirectData['target_hostname'], '.');

        return [
            'hostname' => $hostname,
            'enabled' => $forward->enabled,
            'protected' => $setIsProtected,
            'request_protocol' => $redirectData['request_protocol'],
            'request_path' => $redirectData['request_path'],
            'target_protocol' => $redirectData['target_protocol'],
            'target_hostname' => $targetHostname,
            'target_path' => $redirectData['target_path'],
            'redirect_code' => (int) $redirectData['redirect_code'],
            'source' => $redirectData['request_protocol'] . '://' . $hostname . $redirectData['request_path'],
            'target' => $redirectData['target_protocol'] . '://' . $targetHostname . $redirectData['target_path'],
        ];
    }
}
