<?php

declare(strict_types=1);

namespace OCWM\Settings;

/**
 * AdminSettings
 *
 * Thin wrapper for plugin-wide admin toggles,
 * independent from Region/Offer/PA settings.
 *
 * Fields:
 *  - diagnostics_enabled (bool)
 *  - debug_logging (bool)
 *
 * These do not affect user-facing offer behavior directly.
 */
final class AdminSettings
{
    private const OPTION_KEY = 'ocwm_admin_settings';

    private static array $defaults = [
        'diagnostics_enabled' => true,
        'debug_logging'       => false,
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

    public static function diagnosticsEnabled(): bool
    {
        return (bool) self::all()['diagnostics_enabled'];
    }

    public static function debugLogging(): bool
    {
        return (bool) self::all()['debug_logging'];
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
