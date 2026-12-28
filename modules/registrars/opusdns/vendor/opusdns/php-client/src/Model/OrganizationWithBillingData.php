<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Model;

use OpusDNS\Client\ApiModel;
use OpusDNS\Client\Enum\BillingMode;
use OpusDNS\Client\Enum\Currency;
use OpusDNS\Client\Enum\OrganizationStatus;
use OpusDNS\Client\Serializer;

final class OrganizationWithBillingData implements ApiModel
{
    /**
     * @param string $name Name of the organization.
     * @param string|null $address1 First line of the organization's address.
     * @param string|null $address2 Second line of the organization's address.
     * @param list<OrganizationAttribute>|null $attributes
     * @param BillingMode|string $billingMode Whether the organization is billed on its own account (INDEPENDENT) or
     *     rolled up to its parent (CONSOLIDATED).
     * @param string|null $businessNumber Government issued business identifier for the organization issued.
     * @param string|null $city City of the organization's address.
     * @param string|null $countryCode ISO 3166-1 alpha-2 country code, plus XK (Kosovo).
     * @param \DateTimeImmutable|null $createdOn The date/time the entry was created on
     * @param Currency|string|null $currency The currency used by the organization.
     * @param list<CustomFieldResponse>|null $customFields The custom fields that apply to the organization's
     *     domains, its own and its ancestors', in the same shape and order as the custom fields list (priority, key,
     *     id)
     * @param string|null $defaultLocale Default locale for the organization.
     * @param \DateTimeImmutable|null $deletedOn The date/time the entry was deleted on
     * @param string|null $keycloakOrganizationId Keycloak organization id
     * @param string|null $organizationId Unique identifier for the organization. TypeID prefix: organization.
     * @param string|null $parentOrganizationId ID of the parent organization.
     * @param string|null $postalCode Postal code of the organization's address.
     * @param string|null $state State or province of the organization's address.
     * @param OrganizationStatus|string $status Status of the organization.
     * @param string|null $taxId Tax ID of the organization.
     * @param string|null $taxIdType Type of tax ID for the organization.
     * @param list<User>|null $users
     */
    public function __construct(
        public readonly string $name,
        public readonly ?string $accountBalance = null,
        public readonly ?string $address1 = null,
        public readonly ?string $address2 = null,
        public readonly ?array $attributes = null,
        public readonly ?BillingMetadata $billingMetadata = null,
        public readonly BillingMode|string $billingMode = BillingMode::CONSOLIDATED,
        public readonly ?string $businessNumber = null,
        public readonly ?string $city = null,
        public readonly ?string $countryCode = null,
        public readonly ?\DateTimeImmutable $createdOn = null,
        public readonly Currency|string|null $currency = null,
        public readonly ?array $customFields = null,
        public readonly ?string $defaultLocale = null,
        public readonly ?\DateTimeImmutable $deletedOn = null,
        public readonly ?string $keycloakOrganizationId = null,
        public readonly ?string $organizationId = null,
        public readonly ?string $parentOrganizationId = null,
        public readonly ?string $postalCode = null,
        public readonly ?string $state = null,
        public readonly OrganizationStatus|string $status = OrganizationStatus::ACTIVE,
        public readonly ?string $taxId = null,
        public readonly ?string $taxIdType = null,
        public readonly ?array $users = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new self(
            name: $data['name'],
            accountBalance: $data['account_balance'] ?? null,
            address1: $data['address_1'] ?? null,
            address2: $data['address_2'] ?? null,
            attributes: isset($data['attributes']) ? array_map(static fn (array $item): OrganizationAttribute => OrganizationAttribute::fromArray($item), $data['attributes']) : null,
            billingMetadata: isset($data['billing_metadata']) ? BillingMetadata::fromArray($data['billing_metadata']) : null,
            billingMode: isset($data['billing_mode']) ? BillingMode::tryFrom($data['billing_mode']) ?? $data['billing_mode'] : BillingMode::CONSOLIDATED,
            businessNumber: $data['business_number'] ?? null,
            city: $data['city'] ?? null,
            countryCode: $data['country_code'] ?? null,
            createdOn: isset($data['created_on']) ? new \DateTimeImmutable($data['created_on']) : null,
            currency: isset($data['currency']) ? Currency::tryFrom($data['currency']) ?? $data['currency'] : null,
            customFields: isset($data['custom_fields']) ? array_map(static fn (array $item): CustomFieldResponse => CustomFieldResponse::fromArray($item), $data['custom_fields']) : null,
            defaultLocale: $data['default_locale'] ?? null,
            deletedOn: isset($data['deleted_on']) ? new \DateTimeImmutable($data['deleted_on']) : null,
            keycloakOrganizationId: $data['keycloak_organization_id'] ?? null,
            organizationId: $data['organization_id'] ?? null,
            parentOrganizationId: $data['parent_organization_id'] ?? null,
            postalCode: $data['postal_code'] ?? null,
            state: $data['state'] ?? null,
            status: isset($data['status']) ? OrganizationStatus::tryFrom($data['status']) ?? $data['status'] : OrganizationStatus::ACTIVE,
            taxId: $data['tax_id'] ?? null,
            taxIdType: $data['tax_id_type'] ?? null,
            users: isset($data['users']) ? array_map(static fn (array $item): User => User::fromArray($item), $data['users']) : null,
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
            ],
            optional: [
                'account_balance' => $this->accountBalance,
                'address_1' => $this->address1,
                'address_2' => $this->address2,
                'attributes' => $this->attributes,
                'billing_metadata' => $this->billingMetadata,
                'billing_mode' => $this->billingMode,
                'business_number' => $this->businessNumber,
                'city' => $this->city,
                'country_code' => $this->countryCode,
                'created_on' => $this->createdOn,
                'currency' => $this->currency,
                'custom_fields' => $this->customFields,
                'default_locale' => $this->defaultLocale,
                'deleted_on' => $this->deletedOn,
                'keycloak_organization_id' => $this->keycloakOrganizationId,
                'organization_id' => $this->organizationId,
                'parent_organization_id' => $this->parentOrganizationId,
                'postal_code' => $this->postalCode,
                'state' => $this->state,
                'status' => $this->status,
                'tax_id' => $this->taxId,
                'tax_id_type' => $this->taxIdType,
                'users' => $this->users,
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
