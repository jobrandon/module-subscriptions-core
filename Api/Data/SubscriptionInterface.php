<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

use Magento\Framework\Api\ExtensibleDataInterface;

/**
 * Cross-platform subscription DTO. Carries fields that any Magento subscription store needs.
 *
 * UrbanBrew-specific fields (bundle product, priority processing, authority-to-leave, regional shipping)
 * live on PodPac\Subscriptions\Api\Data\SubscriptionInterface, which extends this interface, or on the
 * PodPac_UrbanBrewSubscription glue module via extension attributes.
 *
 * The PWA contract (`subscription_id: Int`) is satisfied by this interface's getSubscriptionId() returning int.
 *
 * `payment_key` returns Magento Vault `payment_token.entity_id` and matches the field served by
 * PodPac_VaultGraphQl on `customerPaymentTokens.items.payment_key`.
 */
interface SubscriptionInterface extends ExtensibleDataInterface
{
    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_PAUSED = 'PAUSED';
    public const STATUS_CANCELLED = 'CANCELLED';
    public const STATUS_PAYMENT_FAILED = 'PAYMENT_FAILED';
    public const STATUS_OUT_OF_STOCK = 'OUT_OF_STOCK';
    public const STATUS_UNKNOWN = 'UNKNOWN';

    public const FREQUENCY_MONTHLY = 'MONTHLY';
    public const FREQUENCY_TWO_MONTHLY = 'TWO_MONTHLY';
    public const FREQUENCY_UNKNOWN = 'UNKNOWN';

    public const STORE_CREDIT_MODE_NONE = 'NONE';
    public const STORE_CREDIT_MODE_ALL = 'ALL';
    public const STORE_CREDIT_MODE_PARTIAL = 'PARTIAL';

    /**
     * Subscription identifier. PWA contract requires this to be an integer.
     *
     * @return int
     */
    public function getSubscriptionId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setSubscriptionId(int $id): void;

    /**
     * Status enum. One of the STATUS_* constants on this interface.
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
     * Previous status before the most recent transition. Empty string if unset.
     *
     * @return string
     */
    public function getPreviousStatus(): string;

    /**
     * @param string $status
     * @return void
     */
    public function setPreviousStatus(string $status): void;

    /**
     * Frequency enum. One of the FREQUENCY_* constants on this interface.
     *
     * @return string
     */
    public function getFrequency(): string;

    /**
     * @param string $frequency
     * @return void
     */
    public function setFrequency(string $frequency): void;

    /**
     * @return string|null
     */
    public function getName(): ?string;

    /**
     * @param string|null $name
     * @return void
     */
    public function setName(?string $name): void;

    /**
     * @return int
     */
    public function getCustomerId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setCustomerId(int $id): void;

    /**
     * @return int
     */
    public function getStoreId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setStoreId(int $id): void;

    /**
     * Magento Vault `payment_token.entity_id`. Matches `customerPaymentTokens.items.payment_key`.
     *
     * @return int
     */
    public function getPaymentKey(): int;

    /**
     * @param int $paymentKey
     * @return void
     */
    public function setPaymentKey(int $paymentKey): void;

    /**
     * ISO 8601 UTC string. Empty string if unset.
     *
     * @return string
     */
    public function getStartDate(): string;

    /**
     * @param string $date
     * @return void
     */
    public function setStartDate(string $date): void;

    /**
     * ISO 8601 UTC string. Empty string if not yet run.
     *
     * @return string
     */
    public function getLastRun(): string;

    /**
     * @param string $date
     * @return void
     */
    public function setLastRun(string $date): void;

    /**
     * ISO 8601 UTC string. Empty string if no further runs scheduled.
     *
     * @return string
     */
    public function getNextRun(): string;

    /**
     * @param string $date
     * @return void
     */
    public function setNextRun(string $date): void;

    /**
     * @return int
     */
    public function getNumRuns(): int;

    /**
     * @param int $numRuns
     * @return void
     */
    public function setNumRuns(int $numRuns): void;

    /**
     * Magento shipping method code (e.g. "freeshipping_freeshipping").
     *
     * @return string
     */
    public function getShippingMethod(): string;

