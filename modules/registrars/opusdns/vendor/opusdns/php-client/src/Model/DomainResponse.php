<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\NextActionType;
use OpusDNS\Client\Enum\RenewalMode;
use OpusDNS\Client\Serializer;
use OpusDNS\Client\Union;

final class DomainResponse implements ApiModel
{
    /**
     * @param string $name The domain name
     * @param string $nameAce The domain name in its ASCII form.
     * @param string $nameUnicode The domain name in Unicode.
     * @param string $roid The registry object id of the domain
     * @param string $sld The second level domain
     * @param string $tld The top level domain of the domain
     * @param list<ActiveDomainVerificationResponse>|null $activeVerifications The domain's active verification cases,
     *     at most one per source (ICANN and the registry): what each still waits for and by when. Oldest first, by
     *     `opened_on`. Empty when no case is active.
     * @param string|null $authCode The auth code for the domain
     * @param \DateTimeImmutable|null $authCodeExpiresOn When the auth code expires
     * @param \DateTimeImmutable|null $canceledOn When the domain was deleted
     * @param DomainRegistrarCredentialResponse|DomainAmsAccountResponse|null $connectedAccount The connected account this domain is
     *     synced from or managed on: a registrar credential (`ras`) or the organization's own registry accreditation
     *     (`ams`). Null unless `include=connected_account` is requested, and null even then for natively registered
     *     domains, for domains on operator-managed registry accounts, and when the connected account was deleted.
     * @param list<DomainContactResponse>|null $contacts The contacts of the domain
     * @param \DateTimeImmutable|null $createdOn The date/time the entry was created on
     * @param list<ObjectCustomFieldResponse>|null $customFields Every custom field the domain's owner sees, by
     *     priority, then key, each with the domain's value, null when it has none. Null unless
     *     `include=custom_fields` is requested, or a create, transfer or update request sets `custom_fields`.
     * @param \DateTimeImmutable|null $deletedOn Deprecated, always null. For the date a deleted domain is removed
     *     for good, read `next_action_on` where `next_action_type` is `purge`; `canceled_on` is when it was deleted.
     * @param string|null $domainId TypeID prefix: domain.
     * @param \DateTimeImmutable|null $expiresOn When the domain expires
     * @param list<DomainHostResponse>|null $hosts The subordinate hosts of the domain
     * @param bool $isPremium Whether the registry labelled this domain premium when we registered or transferred it
     *     in. Set then and not changed afterwards; a premium domain renews at the price the registry quotes at
     *     renewal time.
     * @param list<DomainMarketplaceListingResponse>|null $marketplaceListings The domain's marketplace listings that
     *     are `pending`, `active` or `withdrawing`, or `sold` with the sale still in progress, newest first; empty
     *     when there is none. Null unless `include=marketplace_listings` is requested.
     * @param list<Nameserver>|null $nameservers The nameservers of the domain in the order they were set.
     * @param \DateTimeImmutable|null $nextActionOn When the action in `next_action_type` is due. Null when
     *     `next_action_type` is null. Can lie in the past while the action is still being retried.
     * @param NextActionType|string|null $nextActionType What OpusDNS does to the domain next on its own: `renew`
     *     (renewed and charged; for monthly billing, the next monthly charge), `expire` (deleted because the renewal
     *     mode is 'expire') or `purge` (already deleted, removed for good on that date; a restore is only possible
     *     during the registry's redemption period, which ends earlier). Null for externally managed domains and when
     *     no date is scheduled. More values may be added; treat unknown values as 'other'.
     * @param string|null $ownerId The organization that owns the domain TypeID prefix: organization.
     * @param bool $readOnly Whether the domain is read-only in OpusDNS. When `true`, the domain is listed in your
     *     portfolio but cannot be managed — for example while it awaits a migration or is locked for legal
     *     reasons. A domain held at another registrar is normally not read-only, but only the changes that OpusDNS
     *     can forward to that registrar are accepted. The flag is set and removed by OpusDNS; it cannot be changed
     *     through the API.
     * @param \DateTimeImmutable|null $registeredOn When the domain was registered
     * @param DomainRegistrantChangeResponse|null $registrantChange The change of registrant in progress, or else the
     *     completed one whose transfer lock is still active. Null unless `include=registrant_change` is requested,
     *     and null even then when there is neither.
     * @param string|null $registryAccountId TypeID prefix: registry_account.
     * @param list<string>|null $registryStatuses All the domain statuses
     * @param RenewalMode|string|null $renewalMode The renewal mode of the domain
     * @param string|null $renewalPeriod Renewal period of the domain as an ISO 8601 duration (e.g. 'P1M', 'P1Y').
     *     Null when the domain is not set to renew (renewal mode 'expire') or has no active subscription.
     * @param DomainRenewalPriceResponse|null $renewalPrice Price this organization pays to renew this domain for one
     *     year. Only included when ?include=renewal_price is specified.
     * @param list<StatusTagResponse>|null $statusTags Status tags assigned to this domain. Null unless
     *     `include=tags` is requested.
     * @param list<TagEnrichedResponse>|null $tags User tags assigned to this domain. Null unless `include=tags` is
     *     requested.
     * @param bool $transferLock Whether the domain is locked for transfer
     * @param \DateTimeImmutable|null $transferredOn When the domain was last transferred to us
     * @param \DateTimeImmutable|null $updatedOn The date/time the entry was last updated on
     * @param VerificationResponse|null $verificationRequired Deprecated, read `active_verifications` instead. What
     *     the domain's active verification cases still wait for: who asks, the claims and the earliest deadline of
     *     each type, merged over all cases. Null when no case is active.
     */
    public function __construct(
        public readonly string $name,
        public readonly string $nameAce,
        public readonly string $nameUnicode,
        public readonly string $roid,
        public readonly string $sld,
        public readonly string $tld,
        public readonly ?array $activeVerifications = null,
        public readonly ?string $authCode = null,
        public readonly ?\DateTimeImmutable $authCodeExpiresOn = null,
        public readonly ?\DateTimeImmutable $canceledOn = null,
        public readonly DomainRegistrarCredentialResponse|DomainAmsAccountResponse|null $connectedAccount = null,
        public readonly ?array $contacts = null,
        public readonly ?\DateTimeImmutable $createdOn = null,
        public readonly ?array $customFields = null,
        public readonly ?\DateTimeImmutable $deletedOn = null,
        public readonly ?string $domainId = null,
        public readonly ?\DateTimeImmutable $expiresOn = null,
        public readonly ?array $hosts = null,
        public readonly bool $isPremium = false,
        public readonly ?array $marketplaceListings = null,
        public readonly ?array $nameservers = null,
        public readonly ?\DateTimeImmutable $nextActionOn = null,
        public readonly NextActionType|string|null $nextActionType = null,
        public readonly ?string $ownerId = null,
        public readonly bool $readOnly = false,
        public readonly ?\DateTimeImmutable $registeredOn = null,
        public readonly ?DomainRegistrantChangeResponse $registrantChange = null,
        public readonly ?string $registryAccountId = null,
        public readonly ?array $registryStatuses = null,
        public readonly RenewalMode|string|null $renewalMode = null,
        public readonly ?string $renewalPeriod = null,
        public readonly ?DomainRenewalPriceResponse $renewalPrice = null,
        public readonly ?array $statusTags = null,
        public readonly ?array $tags = null,
        public readonly bool $transferLock = false,
        public readonly ?\DateTimeImmutable $transferredOn = null,
        public readonly ?\DateTimeImmutable $updatedOn = null,
        public readonly ?VerificationResponse $verificationRequired = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            name: $data['name'],
            nameAce: $data['name_ace'],
            nameUnicode: $data['name_unicode'],
            roid: $data['roid'],
            sld: $data['sld'],
            tld: $data['tld'],
            activeVerifications: isset($data['active_verifications']) ? array_map(static fn (array $item): ActiveDomainVerificationResponse => ActiveDomainVerificationResponse::fromArray($item), $data['active_verifications']) : null,
            authCode: $data['auth_code'] ?? null,
            authCodeExpiresOn: isset($data['auth_code_expires_on']) ? new \DateTimeImmutable($data['auth_code_expires_on']) : null,
            canceledOn: isset($data['canceled_on']) ? new \DateTimeImmutable($data['canceled_on']) : null,
            connectedAccount: isset($data['connected_account']) ? Union::discriminate($data['connected_account'], 'type', ['ams' => DomainAmsAccountResponse::class, 'ras' => DomainRegistrarCredentialResponse::class]) : null,
            contacts: isset($data['contacts']) ? array_map(static fn (array $item): DomainContactResponse => DomainContactResponse::fromArray($item), $data['contacts']) : null,
            createdOn: isset($data['created_on']) ? new \DateTimeImmutable($data['created_on']) : null,
            customFields: isset($data['custom_fields']) ? array_map(static fn (array $item): ObjectCustomFieldResponse => ObjectCustomFieldResponse::fromArray($item), $data['custom_fields']) : null,
            deletedOn: isset($data['deleted_on']) ? new \DateTimeImmutable($data['deleted_on']) : null,
            domainId: $data['domain_id'] ?? null,
            expiresOn: isset($data['expires_on']) ? new \DateTimeImmutable($data['expires_on']) : null,
            hosts: isset($data['hosts']) ? array_map(static fn (array $item): DomainHostResponse => DomainHostResponse::fromArray($item), $data['hosts']) : null,
            isPremium: $data['is_premium'] ?? false,
            marketplaceListings: isset($data['marketplace_listings']) ? array_map(static fn (array $item): DomainMarketplaceListingResponse => DomainMarketplaceListingResponse::fromArray($item), $data['marketplace_listings']) : null,
            nameservers: isset($data['nameservers']) ? array_map(static fn (array $item): Nameserver => Nameserver::fromArray($item), $data['nameservers']) : null,
            nextActionOn: isset($data['next_action_on']) ? new \DateTimeImmutable($data['next_action_on']) : null,
            nextActionType: isset($data['next_action_type']) ? NextActionType::tryFrom($data['next_action_type']) ?? $data['next_action_type'] : null,
            ownerId: $data['owner_id'] ?? null,
            readOnly: $data['read_only'] ?? false,
            registeredOn: isset($data['registered_on']) ? new \DateTimeImmutable($data['registered_on']) : null,
            registrantChange: isset($data['registrant_change']) ? DomainRegistrantChangeResponse::fromArray($data['registrant_change']) : null,
            registryAccountId: $data['registry_account_id'] ?? null,
            registryStatuses: $data['registry_statuses'] ?? null,
            renewalMode: isset($data['renewal_mode']) ? RenewalMode::tryFrom($data['renewal_mode']) ?? $data['renewal_mode'] : null,
            renewalPeriod: $data['renewal_period'] ?? null,
            renewalPrice: isset($data['renewal_price']) ? DomainRenewalPriceResponse::fromArray($data['renewal_price']) : null,
            statusTags: isset($data['status_tags']) ? array_map(static fn (array $item): StatusTagResponse => StatusTagResponse::fromArray($item), $data['status_tags']) : null,
            tags: isset($data['tags']) ? array_map(static fn (array $item): TagEnrichedResponse => TagEnrichedResponse::fromArray($item), $data['tags']) : null,
            transferLock: $data['transfer_lock'] ?? false,
            transferredOn: isset($data['transferred_on']) ? new \DateTimeImmutable($data['transferred_on']) : null,
            updatedOn: isset($data['updated_on']) ? new \DateTimeImmutable($data['updated_on']) : null,
            verificationRequired: isset($data['verification_required']) ? VerificationResponse::fromArray($data['verification_required']) : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'name' => $this->name,
                'name_ace' => $this->nameAce,
                'name_unicode' => $this->nameUnicode,
                'roid' => $this->roid,
                'sld' => $this->sld,
                'tld' => $this->tld,
            ],
            optional: [
                'active_verifications' => $this->activeVerifications,
                'auth_code' => $this->authCode,
                'auth_code_expires_on' => $this->authCodeExpiresOn,
                'canceled_on' => $this->canceledOn,
                'connected_account' => $this->connectedAccount,
                'contacts' => $this->contacts,
                'created_on' => $this->createdOn,
                'custom_fields' => $this->customFields,
                'deleted_on' => $this->deletedOn,
                'domain_id' => $this->domainId,
                'expires_on' => $this->expiresOn,
                'hosts' => $this->hosts,
                'is_premium' => $this->isPremium,
                'marketplace_listings' => $this->marketplaceListings,
                'nameservers' => $this->nameservers,
                'next_action_on' => $this->nextActionOn,
                'next_action_type' => $this->nextActionType,
                'owner_id' => $this->ownerId,
                'read_only' => $this->readOnly,
                'registered_on' => $this->registeredOn,
                'registrant_change' => $this->registrantChange,
                'registry_account_id' => $this->registryAccountId,
                'registry_statuses' => $this->registryStatuses,
                'renewal_mode' => $this->renewalMode,
                'renewal_period' => $this->renewalPeriod,
                'renewal_price' => $this->renewalPrice,
                'status_tags' => $this->statusTags,
                'tags' => $this->tags,
                'transfer_lock' => $this->transferLock,
                'transferred_on' => $this->transferredOn,
                'updated_on' => $this->updatedOn,
                'verification_required' => $this->verificationRequired,
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
