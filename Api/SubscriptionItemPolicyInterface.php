<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use LokiLabs\SubscriptionCore\Api\Data\SubscriptionItemInterface;

/**
 * Centralises the four-state truth table for subscription items so callers do not duplicate the predicates.
 *
 * Phase 0 evidence verified all four (is_treat, is_recurring) combinations exist in production. Source predicates
 * live in `ub-subscription-engine/src/lib/subscriptions.ts:291` and `construct-order.ts:284`:
 *
 * - shouldIncludeInRenewal: `is_recurring = 1 OR is_treat = 0`
 * - shouldRemoveAfterRenewal: `is_treat = 1 AND is_recurring = 0`
 *
 * This is the only place the rules should be encoded. If business semantics change later, change them here.
 */
interface SubscriptionItemPolicyInterface
{
    /**
     * Whether the item should be included when building the next renewal quote.
     *
     * @param SubscriptionItemInterface $item
     * @return bool
     */
    public function shouldIncludeInRenewal(SubscriptionItemInterface $item): bool;

    /**
     * Whether the item should be deleted after a successful renewal (one-off treats).
     *
     * @param SubscriptionItemInterface $item
     * @return bool
     */
    public function shouldRemoveAfterRenewal(SubscriptionItemInterface $item): bool;
}
