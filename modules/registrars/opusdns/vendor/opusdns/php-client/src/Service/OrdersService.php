<?php

/**
 * This file is generated from the OpenAPI specification by bin/generate.
 * Do not edit it by hand; regenerate it instead.
 */

declare(strict_types=1);

namespace OpusDNS\Client\Service;

use OpusDNS\Client\Client;
use OpusDNS\Client\Endpoint;
use OpusDNS\Client\Enum\OrderItemType;
use OpusDNS\Client\Enum\OrderSortField;
use OpusDNS\Client\Enum\OrderStatus;
use OpusDNS\Client\Enum\PriorityAccessTld;
use OpusDNS\Client\Enum\SortOrder;
use OpusDNS\Client\Model\DomainPreRegistrationItemUpdate;
use OpusDNS\Client\Model\OrderCreate;
use OpusDNS\Client\Model\OrderItemDeliveryResponse;
use OpusDNS\Client\Model\OrderResponse;
use OpusDNS\Client\Model\PaginationOrderResponse;
use OpusDNS\Client\Model\PaginationPriorityAccessDomainResponse;
use OpusDNS\Client\Model\PriorityAccessDomainResponse;

/**
 * Operations tagged "orders".
 */
final class OrdersService
{
    public function __construct(
        private readonly Client $client,
    ) {
    }

