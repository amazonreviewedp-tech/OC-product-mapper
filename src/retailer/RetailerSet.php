<?php

declare(strict_types=1);

namespace OCWM\retailer;

final class RetailerSet
{
    public static function all(): array
    {
        return [

            // ===== NORTH AMERICA =====

            'amazon_us' => [
                'label'     => 'Amazon US',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'walmart' => [
                'label'     => 'Walmart',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'walmart',
                'affiliate' => true
            ],

            'bestbuy' => [
                'label'     => 'Best Buy',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'bestbuy',
                'affiliate' => true
            ],

            'target' => [
                'label'     => 'Target',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'target',
                'affiliate' => true
            ],

            'newegg_us' => [
                'label'     => 'Newegg US',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'newegg',
                'affiliate' => true
            ],

            'bhphotovideo' => [
                'label'     => 'B&H Photo Video',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'bhphotovideo',
                'affiliate' => true
            ],

            'adorama' => [
                'label'     => 'Adorama',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'adorama',
                'affiliate' => true
            ],

            'microcenter' => [
                'label'     => 'Micro Center',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'microcenter',
                'affiliate' => false
            ],

            'costco_us' => [
                'label'     => 'Costco US',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'costco',
                'affiliate' => false
            ],

            'samsclub' => [
                'label'     => 'Sam’s Club',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'samsclub',
                'affiliate' => false
            ],

            'homedepot' => [
                'label'     => 'Home Depot',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'homedepot',
                'affiliate' => true
            ],

            'lowes' => [
                'label'     => 'Lowe’s',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'lowes',
                'affiliate' => true
            ],

            'staples_us' => [
                'label'     => 'Staples US',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'staples',
                'affiliate' => true
            ],

            'officedepot' => [
                'label'     => 'Office Depot',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'officedepot',
                'affiliate' => true
            ],

            'bh' => [
                'label'     => 'B&H',
                'currency'  => 'USD',
                'regions'   => ['US'],
                'svg'       => 'bh',
                'affiliate' => true
            ],

            'amazon_ca' => [
                'label'     => 'Amazon CA',
                'currency'  => 'CAD',
                'regions'   => ['CA'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'bestbuy_ca' => [
                'label'     => 'Best Buy Canada',
                'currency'  => 'CAD',
                'regions'   => ['CA'],
                'svg'       => 'bestbuy',
                'affiliate' => true
            ],

            'canadacomputers' => [
                'label'     => 'Canada Computers',
                'currency'  => 'CAD',
                'regions'   => ['CA'],
                'svg'       => 'canadacomputers',
                'affiliate' => false
            ],

            'visions' => [
                'label'     => 'Visions Electronics',
                'currency'  => 'CAD',
                'regions'   => ['CA'],
                'svg'       => 'visions',
                'affiliate' => true
            ],

            'memoryexpress' => [
                'label'     => 'Memory Express',
                'currency'  => 'CAD',
                'regions'   => ['CA'],
                'svg'       => 'memoryexpress',
                'affiliate' => true
            ],

            'walmart_ca' => [
                'label'     => 'Walmart Canada',
                'currency'  => 'CAD',
                'regions'   => ['CA'],
                'svg'       => 'walmart',
                'affiliate' => true
            ],

            'argos_mexico' => [
                'label'     => 'Argos Mexico',
                'currency'  => 'MXN',
                'regions'   => ['MX'],
                'svg'       => 'argos',
                'affiliate' => false
            ],

            'amazon_mx' => [
                'label'     => 'Amazon Mexico',
                'currency'  => 'MXN',
                'regions'   => ['MX'],
                'svg'       => 'amazon',
                'affiliate' => true
            ]
            // ===== EUROPE =====

            'amazon_uk' => [
                'label'     => 'Amazon UK',
                'currency'  => 'GBP',
                'regions'   => ['UK'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'currys' => [
                'label'     => 'Currys',
                'currency'  => 'GBP',
                'regions'   => ['UK'],
                'svg'       => 'currys',
                'affiliate' => true
            ],

            'argos_uk' => [
                'label'     => 'Argos UK',
                'currency'  => 'GBP',
                'regions'   => ['UK'],
                'svg'       => 'argos',
                'affiliate' => false
            ],

            'scan_uk' => [
                'label'     => 'Scan UK',
                'currency'  => 'GBP',
                'regions'   => ['UK'],
                'svg'       => 'scan',
                'affiliate' => true
            ],

            'overclockers_uk' => [
                'label'     => 'Overclockers UK',
                'currency'  => 'GBP',
                'regions'   => ['UK'],
                'svg'       => 'overclockers',
                'affiliate' => true
            ],

            'amazon_de' => [
                'label'     => 'Amazon Germany',
                'currency'  => 'EUR',
                'regions'   => ['DE'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'mediamarkt' => [
                'label'     => 'MediaMarkt',
                'currency'  => 'EUR',
                'regions'   => ['DE','AT','ES'],
                'svg'       => 'mediamarkt',
                'affiliate' => true
            ],

            'saturn' => [
                'label'     => 'Saturn',
                'currency'  => 'EUR',
                'regions'   => ['DE'],
                'svg'       => 'saturn',
                'affiliate' => true
            ],

            'notebooksbilliger' => [
                'label'     => 'Notebooksbilliger',
                'currency'  => 'EUR',
                'regions'   => ['DE'],
                'svg'       => 'notebooksbilliger',
                'affiliate' => true
            ],

            'cyberport' => [
                'label'     => 'Cyberport',
                'currency'  => 'EUR',
                'regions'   => ['DE'],
                'svg'       => 'cyberport',
                'affiliate' => true
            ],

            'mindfactory' => [
                'label'     => 'Mindfactory',
                'currency'  => 'EUR',
                'regions'   => ['DE'],
                'svg'       => 'mindfactory',
                'affiliate' => false
            ],

            'amazon_fr' => [
                'label'     => 'Amazon France',
                'currency'  => 'EUR',
                'regions'   => ['FR'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'fnac' => [
                'label'     => 'FNAC',
                'currency'  => 'EUR',
                'regions'   => ['FR'],
                'svg'       => 'fnac',
                'affiliate' => true
            ],

            'boulanger' => [
                'label'     => 'Boulanger',
                'currency'  => 'EUR',
                'regions'   => ['FR'],
                'svg'       => 'boulanger',
                'affiliate' => true
            ],

            'darty' => [
                'label'     => 'Darty',
                'currency'  => 'EUR',
                'regions'   => ['FR'],
                'svg'       => 'darty',
                'affiliate' => true
            ],

            'amazon_it' => [
                'label'     => 'Amazon Italy',
                'currency'  => 'EUR',
                'regions'   => ['IT'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'euronics_it' => [
                'label'     => 'Euronics Italy',
                'currency'  => 'EUR',
                'regions'   => ['IT'],
                'svg'       => 'euronics',
                'affiliate' => true
            ],

            'amazon_es' => [
                'label'     => 'Amazon Spain',
                'currency'  => 'EUR',
                'regions'   => ['ES'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'pccomponentes' => [
                'label'     => 'PcComponentes',
                'currency'  => 'EUR',
                'regions'   => ['ES'],
                'svg'       => 'pccomponentes',
                'affiliate' => true
            ],

            'amazon_nl' => [
                'label'     => 'Amazon Netherlands',
                'currency'  => 'EUR',
                'regions'   => ['NL'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'coolblue' => [
                'label'     => 'Coolblue',
                'currency'  => 'EUR',
                'regions'   => ['NL','BE'],
                'svg'       => 'coolblue',
                'affiliate' => true
            ],

            'amazon_se' => [
                'label'     => 'Amazon Sweden',
                'currency'  => 'SEK',
                'regions'   => ['SE'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'elkjop' => [
                'label'     => 'Elkjøp',
                'currency'  => 'NOK',
                'regions'   => ['NO'],
                'svg'       => 'elkjop',
                'affiliate' => true
            ],

            'power_dk' => [
                'label'     => 'Power DK',
                'currency'  => 'DKK',
                'regions'   => ['DK'],
                'svg'       => 'power',
                'affiliate' => true
            ],

            'verkkokauppa' => [
                'label'     => 'Verkkokauppa',
                'currency'  => 'EUR',
                'regions'   => ['FI'],
                'svg'       => 'verkkokauppa',
                'affiliate' => true
            ],
            // ===== LATAM =====

            'amazon_br' => [
                'label'     => 'Amazon Brazil',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'magazineluiza' => [
                'label'     => 'Magazine Luiza',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'magazineluiza',
                'affiliate' => true
            ],

            'submarino' => [
                'label'     => 'Submarino',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'submarino',
                'affiliate' => true
            ],

            'americanas' => [
                'label'     => 'Americanas',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'americanas',
                'affiliate' => true
            ],

            'casasbahia' => [
                'label'     => 'Casas Bahia',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'casasbahia',
                'affiliate' => true
            ],

            'fastshop' => [
                'label'     => 'Fast Shop',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'fastshop',
                'affiliate' => true
            ],

            'extra_br' => [
                'label'     => 'Extra',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'extra',
                'affiliate' => false
            ],

            'mercadolibre_ar' => [
                'label'     => 'Mercado Libre Argentina',
                'currency'  => 'ARS',
                'regions'   => ['AR'],
                'svg'       => 'mercadolibre',
                'affiliate' => true
            ],

            'mercadolibre_br' => [
                'label'     => 'Mercado Livre Brazil',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'mercadolibre',
                'affiliate' => true
            ],

            'mercadolibre_cl' => [
                'label'     => 'Mercado Libre Chile',
                'currency'  => 'CLP',
                'regions'   => ['CL'],
                'svg'       => 'mercadolibre',
                'affiliate' => true
            ],

            'mercadolibre_co' => [
                'label'     => 'Mercado Libre Colombia',
                'currency'  => 'COP',
                'regions'   => ['CO'],
                'svg'       => 'mercadolibre',
                'affiliate' => true
            ],

            'mercadolibre_pe' => [
                'label'     => 'Mercado Libre Peru',
                'currency'  => 'PEN',
                'regions'   => ['PE'],
                'svg'       => 'mercadolibre',
                'affiliate' => true
            ],

            'mercadolibre_mx' => [
                'label'     => 'Mercado Libre Mexico',
                'currency'  => 'MXN',
                'regions'   => ['MX'],
                'svg'       => 'mercadolibre',
                'affiliate' => true
            ],

            'linio_co' => [
                'label'     => 'Linio Colombia',
                'currency'  => 'COP',
                'regions'   => ['CO'],
                'svg'       => 'linio',
                'affiliate' => true
            ],

            'linio_pe' => [
                'label'     => 'Linio Peru',
                'currency'  => 'PEN',
                'regions'   => ['PE'],
                'svg'       => 'linio',
                'affiliate' => true
            ],

            'linio_cl' => [
                'label'     => 'Linio Chile',
                'currency'  => 'CLP',
                'regions'   => ['CL'],
                'svg'       => 'linio',
                'affiliate' => true
            ],

            'dafiti_br' => [
                'label'     => 'Dafiti Brazil',
                'currency'  => 'BRL',
                'regions'   => ['BR'],
                'svg'       => 'dafiti',
                'affiliate' => true
            ],

            'falabella_cl' => [
                'label'     => 'Falabella Chile',
                'currency'  => 'CLP',
            'regions'   => ['CL'],
                'svg'       => 'falabella',
                'affiliate' => true
            ],

            'falabella_pe' => [
                'label'     => 'Falabella Peru',
                'currency'  => 'PEN',
                'regions'   => ['PE'],
                'svg'       => 'falabella',
                'affiliate' => true
            ],

            'falabella_co' => [
                'label'     => 'Falabella Colombia',
                'currency'  => 'COP',
                'regions'   => ['CO'],
                'svg'       => 'falabella',
                'affiliate' => true
            ],
            // ===== APAC =====

            // Japan
            'amazon_jp' => [
                'label'     => 'Amazon Japan',
                'currency'  => 'JPY',
                'regions'   => ['JP'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'rakuten_jp' => [
                'label'     => 'Rakuten Japan',
                'currency'  => 'JPY',
                'regions'   => ['JP'],
                'svg'       => 'rakuten',
                'affiliate' => true
            ],

            'yahoo_shopping_jp' => [
                'label'     => 'Yahoo! Shopping Japan',
                'currency'  => 'JPY',
                'regions'   => ['JP'],
                'svg'       => 'yahoojp',
                'affiliate' => true
            ],

            'biccamera' => [
                'label'     => 'Bic Camera',
                'currency'  => 'JPY',
                'regions'   => ['JP'],
                'svg'       => 'biccamera',
                'affiliate' => true
            ],

            'yodobashi' => [
                'label'     => 'Yodobashi',
                'currency'  => 'JPY',
                'regions'   => ['JP'],
                'svg'       => 'yodobashi',
                'affiliate' => true
            ],

            // South Korea
            'gmarket' => [
                'label'     => 'Gmarket Korea',
                'currency'  => 'KRW',
                'regions'   => ['KR'],
                'svg'       => 'gmarket',
                'affiliate' => true
            ],

            'coupang' => [
                'label'     => 'Coupang',
                'currency'  => 'KRW',
                'regions'   => ['KR'],
                'svg'       => 'coupang',
                'affiliate' => true
            ],

            '11st' => [
                'label'     => '11st',
                'currency'  => 'KRW',
                'regions'   => ['KR'],
                'svg'       => '11st',
                'affiliate' => true
            ],

            // China
            'alibaba' => [
                'label'     => 'Alibaba',
                'currency'  => 'CNY',
                'regions'   => ['CN'],
                'svg'       => 'alibaba',
                'affiliate' => true
            ],

            'tmall' => [
                'label'     => 'Tmall',
                'currency'  => 'CNY',
                'regions'   => ['CN'],
                'svg'       => 'tmall',
                'affiliate' => true
            ],

            'jd' => [
                'label'     => 'JD.com',
                'currency'  => 'CNY',
                'regions'   => ['CN'],
                'svg'       => 'jd',
                'affiliate' => true
            ],

            // Southeast Asia (Lazada + Shopee + others)

            'lazada_sg' => [
                'label'     => 'Lazada Singapore',
                'currency'  => 'SGD',
                'regions'   => ['SG'],
                'svg'       => 'lazada',
                'affiliate' => true
            ],

            'lazada_my' => [
                'label'     => 'Lazada Malaysia',
                'currency'  => 'MYR',
                'regions'   => ['MY'],
                'svg'       => 'lazada',
                'affiliate' => true
            ],

            'lazada_th' => [
                'label'     => 'Lazada Thailand',
                'currency'  => 'THB',
                'regions'   => ['TH'],
                'svg'       => 'lazada',
                'affiliate' => true
            ],

            'lazada_id' => [
                'label'     => 'Lazada Indonesia',
                'currency'  => 'IDR',
                'regions'   => ['ID'],
                'svg'       => 'lazada',
                'affiliate' => true
            ],

            'shopee_sg' => [
                'label'     => 'Shopee Singapore',
                'currency'  => 'SGD',
                'regions'   => ['SG'],
                'svg'       => 'shopee',
                'affiliate' => true
            ],

            'shopee_my' => [
                'label'     => 'Shopee Malaysia',
                'currency'  => 'MYR',
                'regions'   => ['MY'],
                'svg'       => 'shopee',
                'affiliate' => true
            ],

            'shopee_th' => [
                'label'     => 'Shopee Thailand',
                'currency'  => 'THB',
                'regions'   => ['TH'],
                'svg'       => 'shopee',
                'affiliate' => true
            ],

            'shopee_id' => [
                'label'     => 'Shopee Indonesia',
                'currency'  => 'IDR',
                'regions'   => ['ID'],
                'svg'       => 'shopee',
                'affiliate' => true
            ],

            'shopee_vn' => [
                'label'     => 'Shopee Vietnam',
                'currency'  => 'VND',
                'regions'   => ['VN'],
                'svg'       => 'shopee',
                'affiliate' => true
            ],

            'tokopedia' => [
                'label'     => 'Tokopedia',
                'currency'  => 'IDR',
                'regions'   => ['ID'],
                'svg'       => 'tokopedia',
                'affiliate' => true
            ],

            'bukalapak' => [
                'label'     => 'Bukalapak',
                'currency'  => 'IDR',
                'regions'   => ['ID'],
                'svg'       => 'bukalapak',
                'affiliate' => true
            ],

            // Oceania
            'kogan' => [
                'label'     => 'Kogan',
                'currency'  => 'AUD',
                'regions'   => ['AU'],
                'svg'       => 'kogan',
                'affiliate' => true
            ],

            'catch_au' => [
                'label'     => 'Catch',
                'currency'  => 'AUD',
                'regions'   => ['AU'],
                'svg'       => 'catch',
                'affiliate' => true
            ],

            'thewarehouse_nz' => [
                'label'     => 'The Warehouse',
                'currency'  => 'NZD',
                'regions'   => ['NZ'],
                'svg'       => 'thewarehouse',
                'affiliate' => true
            ],
            // ===== MENA =====

            'amazon_ae' => [
                'label'     => 'Amazon UAE',
                'currency'  => 'AED',
                'regions'   => ['AE'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'amazon_sa' => [
                'label'     => 'Amazon Saudi Arabia',
                'currency'  => 'SAR',
                'regions'   => ['SA'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'amazon_eg' => [
                'label'     => 'Amazon Egypt',
                'currency'  => 'EGP',
                'regions'   => ['EG'],
                'svg'       => 'amazon',
                'affiliate' => true
            ],

            'noon_ae' => [
                'label'     => 'Noon UAE',
                'currency'  => 'AED',
                'regions'   => ['AE'],
                'svg'       => 'noon',
                'affiliate' => true
            ],

            'noon_sa' => [
                'label'     => 'Noon Saudi Arabia',
                'currency'  => 'SAR',
                'regions'   => ['SA'],
                'svg'       => 'noon',
                'affiliate' => true
            ],

            'noon_eg' => [
                'label'     => 'Noon Egypt',
                'currency'  => 'EGP',
                'regions'   => ['EG'],
                'svg'       => 'noon',
                'affiliate' => true
            ],

            'extra_sa' => [
                'label'     => 'Extra Saudi Arabia',
                'currency'  => 'SAR',
                'regions'   => ['SA'],
                'svg'       => 'extra',
                'affiliate' => true
            ],

            'jarir' => [
                'label'     => 'Jarir Bookstore',
                'currency'  => 'SAR',
                'regions'   => ['SA'],
                'svg'       => 'jarir',
                'affiliate' => true
            ],

            'carrefour_ae' => [
                'label'     => 'Carrefour UAE',
                'currency'  => 'AED',
                'regions'   => ['AE'],
                'svg'       => 'carrefour',
                'affiliate' => true
            ],

            'carrefour_sa' => [
                'label'     => 'Carrefour Saudi Arabia',
                'currency'  => 'SAR',
                'regions'   => ['SA'],
                'svg'       => 'carrefour',
                'affiliate' => true
            ],

            'carrefour_eg' => [
                'label'     => 'Carrefour Egypt',
                'currency'  => 'EGP',
                'regions'   => ['EG'],
                'svg'       => 'carrefour',
                'affiliate' => true
            ],

            'lulu_ae' => [
                'label'     => 'LuLu Hypermarket UAE',
                'currency'  => 'AED',
                'regions'   => ['AE'],
                'svg'       => 'lulu',
                'affiliate' => true
            ],

            'lulu_sa' => [
                'label'     => 'LuLu Hypermarket Saudi Arabia',
                'currency'  => 'SAR',
                'regions'   => ['SA'],
                'svg'       => 'lulu',
                'affiliate' => true
            ],

            'awok' => [
                'label'     => 'Awok UAE',
                'currency'  => 'AED',
                'regions'   => ['AE'],
                'svg'       => 'awok',
                'affiliate' => false
            ],

            'lets_tango' => [
                'label'     => 'LetsTango UAE',
                'currency'  => 'AED',
                'regions'   => ['AE'],
                'svg'       => 'letstango',
                'affiliate' => true
            ],

            'x_cite_kuwait' => [
                'label'     => 'X-cite Kuwait',
                'currency'  => 'KWD',
                'regions'   => ['KW'],
                'svg'       => 'xcite',
                'affiliate' => true
            ],

            'jazp_ae' => [
                'label'     => 'Jazp UAE',
                'currency'  => 'AED',
                'regions'   => ['AE'],
                'svg'       => 'jazp',
                'affiliate' => true
            ]
                        // ===== AFRICA =====

            'takealot' => [
                'label'     => 'Takealot',
                'currency'  => 'ZAR',
                'regions'   => ['ZA'],
                'svg'       => 'takealot',
                'affiliate' => true
            ],

            'loot' => [
                'label'     => 'Loot',
                'currency'  => 'ZAR',
                'regions'   => ['ZA'],
                'svg'       => 'loot',
                'affiliate' => true
            ],

            'makro_za' => [
                'label'     => 'Makro South Africa',
                'currency'  => 'ZAR',
                'regions'   => ['ZA'],
                'svg'       => 'makro',
                'affiliate' => true
            ],

            'game_za' => [
                'label'     => 'Game South Africa',
                'currency'  => 'ZAR',
                'regions'   => ['ZA'],
                'svg'       => 'game',
                'affiliate' => true
            ]

];