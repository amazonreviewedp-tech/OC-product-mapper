<?php

declare(strict_types=1);

namespace OCWM\UI\Renderer;

use OCWM\Core\Init;
use OCWM\Region\RegionManager;
use OCWM\Registry\RetailerRegistry;
use OCWM\Registry\ProviderRegistry;
use OCWM\UI\Support\OfferResolver;
use OCWM\UI\Support\PriceFormatter;
use OCWM\UI\Support\UrlBuilder;
use OCWM\UI\Support\ImageResolver;
use OCWM\UI\Support\RetailerLabel;
use WC_Product;

final class ArchiveRenderer
{
    private OfferResolver $offers;
    private PriceFormatter $price;
    private UrlBuilder $url;
    private ImageResolver $image;
    private RetailerLabel $label;

    public function __construct(
        private readonly Init $init,
        private readonly RegionManager $regionManager,
        private readonly RetailerRegistry $retailers,
        private readonly ProviderRegistry $providers
    ) {
        $this->offers = new OfferResolver($GLOBALS['ocwm_container']->get('offer.store'));
        $this->price = new PriceFormatter();
        $this->url = new UrlBuilder();
        $this->image = new ImageResolver();
        $this->label = new RetailerLabel();
    }

    /**
     * Render archive card for WooCommerce loop context.
     */
    public function render(int $postId): string
    {
        $product = wc_get_product($postId);
        if (!$product instanceof WC_Product) {
            return '<!-- OCWM ARCHIVE: invalid product -->';
        }

        $asin = $product->get_sku();
        if (!$asin) {
            return '<!-- OCWM ARCHIVE: no ASIN (SKU) -->';
        }

        $region = $this->regionManager->resolve($this->regionManager->detect());
        $tease = $this->offers->tease($asin, $region);

        $img = $this->image->resolve($tease['image'] ?? null, $postId);
        $pdpLink = $this->url->pdp($postId);

        $html = '<div class="ocwm-archive-card" data-asin="' . esc_attr($asin) . '" data-region="' . esc_attr($region) . '">';

        // Image
        if ($img) {
            $html .= '<a href="' . esc_url($pdpLink) . '" class="ocwm-archive-img"><img src="' . esc_url($img) . '" alt="" /></a>';
        }

        // Title
        $html .= '<div class="ocwm-archive-title"><a href="' . esc_url($pdpLink) . '">' . esc_html($product->get_title()) . '</a></div>';

        // Price tease
        if ($tease) {
            $formatted = $this->price->tease($tease['price'], $tease['currency']);
            if ($formatted) {
                $html .= '<div class="ocwm-archive-price">' . esc_html($formatted) . '</div>';
            }
        } else {
            $html .= '<div class="ocwm-archive-price ocwm-none">No live offers</div>';
        }

        // Primary CTA → PDP
        $html .= '<div class="ocwm-archive-cta">';
        $html .= '<a class="ocwm-btn-primary" href="' . esc_url($pdpLink) . '">View Details</a>';
        $html .= '</div>';

        $html .= '</div>';
        return $html;
    }
}
