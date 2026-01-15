<?php

declare(strict_types=1);

namespace OCWM\Services;

use wpdb;

/**
 * AuditService
 *
 * Provides read-only introspection into ingestion + offer tables for:
 * - latest_ingest_stats()
 * - orphan_offers()
 * - region_mismatch()
 *
 * Data sources assume:
 *  wp_ocwm_offers:
 *      product_id (int)
 *      canonical  (varchar)
 *      country    (char2)
 *      price      (decimal)
 *      currency   (char3)
 *      updated_at (datetime)
 *
 *  wp_ocwm_ingest_log:
 *      provider   (varchar)
 *      count      (int)
 *      timestamp  (datetime)
 *
 * RegionMatrix and Rules should prevent mismatches; this highlights failures.
 */
final class AuditService
{
    /**
     * Return latest ingestion stats per provider.
     *
     * @return array<int, array{provider:string,count:int,timestamp:string}>
     */
    public static function latestIngestStats(): array
    {
        global $wpdb;

        $table = $wpdb->prefix . 'ocwm_ingest_log';
        $sql   = "SELECT provider, count, timestamp FROM {$table} ORDER BY timestamp DESC LIMIT 50";
        $rows  = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : [];
    }

    /**
     * Orphan offers = offers referencing non-existent product IDs.
     * Useful for cleanup or tracing ingestion gaps.
     */
    public static function orphanOffers(): array
    {
        global $wpdb;

        $offers = $wpdb->prefix . 'ocwm_offers';
        $posts  = $wpdb->posts;

        $sql = "
            SELECT o.*
            FROM {$offers} o
            LEFT JOIN {$posts} p ON p.ID = o.product_id
            WHERE p.ID IS NULL
            LIMIT 200
        ";

        $rows = $wpdb->get_results($sql, ARRAY_A);
        return is_array($rows) ? $rows : [];
    }

    /**
     * Region mismatches = offers whose country is not allowed per MarketMatrix.
     * Requires MarketMatrix::supportsCountry(canonical,country).
     */
    public static function regionMismatch(): array
    {
        global $wpdb;

        $offers = $wpdb->prefix . 'ocwm_offers';
        $sql    = "SELECT product_id, canonical, country, price, currency FROM {$offers} LIMIT 1000";
        $rows   = $wpdb->get_results($sql, ARRAY_A);

        if (!is_array($rows)) {
            return [];
        }

        $bad = [];
        foreach ($rows as $row) {
            $canonical = strtolower((string)$row['canonical']);
            $country   = strtoupper((string)$row['country']);

            if (!\OCWM\Registry\MarketMatrix::supportsCountry($canonical, $country)) {
                $bad[] = $row;
            }
        }

        return $bad;
    }
}
