<?php

declare(strict_types=1);

namespace OCWM\UI;

use OCWM\Offer\Offer;

/**
 * OfferDTO
 *
 * Read-only projection of Offer model for UI template consumption.
 * Strips internal domain details and ensures string-safe formatting.
 *
 * DTO fields are strictly scalar or null for safe rendering.
 */
final class OfferDTO
{
    public string $canonical;
    public string $store;
    public ?string $country;
    public ?float $price;
    public ?string $currency;
    public ?string $url;

    public function __construct(Offer $offer)
    {
        $this->canonical = (string) $offer->canonical();
        $this->store     = (string) $offer->store();
        $this->country   = $offer->country();
        $this->price     = $offer->price();
        $this->currency  = $offer->currency();
        $this->url       = $offer->url();
    }

    /**
     * Export as array for Twig, Blade, Elementor, etc.
     *
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'canonical' => $this->canonical,
            'store'     => $this->store,
            'country'   => $this->country,
            'price'     => $this->price,
            'currency'  => $this->currency,
            'url'       => $this->url,
        ];
    }
}
