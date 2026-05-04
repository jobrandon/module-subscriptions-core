<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use LokiLabs\SubscriptionCore\Api\Data\SubscriptionInterface;

/**
 * Edit operations against an existing subscription. Status transitions live on
 * SubscriptionStatusManagementInterface and are kept separate so a single edit cannot accidentally change status
 * as a side effect.
 */
interface SubscriptionManagementInterface
{
    /**
     * Apply edits captured on the supplied DTO to the subscription identified by `getSubscriptionId()`. The
     * authoritative customer ID is supplied separately so a forged DTO cannot escalate to another customer's row.
     *
     * Phase 0 rule: store credit is validated against the customer's current balance during edit but never
     * deducted. Deduction happens at renewal order placement only.
     *
     * @param SubscriptionInterface $subscription
     * @param int $customerId
     * @return SubscriptionInterface
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function edit(SubscriptionInterface $subscription, int $customerId): SubscriptionInterface;

    /**
     * Append one-off treats (`is_treat=1, is_recurring=0`) to the subscription. Treats are removed after the next
     * successful renewal — see SubscriptionItemPolicyInterface::shouldRemoveAfterRenewal.
     *
     * @param int $subscriptionId
     * @param int $customerId
     * @param array<int, array{sku: string, quantity: float}> $treatItems
     * @return SubscriptionInterface
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function addTreats(int $subscriptionId, int $customerId, array $treatItems): SubscriptionInterface;
}
