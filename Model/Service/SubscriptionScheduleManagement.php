<?php

declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Model\Service;

use DateTimeImmutable;
use DateTimeZone;
use LokiLabs\SubscriptionCore\Api\Data\SubscriptionInterface;
use LokiLabs\SubscriptionCore\Api\SubscriptionScheduleManagementInterface;

/**
 * Applies UTC subscription schedule date rules.
 */
class SubscriptionScheduleManagement implements SubscriptionScheduleManagementInterface
{
    private const MONTHS_BY_FREQUENCY = [
        SubscriptionInterface::FREQUENCY_MONTHLY => 1,
        SubscriptionInterface::FREQUENCY_TWO_MONTHLY => 2,
    ];

    /**
     * @inheritDoc
     */
    public function normalizeUtcDate(string $date): string
    {
        if ($date === '') {
            return '';
        }

        return (new DateTimeImmutable($date))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d H:i:s');
    }

    /**
     * @inheritDoc
     */
    public function calculateNextRun(string $baseDate, string $frequency): string
    {
        $months = self::MONTHS_BY_FREQUENCY[$frequency] ?? self::MONTHS_BY_FREQUENCY[
            SubscriptionInterface::FREQUENCY_MONTHLY
        ];

        $date = new DateTimeImmutable($this->normalizeUtcDate($baseDate), new DateTimeZone('UTC'));

        return $date->modify(sprintf('+%d month', $months))->format('Y-m-d H:i:s');
    }

    /**
     * @inheritDoc
     */
    public function applySchedule(SubscriptionInterface $subscription): void
    {
        if ($subscription->getStartDate() !== '') {
            $subscription->setStartDate($this->normalizeUtcDate($subscription->getStartDate()));
        }

        if ($subscription->getLastRun() !== '') {
            $subscription->setLastRun($this->normalizeUtcDate($subscription->getLastRun()));
        }

        if ($subscription->getNextRun() !== '') {
            $subscription->setNextRun($this->normalizeUtcDate($subscription->getNextRun()));
            return;
        }

        $baseDate = $subscription->getLastRun() ?: $subscription->getStartDate();
        if ($baseDate !== '') {
            $subscription->setNextRun($this->calculateNextRun($baseDate, $subscription->getFrequency()));
        }
    }
}
