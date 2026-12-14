<?php

declare(strict_types=1);

namespace WHMCS\Module\Registrar\OpusDNS\Service;

use InvalidArgumentException;
use OpusDNS\Client\Client;
use OpusDNS\Client\Exception\NotFoundException;
use OpusDNS\Client\Model\DnsZoneCreate;
use OpusDNS\Client\Model\EmailForwardAlias;
use OpusDNS\Client\Model\EmailForwardAliasCreate;
use OpusDNS\Client\Model\EmailForwardAliasUpdate;
use OpusDNS\Client\Model\EmailForwardCreate;
use OpusDNS\Client\Model\EmailForwardResponse;

class EmailForwards
{
    public const CATCH_ALL_ALIAS = '*';

    public function __construct(private readonly Client $client)
    {
    }

    /**
     * @param array<string, mixed> $fields
     */
    public function addAlias(string $zoneName, array $fields): void
    {
        $hostname = self::hostnameInZone($zoneName, $fields['hostname'] ?? '');
        $aliasName = self::aliasName($fields['alias'] ?? '');
        $forwardTo = self::forwardTo($fields['forward_to'] ?? []);
        $forward = $this->findOrCreateZone($zoneName)[$hostname] ?? null;

        if ($forward === null) {
            $this->client->emailForward()->createEmailForward(new EmailForwardCreate(
                hostname: $hostname,
                aliases: [new EmailForwardAliasCreate($aliasName, $forwardTo)],
                enabled: self::enabled($fields['enabled'] ?? ''),
            ));

            return;
        }

        if (self::findAlias($forward, $aliasName) !== null) {
            throw new InvalidArgumentException('A forward for this address already exists');
        }

        $this->client->emailForward()->createEmailForwardAlias(
            $forward->emailForwardId,
            new EmailForwardAliasCreate($aliasName, $forwardTo),
        );
    }

    /**
     * @param array<string, mixed> $fields
     */
    public function updateAlias(string $zoneName, array $fields): void
    {
        $forward = $this->forwardOf($zoneName, $fields['hostname'] ?? '');
        $alias = self::aliasOf($forward, $fields['alias'] ?? '');

        $this->client->emailForward()->updateEmailForwardAlias(
            $forward->emailForwardId,
            $alias->emailForwardAliasId,
            new EmailForwardAliasUpdate(self::forwardTo($fields['forward_to'] ?? [])),
        );
    }

    /**
     * @param array<mixed> $aliasKeys
     */
    public function removeAliases(string $zoneName, array $aliasKeys): void
    {
        $forwards = $this->forwardsByHostname($zoneName);
        $aliasesToRemove = [];

        foreach ($aliasKeys as $aliasKey) {
            if (!is_array($aliasKey)) {
                throw new InvalidArgumentException('Invalid forward data');
            }

            $hostname = self::hostnameInZone($zoneName, $aliasKey['hostname'] ?? '');
            $forward = $forwards[$hostname] ?? throw new InvalidArgumentException('The forward does not exist');
            $alias = self::aliasOf($forward, $aliasKey['alias'] ?? '');
            $aliasesToRemove[$hostname][$alias->emailForwardAliasId] = $alias;
        }

        foreach ($aliasesToRemove as $hostname => $aliases) {
            $forward = $forwards[$hostname];

            if (count($aliases) === count($forward->aliases)) {
                $this->client->emailForward()->deleteEmailForward($forward->emailForwardId);
                continue;
            }

            foreach ($aliases as $alias) {
                $this->client->emailForward()->deleteEmailForwardAlias(
                    $forward->emailForwardId,
                    $alias->emailForwardAliasId,
                );
            }
        }
    }

    public function enableForward(string $zoneName, mixed $hostname): void
    {
        $this->client->emailForward()->enableEmailForward($this->forwardOf($zoneName, $hostname)->emailForwardId);
    }

    public function disableForward(string $zoneName, mixed $hostname): void
    {
        $this->client->emailForward()->disableEmailForward($this->forwardOf($zoneName, $hostname)->emailForwardId);
    }

    private function forwardOf(string $zoneName, mixed $hostname): EmailForwardResponse
    {
        return $this->forwardsByHostname($zoneName)[self::hostnameInZone($zoneName, $hostname)]
            ?? throw new InvalidArgumentException('The forward does not exist');
    }

    /**
     * @return array<string, EmailForwardResponse>
     */
    private function findOrCreateZone(string $zoneName): array
    {
        try {
            return $this->forwardsByHostname($zoneName);
        } catch (NotFoundException) {
            $this->client->dns()->createZone(new DnsZoneCreate($zoneName));

            return [];
        }
    }

    /**
     * @return array<string, EmailForwardResponse>
     */
    private function forwardsByHostname(string $zoneName): array
    {
        $forwards = [];

        foreach ($this->client->dns()->listZoneEmailForwards($zoneName)->emailForwards as $forward) {
            $forwards[strtolower(rtrim($forward->hostname, '.'))] = $forward;
        }

        return $forwards;
    }

    private static function aliasOf(EmailForwardResponse $forward, mixed $aliasName): EmailForwardAlias
    {
        return self::findAlias($forward, self::aliasName($aliasName))
            ?? throw new InvalidArgumentException('The forward does not exist');
    }

    private static function findAlias(EmailForwardResponse $forward, string $aliasName): ?EmailForwardAlias
    {
        foreach ($forward->aliases as $alias) {
            if (strtolower($alias->alias) === $aliasName) {
                return $alias;
            }
        }

        return null;
    }

    private static function hostnameInZone(string $zoneName, mixed $hostname): string
    {
        $hostname = is_string($hostname) ? strtolower(rtrim(trim($hostname), '.')) : '';
        $zoneName = strtolower(rtrim($zoneName, '.'));

        if ($hostname !== $zoneName && !str_ends_with($hostname, '.' . $zoneName)) {
            throw new InvalidArgumentException('The hostname must be inside the domain');
        }

        if (filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) {
            throw new InvalidArgumentException('The hostname is not valid');
        }

        return $hostname;
    }

    private static function aliasName(mixed $aliasName): string
    {
        $aliasName = is_string($aliasName) ? strtolower(trim($aliasName)) : '';

        if ($aliasName === '') {
            throw new InvalidArgumentException('The address is required');
        }

        if ($aliasName !== self::CATCH_ALL_ALIAS && !self::isEmailAddress($aliasName . '@example.com')) {
            throw new InvalidArgumentException('The address is not valid');
        }

        return $aliasName;
    }

    /**
     * @return list<string>
     */
    private static function forwardTo(mixed $addresses): array
    {
        $forwardTo = [];

        foreach (is_array($addresses) ? $addresses : [] as $address) {
            $address = is_string($address) ? strtolower(trim($address)) : '';

            if (!self::isEmailAddress($address)) {
                throw new InvalidArgumentException('Every destination must be a valid email address');
            }

            if (in_array($address, $forwardTo, true)) {
                throw new InvalidArgumentException('Every destination must be unique');
            }

            $forwardTo[] = $address;
        }

        if ($forwardTo === []) {
            throw new InvalidArgumentException('At least one destination is required');
        }

        return $forwardTo;
    }

    private static function isEmailAddress(string $address): bool
    {
        return filter_var($address, FILTER_VALIDATE_EMAIL) !== false;
    }

    private static function enabled(mixed $enabled): bool
    {
        $isEnabled = filter_var($enabled, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($isEnabled === null || $enabled === '') {
            throw new InvalidArgumentException('The status must be enabled or disabled');
        }

        return $isEnabled;
    }
}
