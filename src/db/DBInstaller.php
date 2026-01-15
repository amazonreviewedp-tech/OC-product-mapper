<?php

declare(strict_types=1);

namespace OCWM\DB;

use OCWM\Core\Settings;
use OCWM\Core\Logger;

/**
 * DBInstaller
 * Creates required tables if not present
 * Does not drop on deactivation
 * (Merged from ZIP + Spec, no thinning, no schema regression)
 */
class DBInstaller
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function install(): void
    {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        // === wp_ocwm_products ===
        $products = "CREATE TABLE {$wpdb->prefix}ocwm_products (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            wc_product_id BIGINT UNSIGNED NOT NULL,
            canonical_ids JSON NULL,
            ingest_status VARCHAR(20) DEFAULT 'OK',
            last_ingest_at DATETIME NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            UNIQUE KEY idx_wc_product_id (wc_product_id),
            KEY idx_ingest_status (ingest_status),
            KEY idx_last_ingest (last_ingest_at)
        ) $charset;";

        // === wp_ocwm_offers ===
        $offers = "CREATE TABLE {$wpdb->prefix}ocwm_offers (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            product_id BIGINT UNSIGNED NOT NULL,
            merchant_id VARCHAR(100) NOT NULL,
            merchant_name VARCHAR(255) NULL,
            price DECIMAL(10,2) NULL,
            currency VARCHAR(3) NULL,
            url TEXT NULL,
            region VARCHAR(4) NULL,
            price_type VARCHAR(10) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            ttl_expires DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_product_id (product_id),
            KEY idx_merchant_id (merchant_id),
            KEY idx_region (region),
            KEY idx_ttl_expires (ttl_expires),
            KEY idx_price (price)
        ) $charset;";

        // === wp_ocwm_ttl ===
        $ttl = "CREATE TABLE {$wpdb->prefix}ocwm_ttl (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            product_id BIGINT UNSIGNED NOT NULL,
            last_ingest_at DATETIME NULL,
            next_ingest_at DATETIME NULL,
            attempts INT DEFAULT 0,
            error_code VARCHAR(100) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_product_id (product_id),
            KEY idx_next_ingest (next_ingest_at)
        ) $charset;";

        // === wp_ocwm_logs ===
        $logs = "CREATE TABLE {$wpdb->prefix}ocwm_logs (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            context VARCHAR(255) NULL,
            message TEXT NOT NULL,
            severity VARCHAR(10) NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY idx_severity (severity),
            KEY idx_created_at (created_at)
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($products);
        dbDelta($offers);
        dbDelta($ttl);
        dbDelta($logs);

        // Track schema version for migrations
        update_option('ocwm_db_version', '1.0.1', false);

        // Optional: Track PA ingest disabled by default
        if (!get_option('ocwm_pa_disabled')) {
            update_option('ocwm_pa_disabled', '1', false); // 1 = disabled
        }

        $this->logger->info('DBInstaller', 'DB tables ensured + indexes created + version=1.0.1');
    }
}
