<?php

namespace OCWM\db;

use OCWM\core\Logger;

/**
 * DBMigrator
 * Handles incremental DB migrations using ocwm_db_version option.
 * NOTE: Installer handles initial creation; Migrator handles upgrades only.
 */
class DBMigrator
{
    const OPTION_KEY = 'ocwm_db_version';
    const CURRENT_VERSION = '1.0.0';

    /**
     * Run migrations if needed
     */
    public function migrate(): void
    {
        $installed = get_option(self::OPTION_KEY, null);

        // If no version exists but tables exist, assume 1.0.0 baseline
        if ($installed === null) {
            update_option(self::OPTION_KEY, self::CURRENT_VERSION, false);
            Logger::info('DBMigrator: initialized schema version to ' . self::CURRENT_VERSION);
            return;
        }

        // If up-to-date
        if (version_compare($installed, self::CURRENT_VERSION, '>=')) {
            return;
        }

        // Incremental migrations
        $this->apply_migrations($installed);

        // Mark final version
        update_option(self::OPTION_KEY, self::CURRENT_VERSION, false);
        Logger::info("DBMigrator: upgraded schema from {$installed} to " . self::CURRENT_VERSION);
    }

    /**
     * Incremental migration mappings
     */
    protected function apply_migrations(string $from): void
    {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // Example future migrations
        // if (version_compare($from, '1.0.1', '<')) {
        //     $sql = "ALTER TABLE {$wpdb->prefix}ocwm_offers ADD COLUMN region VARCHAR(4) NULL AFTER url;";
        //     dbDelta($sql);
        //     Logger::info('DBMigrator: applied migration 1.0.1 - added region to ocwm_offers');
        // }

        // if (version_compare($from, '1.1.0', '<')) {
        //     // some future migration
        // }

        // No migrations needed for 1.0.0 baseline
    }
}
