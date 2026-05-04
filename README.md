# lokilabs/module-subscriptions-core

Reusable subscription engine for Magento 2.

This module ships the **service contracts** and **DTOs** that any Magento storefront can use to implement
recurring subscription commerce. The renewal pipeline (quote builder, order creator, payment processor, finaliser,
schedule manager, queue publisher, lock-aware consumer) lands in subsequent releases. UrbanBrew-specific behaviour
(bundle-product subscriptions, priority processing, authority-to-leave, regional shipping, Braintree vault payment,
Klaviyo/Celigo/NetSuite glue) lives in a separate glue module and depends on this one.

## Status

- Initial release `0.1.0` ships only contracts and DTOs (Phase 1 chunk 1 of the UB subscription migration).
- All concrete classes will land in subsequent phases.
- See `docs/subscription-module-migration-plan-v2.md` and `docs/subscription-migration-progress.md` in the consumer
  application (`brew/ub-m2`) for the full migration plan and live progress tracker.

## Module declaration

- Composer name: `lokilabs/module-subscriptions-core`
- PHP namespace: `LokiLabs\SubscriptionCore` (preserved during initial migration; expected to migrate to a
  vendor-neutral namespace in a future major release)
- Magento module name: `LokiLabs_SubscriptionCore`

## What ships in 0.1.0

### Data DTOs (`Api/Data/`)

- `SubscriptionInterface` — cross-platform subscription DTO. Carries only fields that any subscription store needs
  (status, frequency, customer/store IDs, dates, totals, items, addresses, history, payment_key, store credit,
  shipping). UB-only fields (`bundle_*`, `is_priority_processing`, `is_authority_to_leave`, `is_regional`) live on
  the glue module's extension of this interface.
- `SubscriptionItemInterface` — carries both `is_treat` and `is_recurring` flags. All four combinations exist in
  production data; see `SubscriptionItemPolicyInterface` for the central truth-table predicates.
- `SubscriptionAddressInterface` — Magento-shape address.
- `SubscriptionHistoryInterface` — structured `event_type` plus legacy free-form `comment` for backwards
  compatibility with PWA-rendered history.
- `SubscriptionListInterface` — search-results-style wrapper for list queries.
- `CouponValidationResultInterface` — maps to the PWA's `ValidatePromoCodeResult` GraphQL type.
- `RenewalAttemptInterface` — durable idempotency record. `idempotency_key = sha1(subscription_id ":" scheduled_at_iso)`,
  excludes `retry_count` so retries collide with the originating attempt.
- `RenewalResultInterface` — outcome enum: `SUCCESS`, `PAYMENT_FAILED`, `OUT_OF_STOCK`, `INVALID_STATE`,
  `SKIPPED_DUPLICATE`, `SHADOW_CAPTURED`. Business failures return as results; throw only for infrastructure errors.

### Service contracts (`Api/`)

- `SubscriptionRepositoryInterface` — read repository (Phase 1 used).
- `SubscriptionManagementInterface` — edit and treat-add operations (Phase 1 used).
- `SubscriptionStatusManagementInterface` — pause/resume/cancel transitions (Phase 1 used).
- `CouponValidatorInterface` — validates a coupon against an inactive renewal quote (Phase 1 used).
- `RenewalProcessorInterface` — Phase 4 entry point pinned now: `process(int $subscriptionId, string $idempotencyKey): RenewalResultInterface`.
- `SubscriptionItemPolicyInterface` — centralises `shouldIncludeInRenewal()` / `shouldRemoveAfterRenewal()` so callers
  never duplicate the four-state truth table.
- `SubscriptionLoggerInterface` — PII-aware logger. Allowed context keys: subscription_id, customer_id, store_id,
  order_id, attempt_id, idempotency_key, status enums, integer counters. Blocked: addresses, emails, names, payment
  tokens, payment last4. `VI XXXX-####` patterns are normalised to brand-only.

## Installation

This module is consumed today by direct copy into the Magento storefront's `app/code/LokiLabs/SubscriptionCore/`
directory. Composer-path-repository installation will be added when the renewal pipeline ships.

After dropping the module into the storefront:

```sh
composer dump-autoload
bin/magento setup:upgrade
bin/magento setup:di:compile
```

## Default branch

`develop`.

## Contributing

This is a Phase-1 scaffold. Concrete implementations land progressively as the UB subscription migration moves
through Phases 2–6. See the migration progress tracker in the consumer repository for what's next.
