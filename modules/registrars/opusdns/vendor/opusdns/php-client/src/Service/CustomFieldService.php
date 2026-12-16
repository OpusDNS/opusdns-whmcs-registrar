<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Service;

use OpusDNS\Client\Client;
use OpusDNS\Client\Endpoint;
use OpusDNS\Client\Model\BulkObjectCustomFieldChanges;
use OpusDNS\Client\Model\BulkObjectCustomFieldChangesResponse;
use OpusDNS\Client\Model\CustomFieldCreate;
use OpusDNS\Client\Model\CustomFieldResponse;
use OpusDNS\Client\Model\CustomFieldUpdate;

/**
 * Operations tagged "custom_field".
 */
final class CustomFieldService
{
    public function __construct(
        private readonly Client $client,
    ) {
    }

    /**
     * List custom fields
     *
     * Lists the custom fields of the organization and the ones it inherits from the organizations above
     * it, by priority
     *
     * Required permissions: custom_fields:read
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     * @return list<CustomFieldResponse>
     */
    public function listCustomFields(?string $xDatetimeFormat = null): array
    {
        $response = $this->client->request(
            'GET',
            Endpoint::CUSTOM_FIELDS,
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): array => array_map(static fn (array $item): CustomFieldResponse => CustomFieldResponse::fromArray($item), $data));
    }

    /**
     * Create a custom field
     *
     * Creates a custom field for the organization. Its key must not be in use by the organization, an
     * organization above it or a sub-organization
     *
     * Required permissions: custom_fields:manage
     *
     * @param CustomFieldCreate|array<string, mixed> $body
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function createCustomField(
        CustomFieldCreate|array $body,
        ?string $xDatetimeFormat = null,
    ): CustomFieldResponse {
        $response = $this->client->request(
            'POST',
            Endpoint::CUSTOM_FIELDS,
            body: $body,
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): CustomFieldResponse => CustomFieldResponse::fromArray($data));
    }

    /**
     * Set custom-field values on objects
     *
     * Sets and removes custom-field values on up to 250 domains at once, including those a domain update
     * refuses, such as pending, update-prohibited or read-only domains. Each field must apply to every
     * domain's owner. Either every domain is changed or none is; a name that matches none of the
     * organization's domains is returned in `unresolved`, and one it holds on two registry accounts must
     * be sent by id. A null value removes the field's value
     *
     * Required permissions: custom_fields:manage
     *
     * @param BulkObjectCustomFieldChanges|array<string, mixed> $body
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function updateObjectCustomFields(
        BulkObjectCustomFieldChanges|array $body,
        ?string $xDatetimeFormat = null,
    ): BulkObjectCustomFieldChangesResponse {
        $response = $this->client->request(
            'POST',
            Endpoint::CUSTOM_FIELDS_OBJECTS,
            body: $body,
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): BulkObjectCustomFieldChangesResponse => BulkObjectCustomFieldChangesResponse::fromArray($data));
    }

    /**
     * Get a custom field
     *
     * Retrieves a custom field of the organization or one it inherits
     *
     * Required permissions: custom_fields:read
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function getCustomField(string $customFieldId, ?string $xDatetimeFormat = null): CustomFieldResponse
    {
        $response = $this->client->request(
            'GET',
            Endpoint::CUSTOM_FIELDS_BY_CUSTOM_FIELD_ID,
            path: ['custom_field_id' => $customFieldId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): CustomFieldResponse => CustomFieldResponse::fromArray($data));
    }

    /**
     * Update a custom field
     *
     * Updates a custom field the organization defines; an inherited field cannot be changed (403). The key
     * and type are fixed. Narrowing the config, such as removing select options, leaves stored values as
     * they are
     *
     * Required permissions: custom_fields:manage
     *
     * @param CustomFieldUpdate|array<string, mixed> $body
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function updateCustomField(
        string $customFieldId,
        CustomFieldUpdate|array $body,
        ?string $xDatetimeFormat = null,
    ): CustomFieldResponse {
        $response = $this->client->request(
            'PATCH',
            Endpoint::CUSTOM_FIELDS_BY_CUSTOM_FIELD_ID,
            path: ['custom_field_id' => $customFieldId],
            body: $body,
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): CustomFieldResponse => CustomFieldResponse::fromArray($data));
    }

    /**
     * Delete a custom field
     *
     * Deletes a custom field the organization defines, with every value stored for it; an inherited field
     * cannot be deleted (403)
     *
     * Required permissions: custom_fields:delete
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function deleteCustomField(string $customFieldId, ?string $xDatetimeFormat = null): void
    {
        $this->client->request(
            'DELETE',
            Endpoint::CUSTOM_FIELDS_BY_CUSTOM_FIELD_ID,
            path: ['custom_field_id' => $customFieldId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );
    }
}
