<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

final class UrlBuilder
{
    /**
     * For Archive links:
     * - Always link to PDP for structured funnels
     */
    public function pdp(int $postId): string
    {
        return get_permalink($postId);
    }

    /**
     * For outbound retailer clicks:
     * - Preserves tracking links exactly as provided
     * - Does not mutate CE URLs or PAAPI URLs
     */
    public function outbound(?string $url): ?string
    {
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }
        return $url;
    }
}
