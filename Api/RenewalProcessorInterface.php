<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use LokiLabs\SubscriptionCore\Api\Data\RenewalResultInterface;

/**
 * Entry point for executing a renewal. Used by the queue consumer and by the `subscriptionBillNow` GraphQL
 * mutation.
 *
 * The signature is intentionally narrow: caller supplies the subscription ID and the idempotency key for the
 * attempt. The processor:
 *
 * - Loads the subscription, validates state, runs OutOfStockPolicy.
 * - Builds a renewal quote via SubscriptionQuoteBuilderInterface (with store emulation).
 * - Applies coupon and store credit via the SubscriptionPromotion module.
 * - Calls SubscriptionOrderCreatorInterface to place the order.
 * - Calls SubscriptionRenewalFinalizerInterface to finalise in a single DB transaction.
 *
 * Business failures (declined card, OOS, invalid state) are returned as RenewalResultInterface with
 * `isSuccess() === false`. Throw only for infrastructure failures that should retry as system errors.
 *
 * Idempotency rule: `idempotency_key = sha1(subscription_id ":" scheduled_at_iso)` — does not include retry_count.
 *
 * Crash-recovery rule: if a `renewal_attempt` row already exists for the supplied key with `order_id != 0`, the
 * processor skips placeOrder and resumes finalisation only.
 */
interface RenewalProcessorInterface
{
    /**
     * @param int $subscriptionId
     * @param string $idempotencyKey
     * @return RenewalResultInterface
     */
    public function process(int $subscriptionId, string $idempotencyKey): RenewalResultInterface;
}
