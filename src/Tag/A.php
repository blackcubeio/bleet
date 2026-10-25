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
use Blackcube\Html\Tag\A as BaseA;

/**
 * The a tag with the Bleet colors and sizes: a link, an icon, a badge, or a button look.
 *
 * Usage:
 *   Bleet::a('Click here', '/page')->render();
 *   Bleet::a('External link', 'https://example.com')->external()->render();
 *   Bleet::a('Action')->danger()->render();
 *   Bleet::a()->url('/edit')->icon('pencil')->info()->outline()->xs()->button()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class A extends BaseA
{
    use BleetTagTrait;
    use BleetColorSizeTrait;

    private ?string $iconName = null;
    private string $iconType = 'outline';
    private ?int $badge = null;
    private bool $outline = false;
    private bool $ghost = false;
    private bool $button = false;

    /**
     * Sets the icon (outline by default)
     */
    public function icon(string $name, string $type = 'outline'): static
    {
        $new = clone $this;
        $new->iconName = $name;
        $new->iconType = $type;
        return $new;
    }

    /**
     * Sets the badge (counter)
     */
    public function badge(int $count): static
    {
        $new = clone $this;
        $new->badge = $count;
        return $new;
    }

    /**
     * Sets outline mode (no background, colored text, bg on hover)
     */
    public function outline(bool $outline = true): static
    {
        $new = clone $this;
        $new->outline = $outline;
        return $new;
    }

    /**
     * Sets ghost mode (border, no background, bg on hover)
     */
    public function ghost(bool $ghost = true): static
    {
        $new = clone $this;
        $new->ghost = $ghost;
        return $new;
    }

    /**
     * Sets button mode (filled background like Button widget)
     */
    public function button(bool $button = true): static
    {
        $new = clone $this;
        $new->button = $button;
        return $new;
    }

    public function hasIcon(): bool
    {
        return $this->iconName !== null;
    }

    public function hasBadge(): bool
    {
        return $this->badge !== null;
    }

    /**
     * Opens the link in a new tab (target="_blank" + rel="noopener noreferrer")
     */
    public function external(): static
    {
        $new = clone $this;
        $new->attributes['target'] = '_blank';
        $new->attributes['rel'] = 'noopener noreferrer';
        return $new;
    }

    /**
     * Render as menu item (without link styling)
     * @param string ...$classes Additional classes to apply
     */
    public function renderAsMenuItem(string ...$classes): string
    {
        $attributes = $this->attributes;
        Html::addCssClass($attributes, $classes);

        return (new BaseA())
            ->attributes($attributes)
            ->content(parent::generateContent())
            ->encode(false)
            ->render();
    }

    /**
     * The icon, the text, the badge.
     */
    protected function generateContent(): string
    {
        $parts = [];

        if ($this->iconName !== null) {
            $iconSize = $this->outline === true ? 'size-4' : 'size-6';
            $svg = $this->iconType === 'solid'
                ? Bleet::svg()->solid($this->iconName)->addClass($iconSize)
                : Bleet::svg()->outline($this->iconName)->addClass($iconSize);
            $parts[] = $svg->render();
        }

        $text = parent::generateContent();
        if ($text !== '') {
            $parts[] = $text;
        }

        if ($this->badge !== null) {
            $parts[] = Html::span((string) $this->badge)
                ->addClass('absolute', '-top-1', '-right-1', 'size-4', 'text-xs', 'font-bold', 'text-white', 'bg-danger-600', 'rounded-full', 'flex', 'items-center', 'justify-center')
                ->render();
        }

        return implode('', $parts);
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        $hasText = parent::generateContent() !== '';
        $hasIconAndContent = $this->iconName !== null && $hasText === true;
        $isIconOnly = $this->iconName !== null && $hasText === false;
        $flexClasses = ($hasIconAndContent === true || $this->button === true) ? [
            'inline-flex',
            'items-center',
            'gap-2',
        ] : [];
        if ($this->button === true) {
            $flexClasses[] = 'justify-center';
        }

        if ($this->outline === true && $this->button === true) {
            $baseClasses = [
                'rounded-md',
                'font-semibold',
                'cursor-pointer',
                'focus-visible:ring-2',
                'focus-visible:ring-offset-2',
            ];
        } elseif ($this->outline === true) {
            $baseClasses = [
                'cursor-pointer',
            ];
        } elseif ($this->ghost === true) {
            $baseClasses = [
                'rounded-md',
                'font-semibold',
                'border',
                'cursor-pointer',
                'focus-visible:ring-2',
                'focus-visible:ring-offset-2',
            ];
        } elseif ($this->button === true) {
            $baseClasses = [
                'rounded-md',
                'font-semibold',
                'shadow-xs',
                'text-white',
                'cursor-pointer',
                'focus-visible:ring-2',
                'focus-visible:ring-offset-2',
            ];
        } elseif ($isIconOnly === true) {
            $baseClasses = [
                'relative',
                'focus-visible:ring-2',
                'focus-visible:ring-offset-2',
            ];
        } else {
            $baseClasses = [
                'underline',
                'focus-visible:ring-2',
                'focus-visible:ring-offset-2',
            ];
        }

        return [
            ...$flexClasses,
            ...$baseClasses,
            ...$this->getSizeClasses(),
            ...$this->getColorClasses(),
        ];
    }

    /**
     * @return string[]
     */
    private function getSizeClasses(): array
    {
        if ($this->outline === true && $this->button === false) {
            $classes = match ($this->getSize()) {
                Bleet::SIZE_XS => ['p-1'],
                Bleet::SIZE_SM => ['p-1.5'],
                Bleet::SIZE_MD => ['p-2'],
                Bleet::SIZE_LG => ['p-2.5'],
                Bleet::SIZE_XL => ['p-3'],
            };
        } elseif ($this->ghost === true || $this->button === true) {
            $classes = match ($this->getSize()) {
                Bleet::SIZE_XS => [
                    'px-2',
                    'py-1',
                    'text-xs',
                ],
                Bleet::SIZE_SM => [
                    'px-3',
                    'py-2',
                    'text-sm',
                ],
                Bleet::SIZE_MD => [
                    'px-3',
                    'py-1.5',
                    'text-sm/6',
                ],
                Bleet::SIZE_LG => [
                    'px-5',
                    'py-3',
                    'text-base',
                ],
                Bleet::SIZE_XL => [
                    'px-6',
                    'py-4',
                    'text-lg',
                ],
            };
        } else {
            $classes = match ($this->getSize()) {
                Bleet::SIZE_XS => ['text-xs'],
                Bleet::SIZE_SM => ['text-sm'],
                Bleet::SIZE_MD => ['text-base'],
                Bleet::SIZE_LG => ['text-lg'],
                Bleet::SIZE_XL => ['text-xl'],
            };
        }

        return $classes;
    }

    /**
     * @return string[]
     */
    private function getColorClasses(): array
    {
        if ($this->outline === true) {
            $classes = match ($this->getColor()) {
                Bleet::COLOR_PRIMARY => [
                    'text-primary-700',
                    'hover:bg-primary-700',
                    'hover:text-white',
                ],
                Bleet::COLOR_SECONDARY => [
                    'text-secondary-700',
                    'hover:bg-secondary-700',
                    'hover:text-white',
                ],
                Bleet::COLOR_SUCCESS => [
                    'text-success-700',
                    'hover:bg-success-700',
                    'hover:text-white',
                ],
                Bleet::COLOR_DANGER => [
                    'text-danger-700',
                    'hover:bg-danger-700',
                    'hover:text-white',
                ],
                Bleet::COLOR_WARNING => [
                    'text-warning-700',
                    'hover:bg-warning-700',
                    'hover:text-white',
                ],
                Bleet::COLOR_INFO => [
                    'text-info-700',
                    'hover:bg-info-700',
                    'hover:text-white',
                ],
                Bleet::COLOR_ACCENT => [
                    'text-accent-700',
                    'hover:bg-accent-700',
                    'hover:text-white',
                ],
            };
        } elseif ($this->ghost === true) {
            $classes = match ($this->getColor()) {
                Bleet::COLOR_PRIMARY => [
                    'text-primary-700',
                    'border-primary-300',
                    'hover:bg-primary-600',
                    'hover:text-white',
                    'hover:border-primary-600',
                    'focus-visible:ring-primary-600',
                ],
                Bleet::COLOR_SECONDARY => [
                    'text-secondary-700',
                    'border-secondary-300',
                    'hover:bg-secondary-600',
                    'hover:text-white',
                    'hover:border-secondary-600',
                    'focus-visible:ring-secondary-600',
                ],
                Bleet::COLOR_SUCCESS => [
                    'text-success-700',
                    'border-success-300',
                    'hover:bg-success-600',
                    'hover:text-white',
                    'hover:border-success-600',
                    'focus-visible:ring-success-600',
                ],
                Bleet::COLOR_DANGER => [
                    'text-danger-700',
                    'border-danger-300',
                    'hover:bg-danger-600',
                    'hover:text-white',
                    'hover:border-danger-600',
                    'focus-visible:ring-danger-600',
                ],
                Bleet::COLOR_WARNING => [
                    'text-warning-700',
                    'border-warning-300',
                    'hover:bg-warning-600',
                    'hover:text-white',
                    'hover:border-warning-600',
                    'focus-visible:ring-warning-600',
                ],
                Bleet::COLOR_INFO => [
                    'text-info-700',
                    'border-info-300',
                    'hover:bg-info-600',
                    'hover:text-white',
                    'hover:border-info-600',
                    'focus-visible:ring-info-600',
                ],
                Bleet::COLOR_ACCENT => [
                    'text-accent-700',
                    'border-accent-300',
                    'hover:bg-accent-600',
                    'hover:text-white',
                    'hover:border-accent-600',
                    'focus-visible:ring-accent-600',
                ],
            };
        } elseif ($this->button === true) {
            $classes = match ($this->getColor()) {
                Bleet::COLOR_PRIMARY => [
                    'bg-primary-600',
                    'hover:bg-primary-700',
                    'focus-visible:ring-primary-600',
                ],
                Bleet::COLOR_SECONDARY => [
                    'bg-secondary-600',
                    'hover:bg-secondary-700',
                    'focus-visible:ring-secondary-600',
                ],
                Bleet::COLOR_SUCCESS => [
                    'bg-success-600',
                    'hover:bg-success-700',
                    'focus-visible:ring-success-600',
                ],
                Bleet::COLOR_DANGER => [
                    'bg-danger-600',
                    'hover:bg-danger-700',
                    'focus-visible:ring-danger-600',
                ],
                Bleet::COLOR_WARNING => [
                    'bg-warning-600',
                    'hover:bg-warning-700',
                    'focus-visible:ring-warning-600',
                ],
                Bleet::COLOR_INFO => [
                    'bg-info-600',
                    'hover:bg-info-700',
                    'focus-visible:ring-info-600',
                ],
                Bleet::COLOR_ACCENT => [
                    'bg-accent-600',
                    'hover:bg-accent-700',
                    'focus-visible:ring-accent-600',
                ],
            };
        } else {
            $classes = match ($this->getColor()) {
                Bleet::COLOR_PRIMARY => [
                    'text-primary-700',
                    'hover:text-primary-600',
                    'focus-visible:ring-primary-600',
                ],
                Bleet::COLOR_SECONDARY => [
                    'text-secondary-700',
                    'hover:text-secondary-600',
                    'focus-visible:ring-secondary-600',
                ],
                Bleet::COLOR_SUCCESS => [
                    'text-success-700',
                    'hover:text-success-600',
                    'focus-visible:ring-success-600',
                ],
                Bleet::COLOR_DANGER => [
                    'text-danger-700',
                    'hover:text-danger-600',
                    'focus-visible:ring-danger-600',
                ],
                Bleet::COLOR_WARNING => [
                    'text-warning-700',
                    'hover:text-warning-600',
                    'focus-visible:ring-warning-600',
                ],
                Bleet::COLOR_INFO => [
                    'text-info-700',
                    'hover:text-info-600',
                    'focus-visible:ring-info-600',
                ],
                Bleet::COLOR_ACCENT => [
                    'text-accent-700',
                    'hover:text-accent-600',
                    'focus-visible:ring-accent-600',
                ],
            };
        }

        return $classes;
    }
}
