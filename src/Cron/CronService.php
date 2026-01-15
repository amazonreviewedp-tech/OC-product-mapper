<?php

declare(strict_types=1);

namespace OCWM\Cron;

use OCWM\TTL\TTLService;
use OCWM\Ingest\IngestManager;

/**
 * CronService
 *
 * ROLE:
 *  - Bridges WP-Cron → ingest pipeline
 *  - Uses MODEL-B TTL-SOFT scheduling (no hard-lockouts)
 *
 * BEHAVIOR:
 *  - Schedules a cron hook (hourly or faster if needed)
 *  - On tick: gathers expired TTL product IDs
 *  - Invokes ingest manager for each
 *  - Skips deleted/invalid Woo products automatically (IngestManager handles)
 *
 * RATIONALE:
 *  - TTLService decides WHEN
 *  - IngestManager decides HOW
 *  - CronService only loops + dispatches
 *
 * EXPECTATIONS:
 *  - The plugin bootstrap must register schedule + hooks
 *  - If using Action Scheduler, this adapter still applies (replace WP-cron calls)
 */
final class CronService
{
    private TTLService $ttl;
    private IngestManager $ingest;

    // hook name used for WP-Cron
    private const CRON_HOOK = 'ocwm_ingest_tick';

    public function __construct(TTLService $ttl, IngestManager $ingest)
    {
        $this->ttl    = $ttl;
        $this->ingest = $ingest;
    }

    /**
     * Registers WP-cron event if not already present.
     * Default schedule: hourly.
     */
    public function register(): void
    {
        if (!wp_next_scheduled(self::CRON_HOOK)) {
            wp_schedule_event(time(), 'hourly', self::CRON_HOOK);
        }

        add_action(self::CRON_HOOK, [$this, 'tick']);
    }

    /**
     * CRON TICK HANDLER
     *
     * Steps:
     *  1. TTLService → expiredIds()
     *  2. Loop each ID → ingest()
     *  3. TTLService tracks success/failure
     *
     * NOTES:
     *  - No exceptions allowed to bubble into cron handler
     *  - If WP is under load, this loop may be throttled downstream in IngestManager
     */
    public function tick(): void
    {
        try {
            $expiredIds = $this->ttl->expiredIds();
            if (empty($expiredIds)) {
                return;
            }

            foreach ($expiredIds as $productId) {
                // RegionResolver typically used by PDP/archive, but
                // cron-run ingest uses product's stored canonical region.
                // IngestManager must internally resolve region.
                $this->ingest->ingest((int)$productId, region: 'US'); // default region for cron
            }
        } catch (\Throwable $e) {
            // Cron must not stop due to failures
            error_log('[OCWM][CronService] Tick error: ' . $e->getMessage());
        }
    }

    /**
     * Unregister cron hook on plugin deactivation
     */
    public function unregister(): void
    {
        $timestamp = wp_next_scheduled(self::CRON_HOOK);
        if ($timestamp) {
            wp_unschedule_event($timestamp, self::CRON_HOOK);
        }
    }
}
