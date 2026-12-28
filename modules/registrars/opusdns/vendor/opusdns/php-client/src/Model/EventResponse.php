<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\EventObjectType;
use OpusDNS\Client\Enum\EventSubtype;
use OpusDNS\Client\Enum\EventType;
use OpusDNS\Client\Serializer;

final class EventResponse implements ApiModel
{
    /**
     * @param \DateTimeImmutable $createdOn When the event was created
     * @param \DateTimeImmutable|null $acknowledgedOn When the event was acknowledged
     * @param string|null $eventId TypeID prefix: event.
     * @param string|null $objectId The id of the object that the event is about
     * @param EventObjectType|string $objectType The type of object that the event is about
     * @param EventSubtype|string|null $subtype The specific type/result of operation (considering the type
     *     property), more detailed (e.g., 'NOTIFICATION' with the 'DOMAIN_MODIFICATION' class)
     * @param EventType|string|null $type The type of the event - indicates the kind of operation occurring (e.g.,
     *     'ACCOUNT_CREATE', 'DOMAIN_MODIFICATION')
     */
    public function __construct(
        public readonly \DateTimeImmutable $createdOn,
        public readonly EventData $eventData,
        public readonly ?\DateTimeImmutable $acknowledgedOn = null,
        public readonly ?string $eventId = null,
        public readonly ?string $objectId = null,
        public readonly EventObjectType|string $objectType = EventObjectType::RAW,
        public readonly EventSubtype|string|null $subtype = null,
        public readonly EventType|string|null $type = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            createdOn: new \DateTimeImmutable($data['created_on']),
            eventData: EventData::fromArray($data['event_data']),
            acknowledgedOn: isset($data['acknowledged_on']) ? new \DateTimeImmutable($data['acknowledged_on']) : null,
            eventId: $data['event_id'] ?? null,
            objectId: $data['object_id'] ?? null,
            objectType: isset($data['object_type']) ? EventObjectType::tryFrom($data['object_type']) ?? $data['object_type'] : EventObjectType::RAW,
            subtype: isset($data['subtype']) ? EventSubtype::tryFrom($data['subtype']) ?? $data['subtype'] : null,
            type: isset($data['type']) ? EventType::tryFrom($data['type']) ?? $data['type'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Serializer::object(
            required: [
                'created_on' => $this->createdOn,
                'event_data' => $this->eventData,
            ],
            optional: [
                'acknowledged_on' => $this->acknowledgedOn,
                'event_id' => $this->eventId,
                'object_id' => $this->objectId,
                'object_type' => $this->objectType,
                'subtype' => $this->subtype,
                'type' => $this->type,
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
