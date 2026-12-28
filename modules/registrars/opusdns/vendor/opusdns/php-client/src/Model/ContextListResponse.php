<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;
use OpusDNS\Client\Union;

final class ContextListResponse implements ApiModel
{
    /**
     * @param list<ZonesContext|ContactsContext|DomainsContext|DomainForwardsContext|EmailForwardsContext|DomainRecommendationsContext|AggregationsContext|BrandingDesignContext|CallOperationResultContext|AuditFindingsContext|SupportTicketContext> $results
     */
    public function __construct(
        public readonly PaginationMetadata $pagination,
        public readonly array $results,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            pagination: PaginationMetadata::fromArray($data['pagination']),
            results: array_map(static fn (array $item) => Union::discriminate($item, 'kind', [
                'aggregations' => AggregationsContext::class,
                'audit_findings' => AuditFindingsContext::class,
                'branding_design' => BrandingDesignContext::class,
                'call_operation_result' => CallOperationResultContext::class,
                'contacts' => ContactsContext::class,
                'domain_forwards' => DomainForwardsContext::class,
                'domain_recommendations' => DomainRecommendationsContext::class,
                'domains' => DomainsContext::class,
                'email_forwards' => EmailForwardsContext::class,
                'support_ticket' => SupportTicketContext::class,
                'zones' => ZonesContext::class,
            ]), $data['results']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'pagination' => $this->pagination,
                'results' => $this->results,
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
