<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\ContactAddressScoringAdvice;
use OpusDNS\Client\Enum\ContactAddressScoringScore;
use OpusDNS\Client\Enum\ContactAddressScoringStatus;
use OpusDNS\Client\Serializer;

final class ContactAddressScoring implements ApiModel
{
    /**
     * @param ContactAddressScoringStatus|string $status The state of the scoring of the contact's address
     * @param ContactAddressScoringAdvice|string|null $advice What the score suggests doing with the address.
     *     VERIFIED means the contact's address claim is verified, whatever the score.
     * @param \DateTimeImmutable|null $completedAt When the address was last scored
     * @param ContactAddressScoringScore|string|null $score How far reference data confirms the address; not a
     *     probability
     */
    public function __construct(
        public readonly ContactAddressScoringStatus|string $status,
        public readonly ContactAddressScoringAdvice|string|null $advice = null,
        public readonly ?\DateTimeImmutable $completedAt = null,
        public readonly ContactAddressScoringScore|string|null $score = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            status: ContactAddressScoringStatus::tryFrom($data['status']) ?? $data['status'],
            advice: isset($data['advice']) ? ContactAddressScoringAdvice::tryFrom($data['advice']) ?? $data['advice'] : null,
            completedAt: isset($data['completed_at']) ? new \DateTimeImmutable($data['completed_at']) : null,
            score: isset($data['score']) ? ContactAddressScoringScore::tryFrom($data['score']) ?? $data['score'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'status' => $this->status,
            ],
            optional: [
                'advice' => $this->advice,
                'completed_at' => $this->completedAt,
                'score' => $this->score,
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
