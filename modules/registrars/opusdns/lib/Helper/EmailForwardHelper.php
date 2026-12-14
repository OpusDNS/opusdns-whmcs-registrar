<?php

declare(strict_types=1);

namespace WHMCS\Module\Registrar\OpusDNS\Helper;

use OpusDNS\Client\Model\EmailForwardZone;
use WHMCS\Module\Registrar\OpusDNS\Service\EmailForwards;

class EmailForwardHelper
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function aliasRows(EmailForwardZone $forwardZone): array
    {
        $rows = [];

        foreach ($forwardZone->emailForwards as $forward) {
            $hostname = rtrim($forward->hostname, '.');

            foreach ($forward->aliases as $alias) {
                $rows[] = [
                    'hostname' => $hostname,
                    'enabled' => $forward->enabled,
                    'alias' => $alias->alias,
                    'catch_all' => $alias->alias === EmailForwards::CATCH_ALL_ALIAS,
                    'address' => $alias->alias . '@' . $hostname,
                    'forward_to' => $alias->forwardTo,
                    'target' => implode(', ', $alias->forwardTo),
                ];
            }
        }

        return $rows;
    }
}
