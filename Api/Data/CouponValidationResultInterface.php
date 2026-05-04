<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

/**
 * Result of a coupon validation against an inactive renewal quote. Maps directly to the PWA's
 * `ValidatePromoCodeResult` GraphQL type.
 */
interface CouponValidationResultInterface
{
    /**
     * Whether the supplied coupon code is valid for the subscription's next renewal.
     *
     * @return bool
     */
    public function getIsValid(): bool;

    /**
     * @param bool $isValid
     * @return void
     */
    public function setIsValid(bool $isValid): void;

    /**
     * Discount amount the coupon would apply to the next renewal. Zero when invalid.
     *
     * @return float
     */
    public function getDiscountAmount(): float;

    /**
     * @param float $amount
     * @return void
     */
    public function setDiscountAmount(float $amount): void;

    /**
     * Human-readable validation message. Surfaced to the PWA. Empty string on success.
     *
     * @return string
     */
    public function getMessage(): string;

    /**
     * @param string $message
     * @return void
     */
    public function setMessage(string $message): void;
}
