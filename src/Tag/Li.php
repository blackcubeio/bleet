<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tag;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Traits\BleetColorSizeTrait;
use Blackcube\Bleet\Traits\BleetTagTrait;
use Blackcube\Html\Html;
use Blackcube\Html\Tag\Li as BaseLi;

/**
 * The li tag with an optional icon in the Bleet colors; without a color of its own, it takes the one of
 * its list.
 *
 * Usage:
 *   Bleet::listItem('Text')->solid('check-circle')->success()->render();
 *   Bleet::listItem('Text')->outline('home')->primary()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Li extends BaseLi
{
    use BleetTagTrait;
    use BleetColorSizeTrait;

    private ?string $iconName = null;
    private string $iconType = 'solid';
    private string $iconSize = 'normal';

    /**
     * Solid icon (24x24)
     */
    public function solid(string $name): static
    {
        $new = clone $this;
        $new->iconName = $name;
        $new->iconType = 'solid';
        $new->iconSize = 'normal';
        return $new;
    }

    /**
     * Outline icon (24x24)
     */
    public function outline(string $name): static
    {
        $new = clone $this;
        $new->iconName = $name;
        $new->iconType = 'outline';
        $new->iconSize = 'normal';
        return $new;
    }

    /**
     * Mini icon (20x20)
     */
    public function mini(string $name): static
    {
        $new = clone $this;
        $new->iconName = $name;
        $new->iconType = 'solid';
        $new->iconSize = 'mini';
        return $new;
    }

    /**
     * Micro icon (16x16)
     */
    public function micro(string $name): static
    {
        $new = clone $this;
        $new->iconName = $name;
        $new->iconType = 'solid';
        $new->iconSize = 'micro';
        return $new;
    }

    public function hasIcon(): bool
    {
        return $this->iconName !== null;
    }

    /**
     * Has the item a color of its own, or does it take the one of its list?
     */
    public function hasColor(): bool
    {
        return $this->color !== null;
    }

    protected function defaultColor(): string
    {
        return Bleet::COLOR_SECONDARY;
    }

    /**
     * The icon, then the text in a span.
     */
    protected function generateContent(): string
    {
        $html = parent::generateContent();

        if ($this->iconName !== null) {
            $svg = Bleet::svg();
            $svg = match ($this->iconSize) {
                'mini' => $svg->mini($this->iconName),
                'micro' => $svg->micro($this->iconName),
                default => $this->iconType === 'outline'
                    ? $svg->outline($this->iconName)
                    : $svg->solid($this->iconName),
            };

            $sizeClass = match ($this->iconSize) {
                'micro' => 'size-4',
                default => 'size-5',
            };

            $icon = $svg->addClass($sizeClass, 'shrink-0', $this->iconColorClass())->render();

            $html = $icon . Html::span($html)->encode(false)->render();
        }

        return $html;
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        $classes = [];
        if ($this->iconName !== null) {
            $classes = [
                'flex',
                'gap-3',
            ];
        }
        return $classes;
    }

    private function iconColorClass(): string
    {
        return match ($this->getColor()) {
            Bleet::COLOR_PRIMARY => 'text-primary-700',
            Bleet::COLOR_SECONDARY => 'text-secondary-700',
            Bleet::COLOR_SUCCESS => 'text-success-700',
            Bleet::COLOR_DANGER => 'text-danger-700',
            Bleet::COLOR_WARNING => 'text-warning-700',
            Bleet::COLOR_INFO => 'text-info-700',
            Bleet::COLOR_ACCENT => 'text-accent-700',
        };
    }
}
