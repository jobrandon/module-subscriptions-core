<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use Magento\Framework\Exception\NoSuchEntityException;
use LokiLabs\SubscriptionCore\Api\Data\SubscriptionInterface;
use LokiLabs\SubscriptionCore\Api\Data\SubscriptionListInterface;

/**
 * Read repository for subscriptions. Phase 1 implementations may delegate to the legacy HttpService adapter.
 * Phase 2 introduces local Magento storage behind the same contract.
 */
interface SubscriptionRepositoryInterface
{
    /**
     * Load a single subscription by its integer ID. Customer ID scopes the lookup so a customer can never read
     * another customer's subscription through the public surface.
     *
     * @param int $subscriptionId
     * @param int $customerId
     * @return SubscriptionInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $subscriptionId, int $customerId): SubscriptionInterface;

    /**
     * List all subscriptions belonging to the supplied customer. Ordering is controlled by the
     * `SubscriptionsSortOrderEnum` strings used in the GraphQL schema.
     *
     * @param int $customerId
     * @param string|null $sortOrder
     * @return SubscriptionListInterface
     */
    public function getListByCustomerId(int $customerId, ?string $sortOrder = null): SubscriptionListInterface;

    /**
     * Returns true when the customer has at least one ACTIVE subscription. Implements
     * `customerHasActiveSubscription` GraphQL query.
     *
     * @param int $customerId
     * @return bool
     */
    public function hasActiveSubscription(int $customerId): bool;
}
