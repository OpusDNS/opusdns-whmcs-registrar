<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\AuditRuleId;
use OpusDNS\Client\Serializer;

final class AuditFinding implements ApiModel
{
    /**
     * @param AuditRuleId|string $rule `AuditRule.id` of the rule that found it.
     * @param string|null $downgradedFrom The rule's own severity, when lowered to info because the zone does not
     *     serve it.
     * @param string $entity zone | domain
     * @param bool $managed OpusDNS-managed, so the concierge can change it.
     * @param string $severity critical | warning | info
     */
    public function __construct(
        public readonly AuditRuleId|string $rule,
        public readonly ?string $downgradedFrom = null,
        public readonly string $entity = '',
        public readonly ?string $evidence = null,
        public readonly bool $managed = false,
        public readonly string $name = '',
        public readonly ?string $registrar = null,
        public readonly string $severity = '',
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            rule: AuditRuleId::tryFrom($data['rule']) ?? $data['rule'],
            downgradedFrom: $data['downgraded_from'] ?? null,
            entity: $data['entity'] ?? '',
            evidence: $data['evidence'] ?? null,
            managed: $data['managed'] ?? false,
            name: $data['name'] ?? '',
            registrar: $data['registrar'] ?? null,
            severity: $data['severity'] ?? '',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'rule' => $this->rule,
                'entity' => $this->entity,
                'managed' => $this->managed,
                'name' => $this->name,
                'severity' => $this->severity,
            ],
            optional: [
                'downgraded_from' => $this->downgradedFrom,
                'evidence' => $this->evidence,
                'registrar' => $this->registrar,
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
