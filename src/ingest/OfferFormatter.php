<?php

declare(strict_types=1);

namespace OCWM\Ingest;

/**
 * OfferFormatter
 *
 * Converts canonical selector output into a UI-ready payload.
 *
 * Input format (from OfferSelector::select):
 * [
 *     'primary'   => array|null,
 *     'alternate' => array<int, array>
 * ]
 *
 * Output format (UI/UI API friendly):
 * [
 *     'primary' => [
 *         'retailer' => string|null,
 *         'price'    => float|null,
 *         'currency' => string|null,
 *         'url'      => string|null,
 *         'raw'      => array|null
 *     ],
 *     'alternates' => [
 *         [
 *             'retailer' => string,
 *             'price'    => float|null,
 *             'currency' => string|null,
 *             'url'      => string|null,
 *             'raw'      => array
 *         ],
 *         ...
 *     ]
 * ]
 */
final class OfferFormatter
{
    public static function format(array $selected): array
    {
        $primary   = $selected['primary']   ?? null;
        $alternate = $selected['alternate'] ?? [];

        return [
            'primary' => self::formatOne($primary),
            'alternates' => array_map(
                fn($a) => self::formatOne($a),
                $alternate
            )
        ];
    }

    private static function formatOne(?array $offer): array
    {
        if ($offer === null) {
            return [
                'retailer' => null,
                'price'    => null,
                'currency' => null,
                'url'      => null,
                'raw'      => null
            ];
        }

        return [
            'retailer' => $offer['canonical'] ?? null,
            'price'    => isset($offer['price']) && is_numeric($offer['price'])
                ? (float)$offer['price']
                : null,
            'currency' => $offer['currency'] ?? null,
            'url'      => $offer['url']      ?? null,
            'raw'      => $offer
        ];
    }
}
