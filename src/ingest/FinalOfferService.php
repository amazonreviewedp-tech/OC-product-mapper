<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Ingest\OfferRouter;
use OCWM\Ingest\OfferStore;

/**
 * FinalOfferService
 *
 * Bridge layer between OfferStore and presentation layers.
 * Applies STRICT REGION filtering and ZERO-OFFERS behavior
 * via OfferRouter without modifying core ingest classes.
 *
 * Usage:
 *   $service = new FinalOfferService();
 *   $result = $service->getFilteredOffers($productId);
 *
 *   $result = [
 *       'offers'       => [...canonical offers...],
 *       'zero_message' => bool
 *   ];
 *
 * Responsibilities:
 *   - Load offers from OfferStore
 *   - Pass through OfferRouter->filter()
 *   - Return filtered offers + zero-message flag
 *
 * Assumptions:
 *   OfferStore returns canonical offers that include:
 *     - retailer_slug (string)
 *     - country       (ISO-2)
 *     - price         (float|null)
 *     - url           (string)
 */
final class FinalOfferService
{
    private OfferStore $offerStore;
    private OfferRouter $router;

    public function __construct()
    {
        $this->offerStore = new OfferStore();
        $this->router     = new OfferRouter();
    }

    /**
     * Retrieve filtered offers for a product ID.
     *
     * @param int|string $productId
     * @return array{offers:array, zero_message:bool}
     */
    public function getFilteredOffers(int|string $productId): array
    {
        // Load canonical offers from storage
        $offers = $this->offerStore->get($productId);

        if (!is_array($offers)) {
            return [
                'offers'       => [],
                'zero_message' => true
            ];
        }

        // Apply STRICT REGION filtering
        $result = $this->router->filter($offers);

        return $result;
    }

    /**
     * Expose router for optional app-level tuning
     *
     * Example:
     *   $service->router()->setZeroBehavior(0);
     */
    public function router(): OfferRouter
    {
        return $this->router;
    }
}
