<?php

declare(strict_types=1);

namespace OCWM\Offer;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * OfferCollection
 *
 * Immutable stateless collection wrapper for Offer objects.
 * Provides helpers for filtering, sorting, mapping, and searching.
 *
 * Does NOT mutate internal array — returns new instances for transforms.
 */
final class OfferCollection implements IteratorAggregate
{
    /** @var Offer[] */
    private array $items = [];

    /**
     * @param Offer[] $items
     */
    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            if ($item instanceof Offer) {
                $this->items[] = $item;
            }
        }
    }

    /**
     * Iterator
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    /**
     * Count items
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Return array copy
     *
     * @return Offer[]
     */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * Filter by callback
     *
     * @param callable $fn function(Offer): bool
     */
    public function filter(callable $fn): self
    {
        $filtered = array_filter($this->items, $fn);
        return new self(array_values($filtered));
    }

    /**
     * Map to new OfferCollection
     *
     * @param callable $fn function(Offer): Offer
     */
    public function map(callable $fn): self
    {
        $mapped = array_map($fn, $this->items);
        return new self($mapped);
    }

    /**
     * Sort by comparator
     *
     * @param callable $fn function(Offer $a, Offer $b): int
     */
    public function sort(callable $fn): self
    {
        $sorted = $this->items;
        usort($sorted, $fn);
        return new self($sorted);
    }

    /**
     * First item or null
     */
    public function first(): ?Offer
    {
        return $this->items[0] ?? null;
    }

    /**
     * Convert to basic array of canonical arrays for templating
     *
     * @return array<int,array>
     */
    public function toArray(): array
    {
        return array_map(function (Offer $o) {
            return [
                'canonical' => $o->canonical(),
                'store'     => $o->store(),
                'country'   => $o->country(),
                'price'     => $o->price(),
                'currency'  => $o->currency(),
                'url'       => $o->url(),
                'gtin'      => $o->gtin(),
                'sku'       => $o->sku(),
                'asin'      => $o->asin(),
            ];
        }, $this->items);
    }
}
