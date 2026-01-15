<?php

declare(strict_types=1);

namespace OCWM\Settings;

/**
 * OfferSettings
 *
 * Runtime configuration for Offer Layer behavior.
 * Values stored in wp_options but consumed here as a
 * clean typed interface to avoid scattering wp calls.
 *
 * Fields:
 *  - primary_strategy: cheapest | priority | country_first
 *  - strict_region: bool (drop unsupported offers)
 *  - currency_mode: region | convert | mixed   (future hook)
 *  - retailer_priority: comma list "bestbuy,amazon,walmart"
 */
final class OfferSettings
{
    private const OPTION_KEY = 'ocwm_offer_settings';

    /**
     * Default values if unset or missing keys
     */
    private static array $defaults = [
        'primary_strategy'   => 'cheapest',
        'strict_region'      => true,
        'currency_mode'      => 'region',
        'retailer_priority'  => 'bestbuy,amazon,walmart',
    ];

    /**
     * Load settings from wp_options, merge with defaults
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
     * Current primary offer strategy
     */
    public static function primaryStrategy(): string
    {
        return (string) self::all()['primary_strategy'];
    }

    /**
     * Strict region mode?
     */
    public static function strictRegion(): bool
    {
        return (bool) self::all()['strict_region'];
    }

    /**
     * Currency mode (stub for future converter)
     */
    public static function currencyMode(): string
    {
        return (string) self::all()['currency_mode'];
    }

    /**
     * Retailer priority list as array
     *
     * @return string[]
     */
    public static function retailerPriority(): array
    {
        $raw = (string) self::all()['retailer_priority'];
        $parts = array_filter(array_map('trim', explode(',', $raw)));
        return array_map('strtolower', $parts);
    }

    /**
     * Update settings (validates scalars)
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
