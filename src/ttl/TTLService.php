<?php

declare(strict_types=1);

namespace OCWM\TTL;

use OCWM\DB\TTLDAO;
use OCWM\DB\ProductsDAO;
use OCWM\Ingest\ErrorCodes;
use DateTimeImmutable;
use DateInterval;

/**
 * TTLService (MODEL-B TTL-SOFT)
 *
 * ROLE:
 *  - Soft-expiry ingest scheduling (no hard-fail)
 *  - Tracks attempts + last_error
 *  - Separates transient vs normal TTL retry windows
 *
 * SOFT MODEL RULES:
 *  - If no TTL row exists → expired (ingest now)
 *  - After success → NORMAL window
 *  - After failure → SHORT window only for transient errors
 *  - No "hard fail" stop states (TTL_HARD_FAIL ignored)
 *  - No "lockout" flags
 *
 * INTEGRATION POINTS:
 *  - CronService calls expiredIds() to dispatch ingest
 *  - Ingest pipeline calls markSuccess() / markFailure()
 *  - ProductsDAO gives semantic product existence signal
 */
final class TTLService
{
    private TTLDAO $ttl;
    private ProductsDAO $products;

    // === CONFIG (can be Settings-driven later) ===
    private const RETRY_SHORT_HOURS  = 2;   // transient failure
    private const RETRY_NORMAL_HOURS = 24;  // success or non-transient fail

    public function __construct(TTLDAO $ttl, ProductsDAO $products)
    {
        $this->ttl      = $ttl;
        $this->products = $products;
    }

    /**
     * Returns true if product should be ingested now.
     * RULES:
     *  - Missing TTL row → expired
     *  - next_ingest_at <= now → expired
     */
    public function isExpired(int $productId): bool
    {
        $row = $this->ttl->getByProductId($productId);
        if (!$row) {
            return true;
        }

        $now = new DateTimeImmutable('now');
        $next = new DateTimeImmutable($row['next_ingest_at']);
        return $now >= $next;
    }

    /**
     * After successful ingest, schedule next ingest using NORMAL window.
     */
    public function markSuccess(int $productId): void
    {
        $now  = new DateTimeImmutable('now');
        $next = $now->add(new DateInterval('PT' . self::RETRY_NORMAL_HOURS . 'H'));

        $this->ttl->upsert(
            $productId,
            $now->format('Y-m-d H:i:s'),
            $next->format('Y-m-d H:i:s'),
            attempts: 0,
            lastError: null
        );
    }

    /**
     * After ingest failure, schedule based on transient vs non-transient error type.
     */
    public function markFailure(int $productId, string $errorCode): void
    {
        $row      = $this->ttl->getByProductId($productId);
        $attempts = $row ? ((int)$row['attempts'] + 1) : 1;

        $now = new DateTimeImmutable('now');

        $hours = $this->isTransient($errorCode)
            ? self::RETRY_SHORT_HOURS
            : self::RETRY_NORMAL_HOURS;

        $next = $now->add(new DateInterval('PT' . $hours . 'H'));

        $this->ttl->upsert(
            $productId,
            $now->format('Y-m-d H:i:s'),
            $next->format('Y-m-d H:i:s'),
            attempts: $attempts,
            lastError: $errorCode
        );
    }

    /**
     * Returns product IDs eligible for ingest now.
     * DAO must filter by next_ingest_at <= NOW.
     */
    public function expiredIds(): array
    {
        $now = (new DateTimeImmutable('now'))->format('Y-m-d H:i:s');
        return $this->ttl->findExpiredIds($now);
    }

    /**
     * Weekly cleanup recommended (old TTL rows)
     */
    public function cleanup(int $days = 30): int
    {
        return $this->ttl->cleanupOlderThan($days);
    }

    /**
     * Transient failure classification:
     * Short TTL when PA or CE signals retry conditions.
     */
    private function isTransient(string $errorCode): bool
    {
        return in_array($errorCode, [
            ErrorCodes::PA_THROTTLED,
            ErrorCodes::PA_TOO_MANY_REQUESTS,
            ErrorCodes::PA_SERVER_ERROR,
            ErrorCodes::TTL_RETRY_SHORT
        ], true);
    }
}
