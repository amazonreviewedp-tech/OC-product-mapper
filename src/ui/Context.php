<?php

declare(strict_types=1);

namespace OCWM\UI;

use OCWM\Region\RegionResolver;
use OCWM\Ingest\ProviderMapper;
use OCWM\Ingest\RegionOfferFilter;
use OCWM\Ingest\OfferSelector;
use OCWM\Ingest\OfferFormatter;

final class Context
{
    /**
     * Return UI-ready formatted offers for a product ID.
     * This is the canonical UI entry.
     */
    public static function offers(int $productId): array
    {
        $raw = self::ingest($productId);
        if (empty($raw)) {
            return [];
        }

        $country = self::resolveCountry();

        $mapped   = ProviderMapper::mapCE($raw, $country); // extendable for PA/AE later
        $filtered = RegionOfferFilter::filter($mapped, $country);
        $selected = OfferSelector::select($filtered);
        $formatted = OfferFormatter::format($selected);

        return $formatted['alternates'];
    }

    /**
     * Cheapest/primary offer only → shortcodes, badges, listings.
     */
    public static function cheapest(int $productId): ?array
    {
        $raw = self::ingest($productId);
        if (empty($raw)) {
            return null;
        }

        $country = self::resolveCountry();

        $mapped   = ProviderMapper::mapCE($raw, $country);
        $filtered = RegionOfferFilter::filter($mapped, $country);
        $selected = OfferSelector::select($filtered);
        $formatted = OfferFormatter::format($selected);

        return $formatted['primary'];
    }

    /**
     * Placeholder for ingest layer.
     * TODO: Connect ContentEgg/AE/PA ingestion driver here.
     *
     * Expected format:
     * [
     *     [
     *         'store' => 'Shopee PH',
     *         'price' => 599,
     *         'currency' => 'PHP',
     *         'url' => 'https://...',
     *         ...
     *     ],
     *     ...
     * ]
     */
    private static function ingest(int $productId): array
    {
        // TODO: replace with actual driver read
        return [];
    }

    /**
     * Resolve user country for region filtering.
     * Strategy: GET override → fallback to US until geo implemented.
     */
    private static function resolveCountry(): string
    {
        if (!empty($_GET['cc'])) {
            return strtoupper($_GET['cc']);
        }

        // TODO: integrate GEOIP or WP settings
        return 'US';
    }
}
