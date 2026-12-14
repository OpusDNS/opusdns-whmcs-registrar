<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Enum;

/**
 * Organization attribute keys defined by the platform.
 */
enum OrganizationAttributeKey: string
{
    case HUBSPOT_ORGANIZATION_ID = 'hubspot_organization_id';
    case DOT_BE_BILLING_CONTACT_HANDLE = 'dot_be_billing_contact_handle';
    case DOT_EU_BILLING_CONTACT_HANDLE = 'dot_eu_billing_contact_handle';
    case DOT_CZ_TECH_CONTACT_HANDLE = 'dot_cz_tech_contact_handle';
    case DOT_LV_BILLING_CONTACT_HANDLE = 'dot_lv_billing_contact_handle';
    case DOT_LV_TECH_CONTACT_HANDLE = 'dot_lv_tech_contact_handle';
    case DOT_IS_CONTACT_HANDLE = 'dot_is_contact_handle';
    case DOT_IS_CARD_ID = 'dot_is_card_id';
    case DOT_GR_CONTACT_PREFIX = 'dot_gr_contact_prefix';
    case CONTACT_VERIFICATION_NOTIFICATION_EMAIL = 'contact_verification_notification_email';
    case CONTACT_VERIFICATION_NOTIFICATION_EMAIL_ENABLED = 'contact_verification_notification_email_enabled';
    case BILLING_NOTIFICATION_EMAIL = 'billing_notification_email';
    case PRICING_NOTIFICATION_EMAIL = 'pricing_notification_email';
    case ABUSE_NOTIFICATION_EMAIL = 'abuse_notification_email';
}
