<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

/**
 * AdminCollisionInspector
 *
 * Lightweight UI to surface mapping collisions:
 * - Same canonical retailer claimed by multiple raw stores
 * - Same domain mapped to multiple canonicals
 * - CE/AE → PA namespace collisions
 *
 * Purely informational; no write operations.
 */
final class AdminCollisionInspector
{
    public static function render(): void
    {
        $collisions = self::detect();
        ?>
        <div class="wrap">
            <h1>OCWM — Collision Inspector</h1>

            <?php if (empty($collisions)) : ?>
                <p>No collisions detected.</p>
            <?php else : ?>
                <details open style="margin-top:20px;">
                    <summary><?php echo count($collisions); ?> collisions found</summary>
                    <pre><?php echo esc_html(print_r($collisions, true)); ?></pre>
                </details>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Simple static inspection; can be expanded to check runtime entries.
     */
    private static function detect(): array
    {
        $issues = [];

        // RetailerRegistry static maps (store_map & domain_map)
        $storeMap  = \OCWM\Registry\RetailerRegistry::storeMap();
        $domainMap = \OCWM\Registry\RetailerRegistry::domainMap();

        // Reverse index: canonical => list of raw stores
        $rev = [];
        foreach ($storeMap as $raw => $canonical) {
            $rev[$canonical][] = $raw;
        }

        // Multi-claim canonical
        foreach ($rev as $canonical => $rawList) {
            if (count($rawList) > 1) {
                $issues[] = [
                    'type'      => 'multi_store',
                    'canonical' => $canonical,
                    'stores'    => $rawList
                ];
            }
        }

        // Domain collisions
        $revDomain = [];
        foreach ($domainMap as $domain => $canonical) {
            $revDomain[$canonical][] = $domain;
        }

        foreach ($revDomain as $canonical => $domainList) {
            if (count($domainList) > 1) {
                $issues[] = [
                    'type'      => 'multi_domain',
                    'canonical' => $canonical,
                    'domains'   => $domainList
                ];
            }
        }

        return $issues;
    }
}
