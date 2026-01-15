<?php

declare(strict_types=1);

namespace OCWM\Ingest;

/**
 * AEAdapter
 *
 * Converts Affiliate Egg output into CE-like normalized raw entries.
 *
 * Expected AE data format (simplified):
 * [
 *     [
 *         'title'    => string,
 *         'price'    => float|null,
 *         'currency' => string|null,
 *         'url'      => string,
 *         'merchant' => string|null,
 *         'sku'      => string|null,
 *         'raw'      => array
 *     ],
 *     ...
 * ]
 *
 * Output format for ProviderMapper:
 * [
 *     'store'    => string|null,
 *     'price'    => float|null,
 *     'currency' => string|null,
 *     'url'      => string|null,
 *     'sku'      => string|null,
 *     'gtin'     => null,
 *     'asin'     => null,
 *     'raw'      => mixed
 * ]
 */
final class AEAdapter
{
    /**
     * @param array<int, array> $items
     * @return array<int, array>
     */
    public static function adapt(array $items): array
    {
        $result = [];

        foreach ($items as $item) {
            $result[] = [
                'store'    => $item['merchant'] ?? $item['title'] ?? null,
                'price'    => $item['price']    ?? null,
                'currency' => $item['currency'] ?? null,
                'url'      => $item['url']      ?? null,
                'sku'      => $item['sku']      ?? null,
                'gtin'     => null,
                'asin'     => null,
                'raw'      => $item
            ];
        }

        return $result;
    }
}
