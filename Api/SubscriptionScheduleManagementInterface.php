<?php

declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use LokiLabs\SubscriptionCore\Api\Data\SubscriptionInterface;

/**
 * Manages subscription renewal schedule dates using UTC date math.
 */
interface SubscriptionScheduleManagementInterface
{
    /**
     * Normalise a supplied date string to a UTC database datetime.
     *
     * @param string $date
     * @return string
     */
    public function normalizeUtcDate(string $date): string;

    /**
     * Calculate the next run date from a base date and subscription frequency.
     *
     * @param string $baseDate
     * @param string $frequency
     * @return string
     */
    public function calculateNextRun(string $baseDate, string $frequency): string;

    /**
     * Apply schedule changes to the supplied subscription DTO.
     *
     * @param SubscriptionInterface $subscription
     * @return void
     */
    public function applySchedule(SubscriptionInterface $subscription): void;
}
