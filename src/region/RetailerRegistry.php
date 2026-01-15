<?php

declare(strict_types=1);

namespace OCWM\Registry;

/**
 * RetailerRegistry
 *
 * Canonical retailer identity map.
 * Purpose:
 * - Normalize CE/AE/PA providers into unified retailer slugs.
 * - Used by OfferNormalizer, Diagnostics, PDP merge, Pricing merge.
 *
 * NOTES:
 * - Slugs must match ProviderRegistry + MarketMatrix + Region matrix.
 * - Redirect logic (e.g., amazon.com → amazon) handled upstream.
 */
final class RetailerRegistry
{
    /**
     * Returned format:
     * [
     *   'amazon'        => ['label' => 'Amazon'],
     *   'walmart'       => ['label' => 'Walmart'],
     *   ...
     * ]
     */
    public static function all(): array
    {
        return [

            // Global anchor retailers
            'amazon'        => ['label' => 'Amazon'],
            'ebay'          => ['label' => 'eBay'],
            'aliexpress'    => ['label' => 'AliExpress'],
            'googleShopping'=> ['label' => 'Google Shopping'],

            // North America
            'walmart'       => ['label' => 'Walmart'],
            'bestbuy'       => ['label' => 'Best Buy'],
            'newegg'        => ['label' => 'Newegg'],
            'target'        => ['label' => 'Target'],
            'bhphotovideo'  => ['label' => 'B&H Photo'],
            'microcenter'   => ['label' => 'Micro Center'],

            // Canada
            'bestbuy_ca'    => ['label' => 'Best Buy Canada'],
            'walmart_ca'    => ['label' => 'Walmart Canada'],

            // LATAM (CE/AE capable)
            'amazon_mx'     => ['label' => 'Amazon Mexico'],
            'walmart_mx'    => ['label' => 'Walmart Mexico'],
            'mercadolibre'  => ['label' => 'MercadoLibre'],

            // Europe / UK
            'amazon_uk'     => ['label' => 'Amazon UK'],
            'argos'         => ['label' => 'Argos'],
            'currys'        => ['label' => 'Currys'],
            'ao'            => ['label' => 'AO'],
            'johnlewis'     => ['label' => 'John Lewis'],
            'very'          => ['label' => 'Very'],
            'mediamarkt'    => ['label' => 'MediaMarkt'],
            'saturn'        => ['label' => 'Saturn'],
            'fnac'          => ['label' => 'FNAC'],
            'cdiscount'     => ['label' => 'Cdiscount'],
            'boulanger'     => ['label' => 'Boulanger'],
            'bol'           => ['label' => 'Bol.com'],
            'kieskeurig'    => ['label' => 'Kieskeurig'],

            // APAC
            'amazon_jp'     => ['label' => 'Amazon Japan'],
            'rakuten'       => ['label' => 'Rakuten'],
            'yahoo_jp'      => ['label' => 'Yahoo Shopping Japan'],
            'biccamera'     => ['label' => 'BIC Camera'],
            'yodobashi'     => ['label' => 'Yodobashi'],
            'gmarket'       => ['label' => 'Gmarket'],
            'flipkart'      => ['label' => 'Flipkart'],
            'paytm'         => ['label' => 'Paytm Mall'],
            'shopee'        => ['label' => 'Shopee'],
            'lazada'        => ['label' => 'Lazada'],
            'qoo10'         => ['label' => 'Qoo10'],
            'pbtech'        => ['label' => 'PB Tech'],
            'noel_leeming'  => ['label' => 'Noel Leeming'],

            // AU / NZ
            'amazon_au'     => ['label' => 'Amazon Australia'],
            'jbhifi'        => ['label' => 'JB Hi-Fi'],
            'thegoodguys'   => ['label' => 'The Good Guys'],
            'harveynorman'  => ['label' => 'Harvey Norman'],
            'officeworks'   => ['label' => 'Officeworks'],
            'binglee'       => ['label' => 'Bing Lee'],

            // MENA
            'amazon_ae'     => ['label' => 'Amazon UAE'],
            'noon'          => ['label' => 'Noon'],
            'sharafdg'      => ['label' => 'Sharaf DG'],
            'extra_ksa'     => ['label' => 'Extra Stores KSA'],
            'xcite'         => ['label' => 'Xcite'],

            // Africa
            'takealot'      => ['label' => 'Takealot'],
            'makro'         => ['label' => 'Makro'],
            'jumia'         => ['label' => 'Jumia'],

            // Network-level (only used in diagnostics)
            'awin'          => ['label' => 'Awin'],
            'impact'        => ['label' => 'Impact'],
            'cj'            => ['label' => 'CJ Affiliate'],
            'partnerize'    => ['label' => 'Partnerize'],
            'flexoffers'    => ['label' => 'FlexOffers'],
            'rakuten_aff'   => ['label' => 'Rakuten Affiliate'],
            'admitad'       => ['label' => 'Admitad'],
            'tradedoubler'  => ['label' => 'TradeDoubler'],
            'sovrn'         => ['label' => 'Sovrn Commerce'],
            'skimlinks'     => ['label' => 'Skimlinks'],
        ];
    }

    public static function exists(string $slug): bool
    {
        return isset(self::all()[$slug]);
    }

    public static function label(string $slug): string
    {
        return self::all()[$slug]['label'] ?? $slug;
    }
}
