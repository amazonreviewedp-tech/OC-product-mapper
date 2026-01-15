<?php

declare(strict_types=1);

namespace OCWM\ui\Renderer;

use OCWM\db\OffersDAO;
use OCWM\ui\support\PriceModel;
use OCWM\ui\support\CTAResolver;
use OCWM\ui\support\BadgeEngine;
use OCWM\ui\support\Disclosure;

final class PDPRenderer
{
    public function __construct(
        private OffersDAO $offers,
        private PriceModel $price,
        private CTAResolver $cta,
        private BadgeEngine $badge,
        private Disclosure $disclosure
    ) {}

    public function render(int $productId, array $opts = []): string
    {
        $region    = $opts['region']   ?? null;
        $currency  = $opts['currency'] ?? null;

        $rows = $this->offers->getProductOffers($productId, $region);
        if (!$rows) {
            return '<div class="ocwm-pdp"><div class="ocwm-no-offers">No offers available</div></div>';
        }

        $prices = array_column(array_filter($rows, fn($r) => $r['price'] !== null), 'price');
        $merchantCount = count($prices);

        $editorial = []; // admin-injected later
        $badges = $this->badge->computePdp($editorial, $prices, $merchantCount);

        $html  = '<div class="ocwm-pdp">';
        $html .= '<div class="ocwm-pdp-price">' . $this->price->pdpDisplay($prices, $currency) . '</div>';

        if ($badges) {
            $html .= '<div class="ocwm-pdp-badges">';
            foreach ($badges as $b) {
                $html .= '<span class="ocwm-badge">' . htmlspecialchars($b) . '</span>';
            }
            $html .= '</div>';
        }

        $html .= '<div class="ocwm-pdp-ctas">';
        foreach ($rows as $r) {
            $label = $this->cta->pdpLabel($r['merchant_name']);
            $html .= '<a class="ocwm-cta" href="' . esc_url($r['url']) . '" target="_blank" rel="nofollow">' .
                     htmlspecialchars($label) .
                     '</a>';
        }
        $html .= '</div>';

        $html .= '<div class="ocwm-pdp-disclosure">' .
                 htmlspecialchars($this->disclosure->get()) .
                 '</div>';

        $html .= '</div>';
        return $html;
    }

    public function render_buttons_only(int $productId, array $opts = []): string
    {
        $region = $opts['region'] ?? null;
        $rows = $this->offers->getProductOffers($productId, $region);
        if (!$rows) {
            return '<div class="ocwm-buttons"><div class="ocwm-no-offers">No offers available</div></div>';
        }

        $html = '<div class="ocwm-buttons">';
        foreach ($rows as $r) {
            $label = $this->cta->pdpLabel($r['merchant_name']);
            $html .= '<a class="ocwm-cta" href="' . esc_url($r['url']) . '" target="_blank" rel="nofollow">' .
                     htmlspecialchars($label) .
                     '</a>';
        }
        $html .= '</div>';
        return $html;
    }
}
