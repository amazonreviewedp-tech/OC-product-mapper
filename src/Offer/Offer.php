<?php

declare(strict_types=1);

namespace OCWM\Offer;

/**
 * Offer
 *
 * Immutable domain model representing a single normalized offer
 * after mapping + region filtering. Safe for use in UI context.
 *
 * All fields normalized into consistent shape.
 */
final class Offer
{
    private string $canonical;
    private string $store;
    private ?string $country;
    private ?float $price;
    private ?string $currency;
    private ?string $url;
    private ?string $gtin;
    private ?string $sku;
    private ?string $asin;
    private mixed $raw;

    /**
     * @param array{
     *   canonical:string,
     *   store:string,
     *   country:?string,
     *   price:?float,
     *   currency:?string,
     *   url:?string,
     *   gtin:?string,
     *   sku:?string,
     *   asin:?string,
     *   raw:mixed
     * } $data
     */
    public function __construct(array $data)
    {
        $this->canonical = (string) $data['canonical'];
        $this->store     = (string) $data['store'];
        $this->country   = $data['country']   ?? null;
        $this->price     = isset($data['price']) ? (float) $data['price'] : null;
        $this->currency  = $data['currency']  ?? null;
        $this->url       = $data['url']       ?? null;
        $this->gtin      = $data['gtin']      ?? null;
        $this->sku       = $data['sku']       ?? null;
        $this->asin      = $data['asin']      ?? null;
        $this->raw       = $data['raw']       ?? null;
    }

    public function canonical(): string
    {
        return $this->canonical;
    }

    public function store(): string
    {
        return $this->store;
    }

    public function country(): ?string
    {
        return $this->country;
    }

    public function price(): ?float
    {
        return $this->price;
    }

    public function currency(): ?string
    {
        return $this->currency;
    }

    public function url(): ?string
    {
        return $this->url;
    }

    public function gtin(): ?string
    {
        return $this->gtin;
    }

    public function sku(): ?string
    {
        return $this->sku;
    }

    public function asin(): ?string
    {
        return $this->asin;
    }

    public function raw(): mixed
    {
        return $this->raw;
    }
}
