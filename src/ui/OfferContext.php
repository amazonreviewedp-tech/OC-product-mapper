<?php

declare(strict_types=1);

namespace OCWM\UI;

use OCWM\Offer\OfferCollection;
use OCWM\Offer\Offer;

/**
 * OfferContext
 *
 * High-level view model for templates, Elementor widgets,
 * ShopEngine product cards, and PDP price-compare sections.
 *
 * Responsibilities:
 *  - compute price range (min/max)
 *  - expose cheapest offer
 *  - expose full DTO list
 *  - provide safe scalar accessors
 */
final class OfferContext
{
    private OfferCollection $offers;
    private ?Offer $cheapest;
    private array $range;

    public function __construct(OfferCollection $offers)
    {
        $this->offers = $offers;

        // Cheapest (appears first in sorted list)
        $this->cheapest = $offers->first();

        // Min/max/count
        $this->range = OfferRangeCalculator::compute($offers);
    }

    /**
     * Cheapest offer DTO or null
     */
    public function getCheapest(): ?OfferDTO
    {
        if (!$this->cheapest) {
            return null;
        }

        return new OfferDTO($this->cheapest);
    }

    /**
     * Full list of DTOs
     *
     * @return OfferDTO[]
     */
    public function getAll(): array
    {
        $out = [];
        foreach ($this->offers as $o) {
            $out[] = new OfferDTO($o);
        }
        return $out;
    }

    /**
     * Price Range (min/max) scalar accessors
     */
    public function getMin(): ?float
    {
        return $this->range['min'];
    }

    public function getMax(): ?float
    {
        return $this->range['max'];
    }

    public function getCurrency(): ?string
    {
        return $this->range['currency'];
    }

    public function getCount(): int
    {
        return $this->range['count'];
    }

    /**
     * Utility for Elementor / Blocks / Templates
     * Output example:
     * [
     *   'min' => 199.99,
     *   'max' => 349.99,
     *   'currency' => 'USD',
     *   'count' => 7
     * ]
     */
    public function toArray(): array
    {
        return [
            'min'      => $this->getMin(),
            'max'      => $this->getMax(),
            'currency' => $this->getCurrency(),
            'count'    => $this->getCount(),
        ];
    }
}
