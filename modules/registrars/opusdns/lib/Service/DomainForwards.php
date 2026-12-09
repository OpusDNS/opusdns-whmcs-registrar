<?php

declare(strict_types=1);

namespace WHMCS\Module\Registrar\OpusDNS\Service;

use InvalidArgumentException;
use OpusDNS\Client\Client;
use OpusDNS\Client\Enum\HttpProtocol;
use OpusDNS\Client\Enum\RedirectCode;
use OpusDNS\Client\Model\DomainForward;
use OpusDNS\Client\Model\DomainForwardCreateRequest;
use OpusDNS\Client\Model\DomainForwardProtocolSetRequest;
use OpusDNS\Client\Model\DomainForwardProtocolSetResponse;
use OpusDNS\Client\Model\DomainForwardSetCreateRequest;
use OpusDNS\Client\Model\DomainForwardSetRequest;
use OpusDNS\Client\Model\HttpRedirectListResponse;
use OpusDNS\Client\Model\HttpRedirectRequest;

class DomainForwards
{
    private const WILDCARD_PREFIX = '*.';

    public function __construct(private readonly Client $client)
    {
    }

    /**
     * @param array<string, mixed> $fields
     */
    public function addRedirect(string $zoneName, array $fields): void
    {
        $hostname = self::hostnameInZone($zoneName, $fields['hostname'] ?? '');
        $requestProtocol = self::protocol($fields['request_protocol'] ?? '');
        $redirect = self::redirect($hostname, $requestProtocol, $fields);
        $forward = $this->findForward($zoneName, $hostname);

        if ($forward === null) {
            $protocolSet = new DomainForwardProtocolSetRequest([$redirect]);

            $this->client->domainForward()->createDomainForwardV2(new DomainForwardCreateRequest(
                hostname: $hostname,
                enabled: self::enabled($fields['enabled'] ?? ''),
                http: $requestProtocol === HttpProtocol::HTTP ? $protocolSet : null,
                https: $requestProtocol === HttpProtocol::HTTPS ? $protocolSet : null,
            ));

            return;
        }

        $existingRedirects = self::redirectsOf($forward, $requestProtocol);

        if ($existingRedirects === null) {
            $this->client->domainForward()->createDomainForwardSet(
                $hostname,
                new DomainForwardSetCreateRequest($requestProtocol, [$redirect]),
            );

            return;
        }

        self::assertPathIsFree($existingRedirects, $redirect->requestPath);

        $this->replaceSet($hostname, $requestProtocol, [...$existingRedirects, $redirect]);
    }

    /**
     * @param array<string, mixed> $fields
     */
    public function updateRedirect(string $zoneName, array $fields, mixed $originalRequestPath): void
    {
        $hostname = self::hostnameInZone($zoneName, $fields['hostname'] ?? '');
        $requestProtocol = self::protocol($fields['request_protocol'] ?? '');
        $redirect = self::redirect($hostname, $requestProtocol, $fields);
        $forward = $this->findForward($zoneName, $hostname);
        $redirects = $forward === null ? [] : self::redirectsOf($forward, $requestProtocol) ?? [];
        $originalIndex = self::indexOfPath($redirects, $originalRequestPath);

        unset($redirects[$originalIndex]);
        self::assertPathIsFree($redirects, $redirect->requestPath);

        $redirects[$originalIndex] = $redirect;
        ksort($redirects);

        $this->replaceSet($hostname, $requestProtocol, $redirects);
    }

