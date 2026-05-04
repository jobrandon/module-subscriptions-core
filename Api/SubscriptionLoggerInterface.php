<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api;

use Throwable;

/**
 * PII-aware logger for subscription operations. Wraps PSR LoggerInterface and enforces the Phase 0 allowlist:
 *
 * Allowed context keys:
 *   subscription_id, customer_id, store_id, order_id, order_increment_id, attempt_id, idempotency_key,
 *   status, frequency, integer counters.
 *
 * Blocked patterns (filtered before write):
 *   address fields, customer email, customer name, payment token, payment last4, raw exception payloads
 *   containing the above. Card-brand-last-4 patterns (e.g. `VI XXXX-8895`) are normalised to brand-only.
 *
 * UB glue wires its log channel via `virtualType` in `di.xml`; core ships a default that delegates to PSR
 * `LoggerInterface`.
 */
interface SubscriptionLoggerInterface
{
    /**
     * @param string $message
     * @param array<string, mixed> $context
     * @return void
     */
    public function info(string $message, array $context = []): void;

    /**
     * @param string $message
     * @param array<string, mixed> $context
     * @return void
     */
    public function warning(string $message, array $context = []): void;

    /**
     * @param string $message
     * @param array<string, mixed> $context
     * @param Throwable|null $exception
     * @return void
     */
    public function error(string $message, array $context = [], ?Throwable $exception = null): void;

    /**
     * Trace-level logging. Disabled by default; enable via store-scoped admin config when investigating.
     *
     * @param string $message
     * @param array<string, mixed> $context
     * @return void
     */
    public function debug(string $message, array $context = []): void;
}