    /**
     * @param string $shippingMethod
     * @return void
     */
    public function setShippingMethod(string $shippingMethod): void;

    /**
     * @return string
     */
    public function getCouponCode(): string;

    /**
     * @param string $couponCode
     * @return void
     */
    public function setCouponCode(string $couponCode): void;

    /**
     * Store credit mode. One of STORE_CREDIT_MODE_* constants. Defaults to NONE.
     *
     * Note: the PWA-facing `use_store_credit` boolean on the legacy interface maps to
     * `getStoreCreditMode() !== STORE_CREDIT_MODE_NONE`.
     *
     * @return string
     */
    public function getStoreCreditMode(): string;

    /**
     * @param string $mode
     * @return void
     */
    public function setStoreCreditMode(string $mode): void;

    /**
     * Customer-set cap on store credit applied during renewal. Zero when unbounded or unused.
     *
     * @return float
     */
    public function getStoreCreditAmountAllowed(): float;

    /**
     * @param float $amount
     * @return void
     */
    public function setStoreCreditAmountAllowed(float $amount): void;

    /**
     * Renewal preview grand total.
     *
     * @return float
     */
    public function getGrandTotal(): float;

    /**
     * @param float $total
     * @return void
     */
    public function setGrandTotal(float $total): void;

    /**
     * @return float
     */
    public function getSubtotalInclTax(): float;

    /**
     * @param float $total
     * @return void
     */
    public function setSubtotalInclTax(float $total): void;

    /**
     * @return float
     */
    public function getOriginalTotal(): float;

    /**
     * @param float $total
     * @return void
     */
    public function setOriginalTotal(float $total): void;

    /**
     * @return float
     */
    public function getDiscountAmount(): float;

    /**
     * @param float $amount
     * @return void
     */
    public function setDiscountAmount(float $amount): void;

    /**
     * @return float
     */
    public function getTaxAmount(): float;

    /**
     * @param float $amount
     * @return void
     */
    public function setTaxAmount(float $amount): void;

    /**
     * @return string
     */
    public function getCurrencyCode(): string;

    /**
     * @param string $currencyCode
     * @return void
     */
    public function setCurrencyCode(string $currencyCode): void;

    /**
     * @return string
     */
    public function getCustomerEmail(): string;

    /**
     * @param string $email
     * @return void
     */
    public function setCustomerEmail(string $email): void;

    /**
     * @return string
     */
    public function getCustomerFirstname(): string;

    /**
     * @param string $name
     * @return void
     */
    public function setCustomerFirstname(string $name): void;

    /**
     * @return string
     */
    public function getCustomerLastname(): string;

    /**
     * @param string $name
     * @return void
     */
    public function setCustomerLastname(string $name): void;

    /**
     * @return SubscriptionItemInterface[]
     */
    public function getItems(): array;

    /**
     * @param SubscriptionItemInterface[] $items
     * @return void
     */
    public function setItems(array $items): void;

    /**
     * @return int
     */
    public function getShippingAddressId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setShippingAddressId(int $id): void;

    /**
     * @return int
     */
    public function getBillingAddressId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setBillingAddressId(int $id): void;

    /**
     * @return float
     */
    public function getShippingPrice(): float;

    /**
     * @param float $price
     * @return void
     */
    public function setShippingPrice(float $price): void;

    /**
     * @return string
     */
    public function getShippingTitle(): string;

    /**
     * @param string $title
     * @return void
     */
    public function setShippingTitle(string $title): void;

    /**
     * @return SubscriptionHistoryInterface[]
     */
    public function getHistory(): array;

    /**
     * @param SubscriptionHistoryInterface[] $history
     * @return void
     */
    public function setHistory(array $history): void;

    /**
     * @return string
     */
    public function getCreatedAt(): string;

    /**
     * @param string $createdAt
     * @return void
     */
    public function setCreatedAt(string $createdAt): void;

    /**
     * @return string
     */
    public function getUpdatedAt(): string;

    /**
     * @param string $updatedAt
     * @return void
     */
    public function setUpdatedAt(string $updatedAt): void;
}
