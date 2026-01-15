<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

final class RetailerLabel
{
    /**
     * Human readable label for retailer badge/buttons
     */
    public function label(string $id): string
    {
        return match ($id) {
            'amazon'    => 'Amazon',
            'bestbuy'   => 'Best Buy',
            'walmart'   => 'Walmart',
            'ebay'      => 'eBay',
            'aliexpress'=> 'AliExpress',
            'newegg'    => 'Newegg',
            'apple'     => 'Apple Store',
            default     => ucfirst($id),
        };
    }
}
