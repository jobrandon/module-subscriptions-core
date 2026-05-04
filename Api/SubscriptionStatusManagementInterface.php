<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use LokiLabs\SubscriptionCore\Api\Data\SubscriptionInterface;

/**
 * Status transitions for subscriptions. Implements `subscriptionUpdateStatus` GraphQL mutation. The PWA passes the
 * `RESUME`, `PAUSE`, `CANCEL` action strings; UNKNOWN inputs must be rejected.
 *
 * Allowed transitions are enforced here, not by callers. Examples:
 * - ACTIVE + PAUSE -> PAUSED
 * - PAUSED + RESUME -> ACTIVE
 * - ACTIVE | PAUSED + CANCEL -> CANCELLED
 * - CANCELLED + any -> rejected
 */
interface SubscriptionStatusManagementInterface
{
    public const ACTION_RESUME = 'RESUME';
    public const ACTION_PAUSE = 'PAUSE';
    public const ACTION_CANCEL = 'CANCEL';

    /**
     * Apply a transition action and return the updated subscription.
     *
     * @param int $subscriptionId
     * @param int $customerId
     * @param string $action One of ACTION_* constants.
     * @return SubscriptionInterface
     * @throws NoSuchEntityException
     * @throws LocalizedException When the transition is not allowed for the current status.
     */
    public function transition(int $subscriptionId, int $customerId, string $action): SubscriptionInterface;
}
