<?php
declare(strict_types=1);

namespace LokiLabs\SubscriptionCore\Api\Data;

/**
 * Result returned by RenewalProcessorInterface::process. Business failures (declined card, OOS, invalid state) are
 * returned as results with `isSuccess() === false`. Throw only for infrastructure failures that should surface as
 * retryable system errors.
 */
interface RenewalResultInterface
{
    public const OUTCOME_SUCCESS = 'SUCCESS';
    public const OUTCOME_PAYMENT_FAILED = 'PAYMENT_FAILED';
    public const OUTCOME_OUT_OF_STOCK = 'OUT_OF_STOCK';
    public const OUTCOME_INVALID_STATE = 'INVALID_STATE';
    public const OUTCOME_SKIPPED_DUPLICATE = 'SKIPPED_DUPLICATE';
    public const OUTCOME_SHADOW_CAPTURED = 'SHADOW_CAPTURED';

    /**
     * @return bool
     */
    public function isSuccess(): bool;

    /**
     * One of OUTCOME_* constants.
     *
     * @return string
     */
    public function getOutcome(): string;

    /**
     * @return string
     */
    public function getOrderIncrementId(): string;

    /**
     * @return float
     */
    public function getGrandTotal(): float;

    /**
     * @return string
     */
    public function getFailureCode(): string;

    /**
     * @return string
     */
    public function getFailureMessage(): string;

    /**
     * @return string
     */
    public function getIdempotencyKey(): string;
}
