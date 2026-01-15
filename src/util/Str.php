<?php

declare(strict_types=1);

namespace OCWM\Util;

final class Str
{
    public static function sanitize(string $v): string
    {
        return sanitize_text_field($v);
    }

    public static function slug(string $v): string
    {
        $v = strtolower(trim($v));
        $v = preg_replace('/[^a-z0-9]+/', '-', $v);
        return trim($v, '-');
    }

    public static function nonEmpty(?string $v): ?string
    {
        $v = $v !== null ? trim($v) : null;
        return $v !== '' ? $v : null;
    }
}