    /**
     * @param array<mixed> $redirectKeys
     */
    public function removeRedirects(string $zoneName, array $redirectKeys): void
    {
        $pathsToRemove = [];

        foreach ($redirectKeys as $redirectKey) {
            if (!is_array($redirectKey)) {
                throw new InvalidArgumentException('Invalid forward data');
            }

            $hostname = self::hostnameInZone($zoneName, $redirectKey['hostname'] ?? '');
            $requestProtocol = self::protocol($redirectKey['request_protocol'] ?? '');
            $pathsToRemove[$hostname][$requestProtocol->value][] = $redirectKey['request_path'] ?? '';
        }

        $forwards = $this->forwardsByHostname($zoneName);
        $changedSets = [];
        $hostnamesLeftEmpty = [];

        foreach ($pathsToRemove as $hostname => $pathsByProtocol) {
            $forward = $forwards[$hostname] ?? throw new InvalidArgumentException('The forward does not exist');
            $hasRedirectsLeft = false;

            foreach (HttpProtocol::cases() as $protocol) {
                if (!isset($pathsByProtocol[$protocol->value])) {
                    $untouchedRedirects = self::protocolSet($forward, $protocol)->redirects ?? [];
                    $hasRedirectsLeft = $hasRedirectsLeft || $untouchedRedirects !== [];
                    continue;
                }

                $redirects = self::redirectsOf($forward, $protocol) ?? [];

                foreach ($pathsByProtocol[$protocol->value] as $requestPath) {
                    unset($redirects[self::indexOfPath($redirects, $requestPath)]);
                }

                $changedSets[$hostname][$protocol->value] = $redirects;
                $hasRedirectsLeft = $hasRedirectsLeft || $redirects !== [];
            }

            if (!$hasRedirectsLeft) {
                $hostnamesLeftEmpty[] = $hostname;
            }
        }

        foreach ($changedSets as $hostname => $redirectsByProtocol) {
            if (in_array($hostname, $hostnamesLeftEmpty, true)) {
                $this->client->domainForward()->deleteDomainForward($hostname);
                continue;
            }

            foreach ($redirectsByProtocol as $protocolValue => $redirects) {
                $protocol = HttpProtocol::from($protocolValue);

                if ($redirects === []) {
                    $this->client->domainForward()->deleteDomainForwardSet($protocol, $hostname);
                } else {
                    $this->replaceSet($hostname, $protocol, $redirects);
                }
            }
        }
    }

    public function enableForward(string $zoneName, mixed $hostname): void
    {
        $this->client->domainForward()->enableDomainForward(self::hostnameInZone($zoneName, $hostname));
    }

    public function disableForward(string $zoneName, mixed $hostname): void
    {
        $this->client->domainForward()->disableDomainForward(self::hostnameInZone($zoneName, $hostname));
    }

    /**
     * @param array<HttpRedirectRequest> $redirects
     */
    private function replaceSet(string $hostname, HttpProtocol $protocol, array $redirects): void
    {
        $this->client->domainForward()->updateDomainForwardSet(
            $protocol,
            $hostname,
            new DomainForwardSetRequest(array_values($redirects)),
        );
    }

    private function findForward(string $zoneName, string $hostname): ?DomainForward
    {
        return $this->forwardsByHostname($zoneName)[$hostname] ?? null;
    }

    /**
     * @return array<string, DomainForward>
     */
    private function forwardsByHostname(string $zoneName): array
    {
        $forwards = [];

        foreach ($this->client->dns()->listZoneDomainForwards($zoneName)->domainForwards as $forward) {
            $forwards[strtolower(rtrim($forward->hostname, '.'))] = $forward;
        }

        return $forwards;
    }

    /**
     * @return list<HttpRedirectRequest>|null
     */
    private static function redirectsOf(DomainForward $forward, HttpProtocol $protocol): ?array
    {
        $protocolSet = self::protocolSet($forward, $protocol);

        if ($protocolSet === null) {
            return null;
        }

        return array_map(
            static function (HttpRedirectListResponse $redirect): HttpRedirectRequest {
                if ($redirect->protected) {
                    throw new InvalidArgumentException('Protected forwards cannot be changed');
                }

                return new HttpRedirectRequest(
                    redirectCode: $redirect->redirectCode,
                    requestPath: $redirect->requestPath,
                    targetHostname: $redirect->targetHostname,
                    targetPath: $redirect->targetPath,
                    targetProtocol: $redirect->targetProtocol,
                );
            },
            $protocolSet->redirects,
        );
    }

    private static function protocolSet(DomainForward $forward, HttpProtocol $protocol): ?DomainForwardProtocolSetResponse
    {
        return $protocol === HttpProtocol::HTTP ? $forward->http : $forward->https;
    }

