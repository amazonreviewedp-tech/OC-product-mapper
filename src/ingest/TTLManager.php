<?php

declare(strict_types=1);

namespace OCWM\ingest;

use OCWM\db\TTLDAO;
use OCWM\db\ProductsDAO;
use OCWM\core\Logger;
use OCWM\core\ErrorCodes;

/**
 * TTLManager
 * Manages ingest scheduling windows & retry policies
 *
 * STATUS: MERGED
 * ZIP had partial TTL storage logic via TTLDAO.
 * Spec requires full ingest expiry logic + retry modes.
 */
final class TTLManager
{
    private TTLDAO $ttl;
    private ProductsDAO $products;
    private Logger $logger;

    /**
     * Default TTL windows (spec Part 13)
     */
    private const RETRY_SHORT_HOURS  = 2;
    private const RETRY_NORMAL_HOURS = 24;

    public function __construct(TTLDAO $ttl, ProductsDAO $products, Logger $logger)
    {
        $this->ttl      = $ttl;
        $this->products = $products;
        $this->logger   = $logger;
    }

    /**
     * Entry point: evaluate TTL for a product
     * If no TTL row exists → ingest required (expired)
     */
    public function isExpired(int $productId): bool
    {
        $row = $this->ttl->getByProductId($productId);
        if (!$row) {
            return true; // never ingested = expired
        }
        $now = time();
        return $now >= strtotime($row['next_ingest_at']);
    }

    /**
     * After successful ingest, schedule normal TTL window
     */
    public function markSuccess(int $productId): void
    {
        $next = $this->hoursFromNow(self::RETRY_NORMAL_HOURS);
        $this->ttl->upsert(
            $productId,
            date('Y-m-d H:i:s'),
            $next,
            0,
            null
        );
    }

    /**
     * After failure, mark error code + schedule retry
     */
    public function markFailure(int $productId, string $errorCode): void
    {
        $row = $this->ttl->getByProductId($productId);
        $attempts = $row ? (int)$row['attempts'] + 1 : 1;

        // retry logic based on error type (spec Part 13)
        $hours = match ($errorCode) {
            ErrorCodes::PA_THROTTLED,
            ErrorCodes::PA_TOO_MANY_REQUESTS,
            ErrorCodes::PA_SERVER_ERROR,
            ErrorCodes::TTL_RETRY_SHORT => self::RETRY_SHORT_HOURS,
            default                    => self::RETRY_NORMAL_HOURS
        };

        $this->ttl->upsert(
            $productId,
            date('Y-m-d H:i:s'),
            $this->hoursFromNow($hours),
            $attempts,
            $errorCode
        );

        $this->logger->warn("TTL failure for product {$productId}: {$errorCode}");
    }

    /**
     * Scan expired TTL entries for ingest jobs
     */
    public function expiredProductIds(): array
    {
        return $this->ttl->findExpiredIds(date('Y-m-d H:i:s'));
    }

    /**
     * TTL cleanup: delete very old TTL records
     * optional, based on spec Part 13 weekly cleanup
     */
    public function cleanupOldTTL(int $days = 30): int
    {
        return $this->ttl->cleanupOlderThan($days);
    }

    /**
     * Utility to compute future timestamps
     */
    private function hoursFromNow(int $hours): string
    {
        return date('Y-m-d H:i:s', strtotime("+{$hours} hours"));
    }
}