    /**
     * List orders
     *
     * Your organization's orders, newest first by default (see `sort_by` and `sort_order`).
     *
     * Required permissions: domains:read
     *
     * @param int|null $page Server default: 1.
     * @param int|null $pageSize Server default: 10.
     * @param OrderStatus|string|null $status Only orders with this status
     * @param OrderItemType|string|null $type Only orders with an item of this type
     * @param string|null $domain Only orders for this domain name (Unicode or ASCII form)
     * @param string|null $search Only orders whose domain name contains this text. `%` and `_` match themselves. A
     *     Unicode name also matches its punycode form, but a partial Unicode label finds nothing: orders store the
     *     ASCII form, and a partial label is converted as if it were whole (only whole labels match across forms).
     *     Does not match order IDs. Empty text matches every order. Combined with `domain`, both must match.
     * @param \DateTimeImmutable|null $createdAfter Only orders created at or after this time
     * @param \DateTimeImmutable|null $createdBefore Only orders created at or before this time
     * @param bool|null $needsAction Only orders with an open item that needs your action (`true`), or without one
     *     (`false`): a pre-registration whose `needs_action` lists something
     * @param OrderSortField|string|null $sortBy Field to sort by Server default: created_on.
     * @param SortOrder|string|null $sortOrder Sort order direction Server default: desc.
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function listOrders(
        ?int $page = null,
        ?int $pageSize = null,
        OrderStatus|string|null $status = null,
        OrderItemType|string|null $type = null,
        ?string $domain = null,
        ?string $search = null,
        ?\DateTimeImmutable $createdAfter = null,
        ?\DateTimeImmutable $createdBefore = null,
        ?bool $needsAction = null,
        OrderSortField|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        ?string $xDatetimeFormat = null,
    ): PaginationOrderResponse {
        $response = $this->client->request(
            'GET',
            Endpoint::ORDERS,
            query: ['page' => $page, 'page_size' => $pageSize, 'status' => $status, 'type' => $type, 'domain' => $domain, 'search' => $search, 'created_after' => $createdAfter, 'created_before' => $createdBefore, 'needs_action' => $needsAction, 'sort_by' => $sortBy, 'sort_order' => $sortOrder],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): PaginationOrderResponse => PaginationOrderResponse::fromArray($data));
    }

    /**
     * Create an order
     *
     * Orders a domain listed on a marketplace (`marketplace_domain_purchase`), or pre-registers a domain
     * in an upcoming TLD launch (`domain_pre_registration`). The order is accepted (202) once it is
     * checked; it then progresses on its own, follow it with `GET /v1/orders/{order_id}`.
     *
     * Repeating a request with the same `idempotency_key` and body returns the original order with 200.
     * The same key with a different body is refused with 409.
     *
     * A marketplace order's price is reserved on the organization's account before the order is created;
     * billing's refusal (403 insufficient funds, 429 daily create limit) creates no order. A
     * pre-registration reserves nothing when created: its funds are held shortly before its launch phase
     * opens.
     *
     * An order holds one marketplace item, or up to 100 pre-registrations, each domain once. Every item is
     * checked as if ordered alone: the order holds those that pass and lists the others in `refused`, with
     * the error each gets alone. When none passes, a one-item request gets its item's error, a longer one
     * 422 `ERROR_ORDER_ITEMS_REFUSED` with the same `refused` list. Key on `code`: request validation
     * errors are 422 too.
     *
     * A pre-registration with `registration.create_zone` set to `true` needs `dns:manage` as well as
     * `domains:manage`. Without it the whole request is refused with 403 and no order is created.
     *
     * Required permissions: domains:manage
     *
     * @param OrderCreate|array<string, mixed> $body
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function createOrder(OrderCreate|array $body, ?string $xDatetimeFormat = null): OrderResponse
    {
        $response = $this->client->request(
            'POST',
            Endpoint::ORDERS,
            body: $body,
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): OrderResponse => OrderResponse::fromArray($data));
    }

    /**
     * List domains for Priority Access
     *
     * Your organization's own domains that open Priority Access to the same name in `tld` (for `.web`:
     * your `.com` domains held through OpusDNS), by name, with whether each name can be pre-registered for
     * `limited_registration` now. Checked as `POST /v1/orders` checks it, except that whether the name is
     * still free is only checked when it is ordered.
     *
     * Required permissions: domains:read
     *
     * @param PriorityAccessTld|string $tld The TLD whose Priority Access to list
     * @param int|null $page Server default: 1.
     * @param int|null $pageSize Server default: 10.
     * @param string|null $search Only matching domains whose name contains this text (Unicode or ASCII form). `%`
     *     and `_` match themselves.
     * @param bool|null $preRegistered Only names you have an open pre-registration of (`true`), or have not
     *     (`false`)
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function listPriorityAccessDomains(
        PriorityAccessTld|string $tld,
        ?int $page = null,
        ?int $pageSize = null,
        ?string $search = null,
        ?bool $preRegistered = null,
        ?string $xDatetimeFormat = null,
    ): PaginationPriorityAccessDomainResponse {
        $response = $this->client->request(
            'GET',
            Endpoint::ORDERS_PRE_REGISTRATIONS_PRIORITY_ACCESS,
            query: ['page' => $page, 'page_size' => $pageSize, 'tld' => $tld, 'search' => $search, 'pre_registered' => $preRegistered],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): PaginationPriorityAccessDomainResponse => PaginationPriorityAccessDomainResponse::fromArray($data));
    }

    /**
     * Check names for Priority Access
     *
     * Whether each name in `domain` can be pre-registered for `limited_registration` in `tld` now, as the
     * list checks it: one entry per distinct name, in request order. A name whose matching domain (for
     * `.web`: the `.com`) is not in your portfolio gets `matching_domain_not_found`.
     *
     * Required permissions: domains:read
     *
     * @param PriorityAccessTld|string $tld The TLD whose Priority Access to check
     * @param list<string> $domain The names in the TLD to check (Unicode or ASCII form), 1 to 100: repeat the
     *     parameter for each
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     * @return list<PriorityAccessDomainResponse>
     */
    public function checkPriorityAccessEligibility(
        PriorityAccessTld|string $tld,
        array $domain,
        ?string $xDatetimeFormat = null,
    ): array {
        $response = $this->client->request(
            'GET',
            Endpoint::ORDERS_PRE_REGISTRATIONS_PRIORITY_ACCESS_ELIGIBILITY,
            query: ['tld' => $tld, 'domain' => $domain],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): array => array_map(static fn (array $item): PriorityAccessDomainResponse => PriorityAccessDomainResponse::fromArray($item), $data));
    }

    /**
     * Get an order
     *
     * Required permissions: domains:read
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function getOrder(string $orderId, ?string $xDatetimeFormat = null): OrderResponse
    {
        $response = $this->client->request(
            'GET',
            Endpoint::ORDERS_BY_ORDER_ID,
            path: ['order_id' => $orderId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): OrderResponse => OrderResponse::fromArray($data));
    }

    /**
     * Cancel an order
     *
     * Cancels every open item of a `domain_pre_registration` order, all or none, while they are
     * `requested` (including `needs_action`): nothing is held for them yet, so they are canceled at once.
     * The items stay readable with status `canceled` and reason `canceled_by_customer`, and their domains
     * can be pre-registered again. Repeating the call on an order canceled this way is a success. Cancel
     * one domain with `DELETE /v1/orders/{order_id}/items/{item_id}`.
     *
     * Other order types, and an order with an open item past `requested`, cannot be canceled (409
     * `ERROR_ORDER_NOT_CANCELABLE`). 409 `ERROR_ORDER_ITEM_BUSY` means an item is being processed at that
     * moment: retry after `Retry-After`.
     *
     * Required permissions: domains:manage
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function cancelOrder(string $orderId, ?string $xDatetimeFormat = null): void
    {
        $this->client->request(
            'DELETE',
            Endpoint::ORDERS_BY_ORDER_ID,
            path: ['order_id' => $orderId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );
    }

    /**
     * Change an order item
     *
     * Changes a `domain_pre_registration` item while it is `requested` (including `needs_action`): another
     * launch `phase`, fields of its `registration`, the SMD file (`signed_mark`, `null` removes it) or the
     * `expected_price`. Fields left out keep their value. Inside `registration`, as on `PATCH
     * /v1/domains/{domain_reference}`, a field left out or `null` keeps its value and a field sent
     * replaces that field as a whole (every role of `contacts`, every name server; `[]` removes the name
     * servers). The changed item is checked again as on creation, with the same errors, and gets a new
     * `needs_action` and `hold_on`; a refused change leaves the item as it was. The item keeps the price
     * it locked; another `phase` or `registration.period`, or an `expected_price`, is priced again, and a
     * different price is refused with 409 `ERROR_ORDER_PRICE_CHANGED` carrying the new one, to confirm
     * with `expected_price`.
     *
     * Other item types and items past `requested` cannot be changed (409 `ERROR_ORDER_ITEM_NOT_EDITABLE`).
     * 409 `ERROR_ORDER_ITEM_BUSY` means the item is being processed at that moment: retry after
     * `Retry-After`.
     *
     * Setting `registration.create_zone` to `true` needs `dns:manage` as well as `domains:manage`. Without
     * it the change is refused with 403 and the item stays as it was.
     *
     * Required permissions: domains:manage
     *
     * @param DomainPreRegistrationItemUpdate|array<string, mixed> $body
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function updateOrderItem(
        string $orderId,
        string $itemId,
        DomainPreRegistrationItemUpdate|array $body,
        ?string $xDatetimeFormat = null,
    ): OrderResponse {
        $response = $this->client->request(
            'PATCH',
            Endpoint::ORDERS_BY_ORDER_ID_ITEMS_BY_ITEM_ID,
            path: ['order_id' => $orderId, 'item_id' => $itemId],
            body: $body,
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): OrderResponse => OrderResponse::fromArray($data));
    }

    /**
     * Cancel an order item
     *
     * Cancels one `domain_pre_registration` item while it is `requested` (including `needs_action`), with
     * the same rules as canceling the order; the order's other items are not touched. Repeating the call
     * on an item canceled this way is a success.
     *
     * Other item types and items past `requested` cannot be canceled (409 `ERROR_ORDER_NOT_CANCELABLE`).
     * 409 `ERROR_ORDER_ITEM_BUSY` means the item is being processed at that moment: retry after
     * `Retry-After`.
     *
     * Required permissions: domains:manage
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function cancelOrderItem(string $orderId, string $itemId, ?string $xDatetimeFormat = null): void
    {
        $this->client->request(
            'DELETE',
            Endpoint::ORDERS_BY_ORDER_ID_ITEMS_BY_ITEM_ID,
            path: ['order_id' => $orderId, 'item_id' => $itemId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );
    }

    /**
     * Get what an order item delivers
     *
     * Returns what an item delivers, in one object named after the item's `type`. For a
     * `marketplace_domain_purchase` that is the transfer auth code, for moving the domain to the registrar
     * of your choice. It can be read when the item's `delivery_available` is true; a 409 means it cannot
     * be read now. The caller needs `domains:manage` and `domain_auth_codes:read`. The response is never
     * cached (`Cache-Control: no-store`).
     *
     * Required permissions: domain_auth_codes:read, domains:manage
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function getOrderItemDelivery(
        string $orderId,
        string $itemId,
        ?string $xDatetimeFormat = null,
    ): OrderItemDeliveryResponse {
        $response = $this->client->request(
            'GET',
            Endpoint::ORDERS_BY_ORDER_ID_ITEMS_BY_ITEM_ID_DELIVERY,
            path: ['order_id' => $orderId, 'item_id' => $itemId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): OrderItemDeliveryResponse => OrderItemDeliveryResponse::fromArray($data));
    }

    /**
     * Check an order item again
     *
     * Checks one `requested` `domain_pre_registration` item (including `needs_action`) again, like
     * checking the order, and returns the order.
     *
     * Other item types, items past `requested` and items whose phase is over cannot be checked again (409
     * `ERROR_ORDER_NOT_RECHECKABLE`). 409 `ERROR_ORDER_ITEM_BUSY` means the item is being processed at
     * that moment: retry after `Retry-After`.
     *
     * Required permissions: domains:manage
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function recheckOrderItem(string $orderId, string $itemId, ?string $xDatetimeFormat = null): OrderResponse
    {
        $response = $this->client->request(
            'POST',
            Endpoint::ORDERS_BY_ORDER_ID_ITEMS_BY_ITEM_ID_RECHECK,
            path: ['order_id' => $orderId, 'item_id' => $itemId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): OrderResponse => OrderResponse::fromArray($data));
    }

    /**
     * Check an order again
     *
     * Checks every `requested` item (including `needs_action`) of a `domain_pre_registration` order again,
     * as OpusDNS does by itself every hour and when a reason clears at `eligible_from`: what each item
     * lacks for its phase, and for Priority Access the matching `.com`. Call it e.g. right after a `.com`
     * was registered or transferred to OpusDNS. Returns the order with the updated `needs_action`. An item
     * being processed at that moment is skipped (it is being checked). Check one domain with `POST
     * /v1/orders/{order_id}/items/{item_id}/recheck`.
     *
     * Unlike the hourly check, it also prices each item again. An item whose price changed since it was
     * locked (e.g. the name became premium) needs action `price_changed`, with the price to confirm in
     * `new_price` and `new_price_currency`: confirm it by sending that price as `expected_price` to `PATCH
     * /v1/orders/{order_id}/items/{item_id}`, until the funds are held, when the price is checked again
     * (`new_price` is null if the organization's billing currency changed since the order). A premium
     * price that moved only with the exchange rate is not asked. An item waiting on a refused hold, e.g.
     * for a price the hold named, is not priced again. An item that cannot be registered at that moment
     * (e.g. the registry reports the domain taken) keeps its price and an earlier recheck's
     * `price_changed` is withdrawn; one whose price cannot be found (e.g. a premium domain ordered for
     * several years) keeps both. An item past its hold time is not priced: holding its funds checks the
     * price. If the registry or pricing does not answer, the items are checked without a price: each keeps
     * its price and any `price_changed`. 503 `ERROR_ORDER_SERVICE_UNAVAILABLE` means the TLD specification
     * did not answer: retry after `Retry-After`.
     *
     * Other order types, and an order with no requested item whose phase is still ahead, cannot be checked
     * again (409 `ERROR_ORDER_NOT_RECHECKABLE`). 409 `ERROR_ORDER_ITEM_BUSY` means every requested item is
     * being processed at that moment: retry after `Retry-After`.
     *
     * Required permissions: domains:manage
     *
     * @param string|null $xDatetimeFormat Deprecated: has no effect and will be removed from this specification on
     *     2026-11-12; the API keeps ignoring it if sent. Response datetimes are always normalized to UTC and
     *     serialized as RFC 3339 with a `Z` suffix.
     */
    public function recheckOrder(string $orderId, ?string $xDatetimeFormat = null): OrderResponse
    {
        $response = $this->client->request(
            'POST',
            Endpoint::ORDERS_BY_ORDER_ID_RECHECK,
            path: ['order_id' => $orderId],
            headers: ['X-Datetime-Format' => $xDatetimeFormat],
        );

        return $this->client->hydrate($response, static fn (array $data): OrderResponse => OrderResponse::fromArray($data));
    }
}
