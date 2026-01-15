<?php

declare(strict_types=1);

namespace OCWM\Offer;

use OCWM\Registry\MarketMatrix;

/**
 * OfferBuilder
 *
 * Converts raw normalized provider output into Offer model instances
 * and enforces regional + country-level compatibility.
 *
 * Pipeline:
 *   raw ingest → ProviderMapper → OfferBuilder → OfferCollection
 *
 * Region filtering rules (strict mode):
 *   - canonical retailer must support detected country (MarketMatrix)
 *   - unsupported country offers are dropped
 *
 * Region filtering rules (relaxed mode):
 *   - keep offers with country match OR null country
 */
final class OfferBuilder
{
    /**
     * Build offers from normalized entries.
     *
     * @param array<int, array> $normalized
     * @param string $userCountry ISO2
     * @param bool $strict Whether to drop unsupported offers
     */
    public static function build(array $normalized, string $userCountry, bool $strict = true): OfferCollection
    {
        $built = [];

        foreach ($normalized as $n) {
            $canonical = strtolower($n['canonical']);
            $country   = $n['country'] !== null ? strtoupper($n['country']) : null;

            if ($strict) {
                // strict: retailer must explicitly support this country
                if ($country === null || !MarketMatrix::supportsCountry($canonical, $country)) {
                    continue;
                }
            } else {
                // relaxed: allow null country but still drop incompatible ones
                if ($country !== null && !MarketMatrix::supportsCountry($canonical, $country)) {
                    continue;
                }
            }

            $built[] = new Offer([
                'canonical' => $canonical,
                'store'     => $n['store']     ?? '',
                'country'   => $country,
                'price'     => $n['price']     ?? null,
                'currency'  => $n['currency']  ?? null,
                'url'       => $n['url']       ?? null,
                'gtin'      => $n['gtin']      ?? null,
                'sku'       => $n['sku']       ?? null,
                'asin'      => $n['asin']      ?? null,
                'raw'       => $n['raw']       ?? null,
            ]);
        }

        return new OfferCollection($built);
    }
}
