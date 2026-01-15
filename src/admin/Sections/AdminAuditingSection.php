<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

use OCWM\Services\AuditService;

/**
 * AdminAuditingSection
 *
 * Minimal audit/report UI for ingestion and mapping states.
 * Does not mutate data. Read-only reporting to assist debugging.
 *
 * AuditService is expected to provide structured arrays:
 * - latest_ingest_stats()
 * - orphan_offers()
 * - region_mismatch()
 *
 * This UI is intentionally shallow to avoid admin bloat.
 */
final class AdminAuditingSection
{
    public static function render(): void
    {
        $stats           = AuditService::latestIngestStats();
        $orphans         = AuditService::orphanOffers();
        $regionMismatch  = AuditService::regionMismatch();

        ?>
        <div class="wrap">
            <h1>OCWM — Auditing Dashboard</h1>

            <h2 class="title">Ingestion Statistics</h2>
            <?php if (empty($stats)) : ?>
                <p>No ingestion stats found.</p>
            <?php else : ?>
                <table class="widefat striped">
                    <thead>
                    <tr>
                        <th>Provider</th>
                        <th>Count</th>
                        <th>Last Update</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($stats as $row): ?>
                        <tr>
                            <td><?php echo esc_html($row['provider']); ?></td>
                            <td><?php echo esc_html((string)$row['count']); ?></td>
                            <td><?php echo esc_html($row['timestamp']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <h2 class="title" style="margin-top:30px;">Orphan Offers</h2>
            <?php if (empty($orphans)) : ?>
                <p>No orphan offers.</p>
            <?php else : ?>
                <details style="margin-bottom:20px;">
                    <summary><?php echo count($orphans); ?> orphaned entries</summary>
                    <pre><?php echo esc_html(print_r($orphans, true)); ?></pre>
                </details>
            <?php endif; ?>

            <h2 class="title" style="margin-top:30px;">Region Mismatch</h2>
            <?php if (empty($regionMismatch)) : ?>
                <p>No region mismatch detected.</p>
            <?php else : ?>
                <details>
                    <summary><?php echo count($regionMismatch); ?> mismatched offers</summary>
                    <pre><?php echo esc_html(print_r($regionMismatch, true)); ?></pre>
                </details>
            <?php endif; ?>

        </div>
        <?php
    }
}
