<?php

declare(strict_types=1);

namespace OCWM\Util;

final class Logger
{
    public function info(string $msg): void
    {
        error_log('[OCWM INFO] ' . $msg);
    }

    public function warn(string $msg): void
    {
        error_log('[OCWM WARN] ' . $msg);
    }

    public function error(string $msg): void
    {
        error_log('[OCWM ERROR] ' . $msg);
    }
}
