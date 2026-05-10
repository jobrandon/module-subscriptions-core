<?php

declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Cron;

use DateTimeImmutable;
use DateTimeZone;
use LokiLabs\SubscriptionCore\Api\Data\SubscriptionInterface;
use LokiLabs\SubscriptionCore\Api\RenewalQueuePublisherInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Lock\LockManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Enqueues due subscription renewals without executing renewal orders.
 */
class EnqueueDueRenewals
{
    private const LOCK_NAME = 'podpac_subscription_enqueue_due_renewals';

    /**
     * @param ResourceConnection $resource
     * @param RenewalQueuePublisherInterface $queuePublisher
     * @param LockManagerInterface $lockManager
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly RenewalQueuePublisherInterface $queuePublisher,
        private readonly LockManagerInterface $lockManager,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Queue due active subscriptions. Order placement is explicitly deferred to Phase 4.
     *
     * @return void
     */
    public function execute(): void
    {
        if (!$this->lockManager->lock(self::LOCK_NAME, 0)) {
            $this->logger->info('Subscription due-renewal enqueue skipped because lock is held.');
            return;
        }

        try {
            $now = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
            $connection = $this->resource->getConnection();
            $subscriptionTable = $this->resource->getTableName('podpac_subscription');
            $select = $connection->select()
                ->from($subscriptionTable, ['subscription_id', 'next_run'])
                ->where('status = ?', SubscriptionInterface::STATUS_ACTIVE)
                ->where('next_run IS NOT NULL')
                ->where('next_run <= ?', $now)
                ->order('next_run ASC')
                ->limit(100);

            $count = 0;
            foreach ($connection->fetchAll($select) as $row) {
                $this->queuePublisher->publish((int)$row['subscription_id'], (string)$row['next_run']);
                $count++;
            }

            $this->logger->info('Subscription due-renewal enqueue finished.', ['queued_count' => $count]);
        } finally {
            $this->lockManager->unlock(self::LOCK_NAME);
        }
    }
}
