<?php

declare(strict_types=1);

namespace OCWM\UI\Elementor;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use OCWM\UI\Context;

if (!defined('ABSPATH')) {
    exit;
}

final class OfferWidget extends Widget_Base
{
    public function get_name()
    {
        return 'ocwm_offer_widget';
    }

    public function get_title()
    {
        return 'OCWM Offer Widget';
    }

    public function get_icon()
    {
        return 'eicon-price-table';
    }

    public function get_categories()
    {
        return ['ocwm'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => 'Offer Options',
            ]
        );

        $this->add_control(
            'show_retailers',
            [
                'label' => 'Show Retailer Buttons',
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $productId = get_the_ID();
        if (!$productId) {
            return;
        }

        $cheapest = Context::cheapest($productId);
        $offers   = Context::offers($productId);

        echo '<div class="ocwm-offers" data-product-id="'.esc_attr($productId).'">';

        // Cheapest price
        if ($cheapest && isset($cheapest['price'], $cheapest['currency'])) {
            $price = esc_html($cheapest['price']);
            $cur   = esc_html($cheapest['currency']);

            echo '<div class="ocwm-cheapest">';
            echo '<span class="ocwm-cheapest-price">'.$cur.' '.$price.'</span>';
            echo '</div>';
        }

        // Retailer buttons
        $settings = $this->get_settings_for_display();
        if (!empty($settings['show_retailers']) && !empty($offers)) {
            echo '<div class="ocwm-retailers">';
            foreach ($offers as $offer) {
                $canonical = esc_html($offer['canonical'] ?? 'Retailer');
                $url       = esc_url($offer['url'] ?? '#');

                echo '<a href="'.$url.'" class="ocwm-retailer-btn" target="_blank" rel="nofollow sponsored">'
                    .$canonical.'</a>';
            }
            echo '</div>';
        }

        echo '</div>';
    }
}
