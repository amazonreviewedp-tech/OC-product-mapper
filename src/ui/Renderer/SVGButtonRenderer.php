<?php

declare(strict_types=1);

namespace OCWM\UI\Renderer;

use OCWM\Core\Init;
use OCWM\UI\Support\RetailerLabel;

final class SVGButtonRenderer
{
    private RetailerLabel $label;

    public function __construct(
        private readonly Init $init
    ) {
        $this->label = new RetailerLabel();
    }

    /**
     * Render small SVG icon button for retailer.
     * Minimal styling, caller wraps in <a> tags as needed.
     */
    public function render(string $retailerId): string
    {
        $label = $this->label->label($retailerId);

        return '<span class="ocwm-svg-btn" title="' . esc_attr($label) . '">' .
            $this->svg($retailerId) .
        '</span>';
    }

    /**
     * Simple embedded monochrome SVG sets.
     * Real brand marks removed (legal) → generic icons only.
     */
    private function svg(string $id): string
    {
        return match ($id) {
            'amazon' => $this->iconCart(),
            'bestbuy' => $this->iconTag(),
            'walmart' => $this->iconStar(),
            'ebay' => $this->iconShop(),
            'aliexpress' => $this->iconGlobe(),
            'newegg' => $this->iconChip(),
            'apple' => $this->iconDevice(),
            default => $this->iconShop()
        };
    }

    private function iconCart(): string
    {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'
            . '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>'
            . '<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>'
            . '</svg>';
    }

    private function iconTag(): string
    {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'
            . '<path d="M20 12V3H3v18h18v-9l-4 4"/><circle cx="9" cy="9" r="2"/>'
            . '</svg>';
    }

    private function iconStar(): string
    {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'
            . '<polygon points="12 2 15 9 22 9 17 14 19 21 12 17 5 21 7 14 2 9 9 9"/>'
            . '</svg>';
    }

    private function iconShop(): string
    {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'
            . '<path d="M2 3h20l-1 7H3L2 3z"/><path d="M5 10v11h14V10"/>'
            . '</svg>';
    }

    private function iconGlobe(): string
    {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'
            . '<circle cx="12" cy="12" r="10"/>'
            . '<path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10A15.3 15.3 0 0 1 12 2z"/>'
            . '</svg>';
    }

    private function iconChip(): string
    {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'
            . '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 9h6v6H9z"/>'
            . '</svg>';
    }

    private function iconDevice(): string
    {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'
            . '<rect x="7" y="2" width="10" height="20" rx="2"/><circle cx="12" cy="18" r="1"/>'
            . '</svg>';
    }
}
