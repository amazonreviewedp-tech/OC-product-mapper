<?php

declare(strict_types=1);

namespace OCWM\Settings;

/**
 * RegionSettings
 *
 * Centralized settings for region + currency behavior.
 *
 * Fields:
 *  - default_region: ISO2 (US | CA | PH ...)
 *  - detect_ip: bool (future geo-IP hook)
 *  - currency_mode: region | convert | mixed
 *
 * These settings are separate from OfferSettings because
 * region controls affect entire ingest + routing logic.
 */
final class RegionSettings
{
    private const OPTION_KEY = 'ocwm_region_settings';

    /**
     * Default config
     */
    private static array $defaults = [
        'default_region' => 'US',
        'detect_ip'      => false,
        'currency_mode'  => 'region',
    ];

    /**
     * Load merged settings
     *
     * @return array<string,mixed>
     */
    public static function all(): array
    {
        $stored = get_option(self::OPTION_KEY, []);
        if (!is_array($stored)) {
            $stored = [];
        }
        return array_merge(self::$defaults, $stored);
    }

    /**
     * Default region (fallback)
     */
    public static function defaultRegion(): string
    {
        return strtoupper((string) self::all()['default_region']);
    }

    /**
     * Geo-IP detection mode
     */
    public static function detectIp(): bool
    {
        return (bool) self::all()['detect_ip'];
    }

    /**
     * Currency mode
     */
    public static function currencyMode(): string
    {
        return (string) self::all()['currency_mode'];
    }

    /**
     * Update settings
     *
     * @param array<string,mixed> $settings
     */
    public static function update(array $settings): void
    {
        $current = self::all();

        foreach ($settings as $k => $v) {
            if (!array_key_exists($k, self::$defaults)) {
                continue;
            }
            $current[$k] = $v;
        }

        update_option(self::OPTION_KEY, $current);
    }
}
