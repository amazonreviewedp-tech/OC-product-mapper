<?php

declare(strict_types=1);

namespace OCWM\Registry;

use OCWM\Retailer\RetailerSet;

/**
 * RegionRetailerMatrix
 * Maps REGION → RETAILERS[]
 *
 * Purpose:
 *  - IngestManager: discover which retailers to query for a region
 *  - PDP/Archive: ensure UI shows only valid merchants per active region
 *  - Avoid scanning every retailer for every product
 *
 * Data Source:
 *  - RetailerSet maintains currency + svg + affiliate flags
 *  - RegionRetailerMatrix only defines availability
 *
 * Rules:
 *  - Retailer may appear in multiple regions (Amazon, MercadoLibre, Lazada, etc.)
 *  - No cross-currency issues because CURRENCY_MODE=SINGLE enforced per RetailerSet
 */
final class RegionRetailerMatrix
{
    /**
     * REGION → RETAILER KEYS
     */
    public static function map(): array
    {
        return [
            // NA
            'US' => [
                'amazon_us','walmart','bestbuy','target','newegg','bhphotovideo','ebay_us','google_shopping_us'
            ],
            'CA' => [
                'amazon_ca','ebay_ca'
            ],
            'MX' => [
                'amazon_mx','mercadolibre_mx','walmart_mx'
            ],

            // LATAM
            'BR' => [
                'amazon_br','americanas','submarino','casasbahia','magazineluiza','fastshop','mercadolibre_br','dafiti_br'
            ],
            'AR' => [
                'mercadolibre_ar'
            ],
            'CL' => [
                'mercadolibre_cl','falabella_cl','linio_cl'
            ],
            'CO' => [
                'mercadolibre_co','linio_co','falabella_co'
            ],
            'PE' => [
                'mercadolibre_pe','linio_pe','falabella_pe'
            ],

            // EU
            'UK' => [
                'amazon_uk','currys','argos','johnlewis','very','ebay_uk'
            ],
            'DE' => [
                'amazon_de','mediamarkt_de','saturn_de','zalando_de','ebay_de'
            ],
            'FR' => [
                'amazon_fr','fnac','darty','cdiscount','boulanger','ebay_fr'
            ],
            'IT' => [
                'amazon_it','monclick_it','eprice_it','ebay_it'
            ],
            'ES' => [
                'amazon_es','pccomponentes','fnac_es','mediamarkt_es','ebay_es'
            ],
            'NL' => [
                'amazon_nl','bol'
            ],
            'SE' => [
                'elgiganten','komplett_se'
            ],
            'PL' => [
                'allegro'
            ],
            'NO' => [
                'komplett_no','elkjop'
            ],
            'FI' => [
                'verkkokauppa'
            ],

            // APAC
            'JP' => [
                'amazon_jp','rakuten_jp','yahoo_shopping_jp','biccamera','yodobashi'
            ],
            'KR' => [
                'gmarket','coupang','11st'
            ],
            'CN' => [
                'alibaba','tmall','jd'
            ],
            'SG' => [
                'lazada_sg','shopee_sg'
            ],
            'MY' => [
                'lazada_my','shopee_my'
            ],
            'TH' => [
                'lazada_th','shopee_th'
            ],
            'ID' => [
                'lazada_id','shopee_id','tokopedia','bukalapak'
            ],
            'VN' => [
                'shopee_vn'
            ],
            'IN' => [
                'amazon_in','flipkart'
            ],
            'PH' => [
                'lazada_ph','shopee_ph'
            ],
            'AU' => [
                'amazon_au','kogan','catch_au'
            ],
            'NZ' => [
                'thewarehouse_nz'
            ],

            // MENA
            'AE' => [
                'amazon_ae','noon_ae','carrefour_ae','lulu_ae','jazp_ae'
            ],
            'SA' => [
                'amazon_sa','noon_sa','extra_sa','jarir','carrefour_sa','lulu_sa'
            ],
            'EG' => [
                'amazon_eg','noon_eg','carrefour_eg'
            ],
            'KW' => [
                'x_cite_kuwait'
            ],

            // AFRICA
            'ZA' => [
                'takealot','loot','makro_za','game_za'
            ]
        ];
    }

    /**
     * Returns retailer keys for a region
     */
    public static function forRegion(string $region): array
    {
        $region = strtoupper($region);
        $map = self::map();
        return $map[$region] ?? [];
    }
}
