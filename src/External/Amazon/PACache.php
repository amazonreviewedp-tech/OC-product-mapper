<?php

declare(strict_types=1);

namespace OCWM\External\Amazon;

/**
 * PACache
 *
 * Lightweight TTL caching layer for PA-API responses.
 * Uses WordPress transients for durability and speed.
 *
 * Keys are namespaced by ASIN + marketplace.
 */
final class PACache
{
    private const PREFIX = 'ocwm_pa_';

    /**
     * Store a PA-API response in cache.
     *
     * @param string $asin
     * @param string $marketplace e.g. 'US', 'CA', 'JP'
     * @param array  $data
     * @param int    $ttlSeconds default 3600 (1 hour)
     */
    public static function set(string $asin, string $marketplace, array $data, int $ttlSeconds = 3600): void
    {
        $key = self::key($asin, $marketplace);
        set_transient($key, $data, $ttlSeconds);
    }

    /**
     * Retrieve cached result if present.
     *
     * @param string $asin
     * @param string $marketplace
     * @return array|null
     */
    public static function get(string $asin, string $marketplace): ?array
    {
        $key = self::key($asin, $marketplace);
        $data = get_transient($key);

        return is_array($data) ? $data : null;
    }

    /**
     * Delete cached entry (optional)
     */
    public static function delete(string $asin, string $marketplace): void
    {
        delete_transient(self::key($asin, $marketplace));
    }

    private static function key(string $asin, string $marketplace): string
    {
        return self::PREFIX . strtolower($marketplace) . '_' . strtolower($asin);
    }
}
