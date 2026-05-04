<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

/**
 * Search-results-style wrapper for customerSubscriptions queries. Carries items plus a total count so the GraphQL
 * resolver can render pagination metadata without re-querying. Phase 1 implementations may return zero for total
 * when the underlying adapter (HttpService) does not supply it.
 */
interface SubscriptionListInterface
{
    /**
     * @return SubscriptionInterface[]
     */
    public function getItems(): array;

    /**
     * @param SubscriptionInterface[] $items
     * @return void
     */
    public function setItems(array $items): void;

    /**
     * @return int
     */
    public function getTotalCount(): int;

    /**
     * @param int $count
     * @return void
     */
    public function setTotalCount(int $count): void;
}
