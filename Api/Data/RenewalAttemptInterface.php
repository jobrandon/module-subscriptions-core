<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

use Magento\Framework\Api\ExtensibleDataInterface;

/**
 * Renewal attempt DTO. Each attempt is the durable idempotency record for a scheduled or bill-now renewal.
 * `idempotency_key` is `sha1(subscription_id ":" scheduled_at_iso)` and excludes retry_count so retries collide
 * with the originating attempt instead of producing duplicate orders.
 */
interface RenewalAttemptInterface extends ExtensibleDataInterface
{
    public const STATUS_STARTED = 'STARTED';
    public const STATUS_SUCCESS = 'SUCCESS';
    public const STATUS_FAILED = 'FAILED';
    public const STATUS_SKIPPED = 'SKIPPED';
    public const STATUS_SHADOW = 'SHADOW';

    public const TRIGGER_SCHEDULED = 'SCHEDULED';
    public const TRIGGER_BILL_NOW = 'BILL_NOW';
    public const TRIGGER_RETRY = 'RETRY';

    /**
     * @return int
     */
    public function getAttemptId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setAttemptId(int $id): void;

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
    public function getIdempotencyKey(): string;

    /**
     * @param string $key
     * @return void
     */
    public function setIdempotencyKey(string $key): void;

    /**
     * One of STATUS_* constants on this interface.
     *
     * @return string
     */
    public function getStatus(): string;

    /**
     * @param string $status
     * @return void
     */
    public function setStatus(string $status): void;

    /**
     * One of TRIGGER_* constants on this interface.
     *
     * @return string
     */
    public function getTriggerSource(): string;

    /**
     * @param string $source
     * @return void
     */
    public function setTriggerSource(string $source): void;

    /**
     * @return int
     */
    public function getRetryCount(): int;

    /**
     * @param int $count
     * @return void
     */
    public function setRetryCount(int $count): void;

    /**
     * @return string
     */
    public function getScheduledAt(): string;

    /**
     * @param string $datetime
     * @return void
     */
    public function setScheduledAt(string $datetime): void;

    /**
     * @return string
     */
    public function getStartedAt(): string;

    /**
     * @param string $datetime
     * @return void
     */
    public function setStartedAt(string $datetime): void;

    /**
     * @return string
     */
    public function getFinishedAt(): string;

    /**
     * @param string $datetime
     * @return void
     */
    public function setFinishedAt(string $datetime): void;

    /**
     * Magento `sales_order.entity_id` once an order is placed. Zero before placement.
     *
     * @return int
     */
    public function getOrderId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setOrderId(int $id): void;

    /**
     * @return string
     */
    public function getOrderIncrementId(): string;

    /**
     * @param string $incrementId
     * @return void
     */
    public function setOrderIncrementId(string $incrementId): void;

    /**
     * @return string
     */
    public function getPaymentTransactionId(): string;

    /**
     * @param string $transactionId
     * @return void
     */
    public function setPaymentTransactionId(string $transactionId): void;

    /**
     * @return string
     */
    public function getFailureCode(): string;

    /**
     * @param string $code
     * @return void
     */
    public function setFailureCode(string $code): void;

    /**
     * @return string
     */
    public function getFailureMessage(): string;

    /**
     * @param string $message
     * @return void
     */
    public function setFailureMessage(string $message): void;
}
