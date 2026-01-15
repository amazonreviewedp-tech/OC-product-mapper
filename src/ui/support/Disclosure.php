<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

use OCWM\Core\Settings;

final class Disclosure
{
    public function get(): string
    {
        $custom = Settings::get('affiliate_disclosure');
        if ($custom && trim($custom) !== '') {
            return trim($custom);
        }

        return 'When you buy through our links, we may earn an affiliate commission. Learn more.';
    }
}
