<?php

declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use LokiLabs\SubscriptionCore\Api\Data\RenewalAttemptInterface;
use LokiLabs\SubscriptionCore\Api\Data\SubscriptionInterface;

/**
 * Finalises a successful renewal after an order exists.
 */
interface SubscriptionRenewalFinalizerInterface
{
    /**
     * Phase 3 pins the finalizer contract only. Implementation belongs to Phase 4 order placement.
     *
     * @param SubscriptionInterface $subscription
     * @param RenewalAttemptInterface $attempt
     * @return void
     */
    public function finalize(SubscriptionInterface $subscription, RenewalAttemptInterface $attempt): void;
}
