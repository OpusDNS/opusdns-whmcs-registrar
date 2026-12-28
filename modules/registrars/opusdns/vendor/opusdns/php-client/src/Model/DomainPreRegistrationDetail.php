<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\Currency;
use OpusDNS\Client\Enum\DomainContactType;
use OpusDNS\Client\Enum\DomainPreRegistrationNeedsAction;
use OpusDNS\Client\Enum\DomainPreRegistrationPhase;
use OpusDNS\Client\Enum\DomainPreRegistrationPublicStage;
use OpusDNS\Client\Enum\DomainPreRegistrationSignedMarkStatus;
use OpusDNS\Client\Serializer;

/**
 * The `domain_pre_registration` part of an item.
 */
final class DomainPreRegistrationDetail implements ApiModel
{
    /**
     * @param list<DomainContactResponse> $contacts The contacts the domain is registered with, as on a domain.
     *     Priority Access: the matching domain's, taken once it qualifies and kept in step with it until the item is
     *     submitted
     * @param string $domain Domain name (ASCII form)
     * @param \DateTimeImmutable $holdOn When the funds are held at the then current price; what `needs_action` lists
     *     must be provided by then
     * @param list<string> $missingConfirmations The keys of the TLD's `legal_requirements` confirmations not yet
     *     given (with `confirmation_required`), e.g. `MUSIC_REGISTRANT_ATTESTATION`
     * @param list<DomainContactType|string> $missingContacts The contact roles the phase requires that
     *     `registration.contacts` lacks (with `contacts_required`), e.g. `registrant`
     * @param list<DomainPreRegistrationNeedsAction|string> $needsAction What keeps the item from being submitted.
     *     The customer provides `signed_mark_required`, `confirmation_required` and `contacts_required`, and
     *     replaces the SMD file for `signed_mark_invalid` (`signed_mark_status` says why); the `matching_domain_*`
     *     codes are checked again while the item is `requested`, and `matching_domain_recently_transferred` and
     *     `matching_domain_in_add_period` clear by themselves at `eligible_from`. Treat a value you do not know as
     *     an open action: codes can be added.
     * @param DomainPreRegistrationPhase|string $phase The launch phase the item is submitted in. Treat a value you
     *     do not know as a phase: phases can be added.
     * @param \DateTimeImmutable $phaseStartsOn When the phase opens
     * @param bool $premium Whether the domain is premium; `price` is then the premium price
     * @param DomainPreRegistrationPublicStage|string $stage Where the pre-registration stands. Treat a value you do
     *     not know as `requested`: stages can be added.
     * @param string|null $domainId The registered domain, as on `GET /v1/domains/{domain_reference}`. Null until
     *     `stage` is `registered`.
     * @param \DateTimeImmutable|null $eligibleFrom Priority Access: when the `matching_domain_*` code in
     *     `needs_action` clears
     * @param string|null $matchingDomain Priority Access (`limited_registration`): your domain whose registrant may
     *     pre-register this one, e.g. `acme.com` for `acme.web`
     * @param string|null $newPrice With `price_changed` in `needs_action`: the price the funds would be held at now,
     *     in `new_price_currency`. Send it as `expected_price` in a change of the item to confirm it. `null` when
     *     the current price is not known, or is not in the item's `currency` (your billing currency changed): send
     *     the price you expect as `expected_price`.
     * @param Currency|string|null $newPriceCurrency Currency of `new_price`: the item's `currency`
     * @param DomainPreRegistrationSignedMarkStatus|string|null $signedMarkStatus The SMD file validated against the
     *     Trademark Clearinghouse, for a phase with `smd_required`: `valid`, or `not_verified` while it could not be
     *     validated yet (the item is not held up, and the file is validated again within the hour; on the recheck, a
     *     file that did not change keeps its last result). Any other value says why the file is refused, with
     *     `signed_mark_invalid` in `needs_action`: `malformed`, `bad_signature`, `untrusted_issuer`, `cert_revoked`
     *     (its certificate is revoked), `revoked` (the SMD is revoked), `not_yet_valid` or `expired` (not valid now
     *     or, for a phase not open yet, when it opens), `label_mismatch` (does not cover the domain's name). Null
     *     without an SMD file or when the phase needs none. Values can be added: `needs_action` says whether the
     *     file holds the item up.
     */
    public function __construct(
        public readonly array $contacts,
        public readonly string $domain,
        public readonly \DateTimeImmutable $holdOn,
        public readonly array $missingConfirmations,
        public readonly array $missingContacts,
        public readonly array $needsAction,
        public readonly DomainPreRegistrationPhase|string $phase,
        public readonly \DateTimeImmutable $phaseStartsOn,
        public readonly bool $premium,
        public readonly DomainPreRegistrationPublicStage|string $stage,
        public readonly ?string $domainId = null,
        public readonly ?\DateTimeImmutable $eligibleFrom = null,
        public readonly ?string $matchingDomain = null,
        public readonly ?string $newPrice = null,
        public readonly Currency|string|null $newPriceCurrency = null,
        public readonly DomainPreRegistrationSignedMarkStatus|string|null $signedMarkStatus = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            contacts: array_map(static fn (array $item): DomainContactResponse => DomainContactResponse::fromArray($item), $data['contacts']),
            domain: $data['domain'],
            holdOn: new \DateTimeImmutable($data['hold_on']),
            missingConfirmations: $data['missing_confirmations'],
            missingContacts: array_map(static fn (string $item): DomainContactType|string => DomainContactType::tryFrom($item) ?? $item, $data['missing_contacts']),
            needsAction: array_map(static fn (string $item): DomainPreRegistrationNeedsAction|string => DomainPreRegistrationNeedsAction::tryFrom($item) ?? $item, $data['needs_action']),
            phase: DomainPreRegistrationPhase::tryFrom($data['phase']) ?? $data['phase'],
            phaseStartsOn: new \DateTimeImmutable($data['phase_starts_on']),
            premium: $data['premium'],
            stage: DomainPreRegistrationPublicStage::tryFrom($data['stage']) ?? $data['stage'],
            domainId: $data['domain_id'] ?? null,
            eligibleFrom: isset($data['eligible_from']) ? new \DateTimeImmutable($data['eligible_from']) : null,
            matchingDomain: $data['matching_domain'] ?? null,
            newPrice: $data['new_price'] ?? null,
            newPriceCurrency: isset($data['new_price_currency']) ? Currency::tryFrom($data['new_price_currency']) ?? $data['new_price_currency'] : null,
            signedMarkStatus: isset($data['signed_mark_status']) ? DomainPreRegistrationSignedMarkStatus::tryFrom($data['signed_mark_status']) ?? $data['signed_mark_status'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'contacts' => $this->contacts,
                'domain' => $this->domain,
                'hold_on' => $this->holdOn,
                'missing_confirmations' => $this->missingConfirmations,
                'missing_contacts' => $this->missingContacts,
                'needs_action' => $this->needsAction,
                'phase' => $this->phase,
                'phase_starts_on' => $this->phaseStartsOn,
                'premium' => $this->premium,
                'stage' => $this->stage,
            ],
            optional: [
                'domain_id' => $this->domainId,
                'eligible_from' => $this->eligibleFrom,
                'matching_domain' => $this->matchingDomain,
                'new_price' => $this->newPrice,
                'new_price_currency' => $this->newPriceCurrency,
                'signed_mark_status' => $this->signedMarkStatus,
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
