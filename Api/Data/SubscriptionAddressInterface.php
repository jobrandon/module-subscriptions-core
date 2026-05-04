<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

use Magento\Framework\Api\ExtensibleDataInterface;

/**
 * Subscription address DTO. Mirrors the customer-address shape used by Magento checkout so renewal quote builds
 * can populate `setShippingAddressesOnCart` / `setBillingAddressOnCart` without translation.
 */
interface SubscriptionAddressInterface extends ExtensibleDataInterface
{
    public const TYPE_BILLING = 'BILLING';
    public const TYPE_SHIPPING = 'SHIPPING';

    /**
     * @return int
     */
    public function getAddressId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setAddressId(int $id): void;

    /**
     * Magento `customer_address.entity_id`.
     *
     * @return int
     */
    public function getCustomerAddressId(): int;

    /**
     * @param int $id
     * @return void
     */
    public function setCustomerAddressId(int $id): void;

    /**
     * One of TYPE_BILLING or TYPE_SHIPPING.
     *
     * @return string
     */
    public function getAddressType(): string;

    /**
     * @param string $type
     * @return void
     */
    public function setAddressType(string $type): void;

    /**
     * @return string
     */
    public function getFirstname(): string;

    /**
     * @param string $name
     * @return void
     */
    public function setFirstname(string $name): void;

    /**
     * @return string
     */
    public function getLastname(): string;

    /**
     * @param string $name
     * @return void
     */
    public function setLastname(string $name): void;

    /**
     * @return string[]
     */
    public function getStreet(): array;

    /**
     * @param string[] $street
     * @return void
     */
    public function setStreet(array $street): void;

    /**
     * @return string
     */
    public function getCity(): string;

    /**
     * @param string $city
     * @return void
     */
    public function setCity(string $city): void;

    /**
     * @return string
     */
    public function getRegion(): string;

    /**
     * @param string $region
     * @return void
     */
    public function setRegion(string $region): void;

    /**
     * @return string
     */
    public function getRegionId(): string;

    /**
     * @param string $regionId
     * @return void
     */
    public function setRegionId(string $regionId): void;

    /**
     * @return string
     */
    public function getPostcode(): string;

    /**
     * @param string $postcode
     * @return void
     */
    public function setPostcode(string $postcode): void;

    /**
     * @return string
     */
    public function getCountryCode(): string;

    /**
     * @param string $code
     * @return void
     */
    public function setCountryCode(string $code): void;

    /**
     * @return string
     */
    public function getTelephone(): string;

    /**
     * @param string $telephone
     * @return void
     */
    public function setTelephone(string $telephone): void;

    /**
     * @return string
     */
    public function getCompany(): string;

    /**
     * @param string $company
     * @return void
     */
    public function setCompany(string $company): void;
}
