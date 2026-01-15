<?php

declare(strict_types=1);

namespace OCWM\Settings;

/**
 * AmazonPASettings
 *
 * Storage for Amazon PA-API credentials + runtime switches.
 *
 * Fields:
 *  - access_key
 *  - secret_key
 *  - partner_tag
 *  - enabled (bool)
 *  - cache_ttl (seconds)
 *
 * Notes:
 *  - keys are stored in wp_options (not plaintext config files)
 *  - cache_ttl controls PAService PACache reads
 */
final class AmazonPASettings
{
    private const OPTION_KEY = 'ocwm_pa_settings';

    /**
     * Default config
     */
    private static array $defaults = [
        'enabled'     => false,
        'access_key'  => '',
        'secret_key'  => '',
        'partner_tag' => '',
        'cache_ttl'   => 3600, // 1 hour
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

    public static function enabled(): bool
    {
        return (bool) self::all()['enabled'];
    }

    public static function accessKey(): string
    {
        return (string) self::all()['access_key'];
    }

    public static function secretKey(): string
    {
        return (string) self::all()['secret_key'];
    }

    public static function partnerTag(): string
    {
        return (string) self::all()['partner_tag'];
    }

    public static function cacheTtl(): int
    {
        return (int) self::all()['cache_ttl'];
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
