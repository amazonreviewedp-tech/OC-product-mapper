<?php

declare(strict_types=1);

namespace OCWM\WordPress;

use OCWM\UI\Context;

if (!defined('ABSPATH')) {
    exit;
}

final class Shortcodes
{
    public static function init(): void
    {
        add_shortcode('ocwm_cheapest_price', [self::class, 'cheapestPrice']);
        add_shortcode('ocwm_retailer_buttons', [self::class, 'retailerButtons']);
    }

    public static function cheapestPrice($atts = []): string
    {
        $productId = get_the_ID();
        if (!$productId) {
            return '';
        }

        $entry = Context::cheapest($productId);
        if (!$entry || empty($entry['price']) || empty($entry['currency'])) {
            return '';
        }

        $price = esc_html($entry['price']);
        $cur   = esc_html($entry['currency']);

        return '<span class="ocwm-cheapest-shortcode">'.$cur.' '.$price.'</span>';
    }

    public static function retailerButtons($atts = []): string
    {
        $productId = get_the_ID();
        if (!$productId) {
            return '';
        }

        $offers = Context::offers($productId);
        if (empty($offers)) {
            return '';
        }

        $html = '<span class="ocwm-retailers-shortcode">';
        foreach ($offers as $offer) {
            $canonical = esc_html($offer['canonical'] ?? 'Retailer');
            $url       = esc_url($offer['url'] ?? '#');

            $html .= '<a href="'.$url.'" class="ocwm-btn-shortcode" target="_blank" rel="nofollow sponsored">'.$canonical.'</a>';
        }
        $html .= '</span>';

        return $html;
    }
}

Shortcodes::init();
