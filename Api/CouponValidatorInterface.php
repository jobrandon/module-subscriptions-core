<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use Magento\Framework\Exception\NoSuchEntityException;
use LokiLabs\SubscriptionCore\Api\Data\CouponValidationResultInterface;

/**
 * Coupon validation against an inactive renewal quote. Implements `validatePromoCode` GraphQL mutation without
 * requiring a cart ID, because the renewal quote is built on demand from the subscription.
 */
interface CouponValidatorInterface
{
    /**
     * @param int $subscriptionId
     * @param int $customerId
     * @param string $couponCode
     * @return CouponValidationResultInterface
     * @throws NoSuchEntityException
     */
    public function validate(int $subscriptionId, int $customerId, string $couponCode): CouponValidationResultInterface;
}
