<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Serializer;

/**
 * Public per-model AI inference usage. Deliberately excludes billing-gateway's internal COGS fields
 * (cost_amount, per-million rates, has_rate).
 */
final class AiInferenceUsageGroup implements ApiModel
{
    public function __construct(
        public readonly int $cacheReadTokens,
        public readonly int $cacheWriteTokens,
        public readonly int $inputTokens,
        public readonly string $model,
        public readonly int $outputTokens,
        public readonly int $requestCount,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            cacheReadTokens: $data['cache_read_tokens'],
            cacheWriteTokens: $data['cache_write_tokens'],
            inputTokens: $data['input_tokens'],
            model: $data['model'],
            outputTokens: $data['output_tokens'],
            requestCount: $data['request_count'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'cache_read_tokens' => $this->cacheReadTokens,
                'cache_write_tokens' => $this->cacheWriteTokens,
                'input_tokens' => $this->inputTokens,
                'model' => $this->model,
                'output_tokens' => $this->outputTokens,
                'request_count' => $this->requestCount,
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
