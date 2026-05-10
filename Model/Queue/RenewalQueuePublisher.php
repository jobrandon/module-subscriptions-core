<?php

declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Model\Queue;

use LokiLabs\SubscriptionCore\Api\RenewalQueuePublisherInterface;
use Magento\Framework\MessageQueue\PublisherInterface;

/**
 * Publishes subscription renewal IDs to the safe Phase 3 queue.
 */
class RenewalQueuePublisher implements RenewalQueuePublisherInterface
{
    public const TOPIC_NAME = 'podpac.subscription.renewal';

    /**
     * @param PublisherInterface $publisher
     */
    public function __construct(private readonly PublisherInterface $publisher)
    {
    }

    /**
     * @inheritDoc
     */
    public function publish(int $subscriptionId, string $scheduledAt): void
    {
        $this->publisher->publish(self::TOPIC_NAME, $subscriptionId);
    }
}
