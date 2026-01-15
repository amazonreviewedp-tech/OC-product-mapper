<?php

declare(strict_types=1);

namespace OCWM\Region;

/**
 * Region VO
 * Immutable region value object
 */
final class Region
{
    public string $code;
    public string $label;
    public string $group;
    public bool $hasPA;
    public bool $hasCE;
    public bool $hasRetail;

    public function __construct(
        string $code,
        string $label,
        string $group,
        bool $hasPA,
        bool $hasCE,
        bool $hasRetail
    ) {
        $this->code      = strtoupper($code);
        $this->label     = $label;
        $this->group     = $group;
        $this->hasPA     = $hasPA;
        $this->hasCE     = $hasCE;
        $this->hasRetail = $hasRetail;
    }

    public function code(): string
    {
        return $this->code;
    }
}
