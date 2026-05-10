<?php

declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Model\Queue;

use Magento\Framework\Lock\LockManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Phase 3 renewal queue consumer. It holds the runtime lock and exits before order placement.
 */
class RenewalConsumer
{
    private const LOCK_PREFIX = 'podpac_subscription_renewal_';

    /**
     * @param LockManagerInterface $lockManager
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly LockManagerInterface $lockManager,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Consume a queued subscription ID without placing a renewal order in Phase 3.
     *
     * @param int $subscriptionId
     * @return void
     */
    public function process(int $subscriptionId): void
    {
        $lockName = self::LOCK_PREFIX . $subscriptionId;
        if (!$this->lockManager->lock($lockName, 0)) {
            $this->logger->info(
                'Subscription renewal skipped because lock is held.',
                ['subscription_id' => $subscriptionId]
            );
            return;
        }

        try {
            $this->logger->info(
                'Subscription renewal queue message acknowledged without order placement.',
                ['subscription_id' => $subscriptionId]
            );
        } finally {
            $this->lockManager->unlock($lockName);
        }
    }
}
