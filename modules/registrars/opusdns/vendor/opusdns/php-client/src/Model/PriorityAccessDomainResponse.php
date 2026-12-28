<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\DomainPreRegistrationNeedsAction;
use OpusDNS\Client\Serializer;

/**
 * A name in the TLD, the domain that opens Priority Access to it, and whether it does now.
 */
final class PriorityAccessDomainResponse implements ApiModel
{
    /**
     * @param string $domain The name to pre-register, e.g. `acme.web`
     * @param bool $eligible Whether the matching domain qualifies its registrant now
     * @param string $matchingDomain The domain that opens Priority Access to it: yours, unless `reason` is
     *     `matching_domain_not_found`
     * @param \DateTimeImmutable|null $eligibleFrom When it can, for `matching_domain_recently_transferred` and
     *     `matching_domain_in_add_period`
     * @param string|null $matchingDomainId The id of the matching domain; null only for `matching_domain_not_found`,
     *     which only the eligibility lookup returns
     * @param string|null $preRegistrationOrderId Your open pre-registration of `domain`, if there is one
     * @param DomainPreRegistrationNeedsAction|string|null $reason Why it does not qualify now: one of the
     *     `matching_domain_*` codes, which a pre-registration of `domain` shows in its `needs_action`. Only
     *     `matching_domain_too_new` refuses the order.
     */
    public function __construct(
        public readonly string $domain,
        public readonly bool $eligible,
        public readonly string $matchingDomain,
        public readonly ?\DateTimeImmutable $eligibleFrom = null,
        public readonly ?string $matchingDomainId = null,
        public readonly ?string $preRegistrationOrderId = null,
        public readonly DomainPreRegistrationNeedsAction|string|null $reason = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            domain: $data['domain'],
            eligible: $data['eligible'],
            matchingDomain: $data['matching_domain'],
            eligibleFrom: isset($data['eligible_from']) ? new \DateTimeImmutable($data['eligible_from']) : null,
            matchingDomainId: $data['matching_domain_id'] ?? null,
            preRegistrationOrderId: $data['pre_registration_order_id'] ?? null,
            reason: isset($data['reason']) ? DomainPreRegistrationNeedsAction::tryFrom($data['reason']) ?? $data['reason'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'domain' => $this->domain,
                'eligible' => $this->eligible,
                'matching_domain' => $this->matchingDomain,
                'eligible_from' => $this->eligibleFrom,
                'matching_domain_id' => $this->matchingDomainId,
                'pre_registration_order_id' => $this->preRegistrationOrderId,
                'reason' => $this->reason,
            ],
            optional: [],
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
