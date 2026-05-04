<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

use Magento\Framework\Api\ExtensibleDataInterface;

/**
 * Subscription line item DTO. Carries both `is_treat` and `is_recurring` flags because Lambda production data shows
 * all four combinations exist with distinct semantics. SubscriptionItemPolicyInterface centralises the inclusion
 * and removal predicates so callers do not duplicate the truth table.
 */
interface SubscriptionItemInterface extends ExtensibleDataInterface
{
    /**
     * @return int
     */
    public function getItemId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setItemId(int $id): void;

    /**
     * @return int
     */
    public function getSubscriptionId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setSubscriptionId(int $id): void;

    /**
     * @return string
     */
    public function getSku(): string;

    /**
     * @param string $sku
     * @return void
     */
    public function setSku(string $sku): void;

    /**
     * @return float
     */
    public function getQuantity(): float;

    /**
     * @param float $quantity
     * @return void
     */
    public function setQuantity(float $quantity): void;

    /**
     * Treat flag. `true` indicates the item was added through the treat-flow (one-off or persisted treat).
     *
     * @return bool
     */
    public function getIsTreat(): bool;

    /**
     * @param bool $isTreat
     * @return void
     */
    public function setIsTreat(bool $isTreat): void;

    /**
     * Recurring flag. `true` indicates the item should be carried into the next renewal cycle.
     *
     * @return bool
     */
    public function getIsRecurring(): bool;

    /**
     * @param bool $isRecurring
     * @return void
     */
    public function setIsRecurring(bool $isRecurring): void;
}