    /**
     * @param array<HttpRedirectRequest> $redirects
     */
    private static function indexOfPath(array $redirects, mixed $requestPath): int
    {
        foreach ($redirects as $index => $redirect) {
            if ($redirect->requestPath === $requestPath) {
                return $index;
            }
        }

        throw new InvalidArgumentException('The forward does not exist');
    }

    /**
     * @param array<HttpRedirectRequest> $redirects
     */
    private static function assertPathIsFree(array $redirects, string $requestPath): void
    {
        foreach ($redirects as $redirect) {
            if ($redirect->requestPath === $requestPath) {
                throw new InvalidArgumentException('A forward with this source already exists');
            }
        }
    }

    /**
     * @param array<string, mixed> $fields
     */
    private static function redirect(string $hostname, HttpProtocol $requestProtocol, array $fields): HttpRedirectRequest
    {
        if ($requestProtocol === HttpProtocol::HTTPS && str_starts_with($hostname, self::WILDCARD_PREFIX)) {
            throw new InvalidArgumentException('HTTPS for wildcard hostnames is not yet available');
        }

        $targetProtocol = self::protocol($fields['target_protocol'] ?? '');

        if ($requestProtocol === HttpProtocol::HTTPS && $targetProtocol === HttpProtocol::HTTP) {
            throw new InvalidArgumentException('An HTTPS source cannot be forwarded to HTTP');
        }

        return new HttpRedirectRequest(
            redirectCode: self::redirectCode($fields['redirect_code'] ?? ''),
            requestPath: self::path($fields['request_path'] ?? '', 'Source path must start with /'),
            targetHostname: self::targetHostname($fields['target_hostname'] ?? ''),
            targetPath: self::path($fields['target_path'] ?? '', 'Destination path must start with /'),
            targetProtocol: $targetProtocol,
        );
    }

    private static function hostnameInZone(string $zoneName, mixed $hostname): string
    {
        $hostname = is_string($hostname) ? strtolower(rtrim(trim($hostname), '.')) : '';
        $zoneName = strtolower(rtrim($zoneName, '.'));
        $withoutWildcard = str_starts_with($hostname, self::WILDCARD_PREFIX)
            ? substr($hostname, strlen(self::WILDCARD_PREFIX))
            : $hostname;

        if ($withoutWildcard !== $zoneName && !str_ends_with($withoutWildcard, '.' . $zoneName)) {
            throw new InvalidArgumentException('The source hostname must be inside the zone');
        }

        if (!self::isHostname($withoutWildcard)) {
            throw new InvalidArgumentException('Source hostname is not valid');
        }

        return $hostname;
    }

    private static function targetHostname(mixed $hostname): string
    {
        $hostname = is_string($hostname) ? strtolower(rtrim(trim($hostname), '.')) : '';

        if ($hostname === '') {
            throw new InvalidArgumentException('Destination hostname is required');
        }

        if (!self::isHostname($hostname)) {
            throw new InvalidArgumentException('Destination hostname is not valid');
        }

        return $hostname;
    }

    private static function isHostname(string $hostname): bool
    {
        return filter_var($hostname, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false
            && str_contains($hostname, '.');
    }

    private static function path(mixed $path, string $errorMessage): string
    {
        $path = is_string($path) ? trim($path) : '';

        if (!str_starts_with($path, '/') || preg_match('/\s/', $path) === 1) {
            throw new InvalidArgumentException($errorMessage);
        }

        return $path;
    }

    private static function protocol(mixed $protocol): HttpProtocol
    {
        $httpProtocol = is_string($protocol) ? HttpProtocol::tryFrom(strtolower(trim($protocol))) : null;

        if ($httpProtocol === null) {
            throw new InvalidArgumentException('The protocol must be http or https');
        }

        return $httpProtocol;
    }

    private static function enabled(mixed $enabled): bool
    {
        $isEnabled = filter_var($enabled, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($isEnabled === null || $enabled === '') {
            throw new InvalidArgumentException('The status must be enabled or disabled');
        }

        return $isEnabled;
    }

    private static function redirectCode(mixed $redirectCode): RedirectCode
    {
        $code = is_numeric($redirectCode) ? RedirectCode::tryFrom((int) $redirectCode) : null;

        if ($code === null) {
            throw new InvalidArgumentException('The forward type is not valid');
        }

        return $code;
    }
}
