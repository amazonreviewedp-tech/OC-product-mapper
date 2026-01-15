<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

final class ImageResolver
{
    /**
     * Resolve image preference:
     * - Offer image if exists
     * - Fallback to WP product thumbnail
     */
    public function resolve(?string $offerImg, int $postId = null): ?string
    {
        if ($offerImg && filter_var($offerImg, FILTER_VALIDATE_URL)) {
            return $offerImg;
        }

        if ($postId && has_post_thumbnail($postId)) {
            return get_the_post_thumbnail_url($postId, 'large');
        }

        return null;
    }
}
