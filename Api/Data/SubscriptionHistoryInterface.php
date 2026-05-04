<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

use Magento\Framework\Api\ExtensibleDataInterface;

/**
 * Subscription history entry DTO. The new module preserves the legacy free-form `comment` field for backwards
 * compatibility with the PWA but adds structured `event_type` and `payload` for machine consumers.
 *
 * The history-import command must scrub card-brand-last-4 patterns from legacy comments before insert (Phase 0
 * decision: drop last-4, keep brand). See `SubscriptionLoggerInterface` for the same rule applied to new writes.
 */
interface SubscriptionHistoryInterface extends ExtensibleDataInterface
{
    public const EVENT_CREATED = 'CREATED';
    public const EVENT_RENEWED = 'RENEWED';
    public const EVENT_RENEWAL_FAILED = 'RENEWAL_FAILED';
    public const EVENT_STATUS_CHANGED = 'STATUS_CHANGED';
    public const EVENT_EDITED = 'EDITED';
    public const EVENT_TREAT_ADDED = 'TREAT_ADDED';
    public const EVENT_PAYMENT_METHOD_CHANGED = 'PAYMENT_METHOD_CHANGED';
    public const EVENT_OUT_OF_STOCK = 'OUT_OF_STOCK';

    /**
     * @return int
     */
    public function getHistoryId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setHistoryId(int $id): void;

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
     * Subscription status snapshot at the time of the event. Uppercase enum.
     *
     * @return string
     */
    public function getSubscriptionStatus(): string;

    /**
     * @param string $status
     * @return void
     */
    public function setSubscriptionStatus(string $status): void;

    /**
     * Structured event type. One of EVENT_* constants. May be empty for imported legacy rows.
     *
     * @return string
     */
    public function getEventType(): string;

    /**
     * @param string $type
     * @return void
     */
    public function setEventType(string $type): void;

    /**
     * Magento `sales_order.increment_id` for renewal events. Empty string when not order-related.
     *
     * @return string
     */
    public function getOrderIncrementId(): string;

    /**
     * @param string $incrementId
     * @return void
     */
    public function setOrderIncrementId(string $incrementId): void;

    /**
     * Free-form human-readable comment. Preserved for PWA backwards compatibility.
     *
     * @return string
     */
    public function getComment(): string;

    /**
     * @param string $comment
     * @return void
     */
    public function setComment(string $comment): void;

    /**
     * JSON-encoded structured payload. Empty string for legacy imports.
     *
     * @return string
     */
    public function getPayload(): string;

    /**
     * @param string $payload
     * @return void
     */
    public function setPayload(string $payload): void;

    /**
     * @return string
     */
    public function getCreatedAt(): string;

    /**
     * @param string $createdAt
     * @return void
     */
    public function setCreatedAt(string $createdAt): void;
}
