<?php

declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

/**
 * Publishes due subscription renewals to the renewal queue.
 */
interface RenewalQueuePublisherInterface
{
    /**
     * Queue a subscription renewal message. Phase 3 only enqueues work; consumers must not place orders yet.
     *
     * @param int $subscriptionId
     * @param string $scheduledAt
     * @return void
     */
    public function publish(int $subscriptionId, string $scheduledAt): void;
}
