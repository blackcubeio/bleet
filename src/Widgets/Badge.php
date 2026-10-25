<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Traits\BleetAttributesTrait;
use InvalidArgumentException;
use Blackcube\Html\Html;

/**
 * Badge widget - Inline label/tag component
 *
 * Displays a small badge with various styles:
 * - Colors (primary, secondary, success, danger, warning, info)
 * - Pill style (fully rounded)
 * - Dot indicator (status indicator)
 * - Remove button (for tags)
 * - Sizes xs (default) to 3xl, following the font sizes (text-xs … text-3xl); padding, dot and remove button
 *   keep the proportions of the xs badge
 *
 * Usage:
 *   Bleet::badge('Label')->render()
 *   Bleet::badge('Big')->size(Bleet::SIZE_2XL)->render()
 *   Bleet::badge('Status')->dot()->success()->render()
 *   Bleet::badge('Tag')->removable()->render()
 *   Bleet::badge('Pill')->pill()->danger()->render()
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Badge extends AbstractWidget
{
    use BleetAttributesTrait;

    public const SIZES = [
        Bleet::SIZE_XS,
        Bleet::SIZE_SM,
        Bleet::SIZE_MD,
        Bleet::SIZE_LG,
        Bleet::SIZE_XL,
        Bleet::SIZE_2XL,
        Bleet::SIZE_3XL,
    ];

    protected string $color = Bleet::COLOR_SECONDARY;
    protected string $size = Bleet::SIZE_XS;

    private string $content = '';
    private bool $pill = false;
    private bool $dot = false;
    private bool $removable = false;

    public function __construct(string $content = '')
    {
        $this->content = $content;
    }

    /**
     * Sets the content du badge
     */
    public function content(string $content): self
    {
        $new = clone $this;
        $new->content = $content;
        return $new;
    }

    /**
     * Sets the size, xs (default) to 3xl
     */
    public function size(string $size): static
    {
        if (in_array($size, self::SIZES, true) === false) {
            throw new InvalidArgumentException(
                sprintf('Invalid size "%s" for Badge. Valid: %s', $size, implode(', ', self::SIZES))
            );
        }

        $new = clone $this;
        $new->size = $size;
        return $new;
    }

    /**
     * Enables le style pill (arrondi complet)
     */
    public function pill(bool $pill = true): self
    {
        $new = clone $this;
        $new->pill = $pill;
        return $new;
    }

    /**
     * Enables l'indicateur dot (pastille de statut)
     */
    public function dot(bool $dot = true): self
    {
        $new = clone $this;
        $new->dot = $dot;
        return $new;
    }

    /**
     * Enables the remove button (for tags)
     */
    public function removable(bool $removable = true): self
    {
        $new = clone $this;
        $new->removable = $removable;
        return $new;
    }

    public function render(): string
    {
        $showDot = $this->dot === true && $this->removable === false;

        $innerHtml = '';

        if ($showDot === true) {
            $innerHtml .= Bleet::icon()->ui('dot')->addClass(...$this->getDotClasses());
        }

        $innerHtml .= Html::encode($this->content);

        if ($this->removable === true) {
            $innerHtml .= $this->renderRemoveButton();
        }

        $attributes = $this->prepareTagAttributes([], $this->prepareClasses());

        if ($this->removable === true) {
            $attributes = array_merge($attributes, ['bleet-badge' => $attributes['id'] ?? '']);
        }

        return Html::tag('span', $innerHtml, $attributes)->encode(false)->render();
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        $showDot = $this->dot === true && $this->removable === false;

        $baseClasses = [
            'inline-flex',
            'items-center',
            'text-center',
            'font-medium',
            ...$this->getSizeClasses(),
        ];

        $roundedClasses = $this->pill === true ? ['rounded-full'] : ['rounded-md'];

        $gapClasses = [];
        if ($showDot === true) {
            $gapClasses = ['gap-x-1.5'];
        } elseif ($this->removable === true) {
            $gapClasses = ['gap-x-0.5'];
        }

        return [
            ...$baseClasses,
            ...$roundedClasses,
            ...$gapClasses,
            ...$this->getColorClasses($showDot),
        ];
    }

    /**
     * @return string[]
     */
    private function getColorClasses(bool $showDot): array
    {
        $classes = [
            'bg-white',
            'text-primary-700',
            'ring-1',
            'ring-inset',
            'ring-primary-200',
        ];
        if ($showDot === false) {
            $classes = $this->getFilledColorClasses();
        }
        return $classes;
    }

    /**
     * @return string[]
     */
    private function getFilledColorClasses(): array
    {
        $baseClasses = [
            'ring-1',
            'ring-inset',
        ];
        $colorClasses = match ($this->color) {
            Bleet::COLOR_PRIMARY => [
                'bg-primary-50',
                'text-primary-700',
                'ring-primary-500/10',
            ],
            Bleet::COLOR_SECONDARY => [
                'bg-secondary-50',
                'text-secondary-700',
                'ring-secondary-500/10',
            ],
            Bleet::COLOR_SUCCESS => [
                'bg-success-50',
                'text-success-700',
                'ring-success-500/10',
            ],
            Bleet::COLOR_DANGER => [
                'bg-danger-50',
                'text-danger-700',
                'ring-danger-500/10',
            ],
            Bleet::COLOR_WARNING => [
                'bg-warning-50',
                'text-warning-700',
                'ring-warning-500/10',
            ],
            Bleet::COLOR_INFO => [
                'bg-info-50',
                'text-info-700',
                'ring-info-500/10',
            ],
            Bleet::COLOR_ACCENT => [
                'bg-accent-50',
                'text-accent-700',
                'ring-accent-500/10',
            ],
        };
        return [
            ...$baseClasses,
            ...$colorClasses,
        ];
    }

    /**
     * Font size of the badge, padding of about 0.67em × 0.33em (the xs badge: px-2 py-1 with text-xs)
     * @return string[]
     */
    private function getSizeClasses(): array
    {
        return match ($this->size) {
            Bleet::SIZE_XS => [
                'px-2',
                'py-1',
                'text-xs',
            ],
            Bleet::SIZE_SM => [
                'px-2.5',
                'py-1',
                'text-sm',
            ],
            Bleet::SIZE_MD => [
                'px-2.5',
                'py-1.5',
                'text-base',
            ],
            Bleet::SIZE_LG => [
                'px-3',
                'py-1.5',
                'text-lg',
            ],
            Bleet::SIZE_XL => [
                'px-3.5',
                'py-1.5',
                'text-xl',
            ],
            Bleet::SIZE_2XL => [
                'px-4',
                'py-2',
                'text-2xl',
            ],
            Bleet::SIZE_3XL => [
                'px-5',
                'py-2.5',
                'text-3xl',
            ],
        };
    }

    /**
     * Dot of about 0.5em (size-1.5 with text-xs)
     */
    private function getDotSizeClass(): string
    {
        return match ($this->size) {
            Bleet::SIZE_XS, Bleet::SIZE_SM => 'size-1.5',
            Bleet::SIZE_MD, Bleet::SIZE_LG => 'size-2',
            Bleet::SIZE_XL => 'size-2.5',
            Bleet::SIZE_2XL => 'size-3',
            Bleet::SIZE_3XL => 'size-3.5',
        };
    }

    /**
     * Remove button and its icon of about 1.17em (size-3.5 with text-xs)
     */
    private function getRemoveSizeClass(): string
    {
        return match ($this->size) {
            Bleet::SIZE_XS => 'size-3.5',
            Bleet::SIZE_SM => 'size-4',
            Bleet::SIZE_MD => 'size-4.5',
            Bleet::SIZE_LG => 'size-5',
            Bleet::SIZE_XL => 'size-6',
            Bleet::SIZE_2XL => 'size-7',
            Bleet::SIZE_3XL => 'size-9',
        };
    }

    /**
     * @return string[]
     */
    private function getDotClasses(): array
    {
        $baseClasses = [$this->getDotSizeClass()];
        $colorClasses = match ($this->color) {
            Bleet::COLOR_PRIMARY => ['fill-primary-500'],
            Bleet::COLOR_SECONDARY => ['fill-secondary-500'],
            Bleet::COLOR_SUCCESS => ['fill-success-500'],
            Bleet::COLOR_DANGER => ['fill-danger-500'],
            Bleet::COLOR_WARNING => ['fill-warning-500'],
            Bleet::COLOR_INFO => ['fill-info-500'],
            Bleet::COLOR_ACCENT => ['fill-accent-500'],
        };
        return [
            ...$baseClasses,
            ...$colorClasses,
        ];
    }

    private function renderRemoveButton(): string
    {
        $buttonClasses = $this->getRemoveButtonClasses();
        $svgClasses = $this->getRemoveSvgClasses();

        $buttonHtml = Html::openTag('button', [
            'type' => 'button',
            'class' => $buttonClasses,
            'data-badge' => 'remove',
        ]);
        $buttonHtml .= Html::tag('span', 'Remove', ['class' => 'sr-only']);
        $buttonHtml .= Bleet::svg()->solid('x-mark')->addClass(...$svgClasses);
        $buttonHtml .= Html::tag('span', '', ['class' => 'absolute -inset-1']);
        $buttonHtml .= Html::closeTag('button');

        return $buttonHtml;
    }

    /**
     * @return string[]
     */
    private function getRemoveButtonClasses(): array
    {
        $baseClasses = [
            'group',
            'relative',
            '-mr-1',
            $this->getRemoveSizeClass(),
            'rounded-sm',
            'cursor-pointer',
        ];
        $colorClasses = match ($this->color) {
            Bleet::COLOR_PRIMARY => ['hover:bg-primary-500/20'],
            Bleet::COLOR_SECONDARY => ['hover:bg-secondary-500/20'],
            Bleet::COLOR_SUCCESS => ['hover:bg-success-500/20'],
            Bleet::COLOR_DANGER => ['hover:bg-danger-500/20'],
            Bleet::COLOR_WARNING => ['hover:bg-warning-500/20'],
            Bleet::COLOR_INFO => ['hover:bg-info-500/20'],
            Bleet::COLOR_ACCENT => ['hover:bg-accent-500/20'],
        };
        return [
            ...$baseClasses,
            ...$colorClasses,
        ];
    }

    /**
     * @return string[]
     */
    private function getRemoveSvgClasses(): array
    {
        $baseClasses = [$this->getRemoveSizeClass()];
        $colorClasses = match ($this->color) {
            Bleet::COLOR_PRIMARY => [
                'text-primary-700/50',
                'group-hover:text-primary-700/75',
            ],
            Bleet::COLOR_SECONDARY => [
                'text-secondary-700/50',
                'group-hover:text-secondary-700/75',
            ],
            Bleet::COLOR_SUCCESS => [
                'text-success-700/50',
                'group-hover:text-success-700/75',
            ],
            Bleet::COLOR_DANGER => [
                'text-danger-700/50',
                'group-hover:text-danger-700/75',
            ],
            Bleet::COLOR_WARNING => [
                'text-warning-700/50',
                'group-hover:text-warning-700/75',
            ],
            Bleet::COLOR_INFO => [
                'text-info-700/50',
                'group-hover:text-info-700/75',
            ],
            Bleet::COLOR_ACCENT => [
                'text-accent-700/50',
                'group-hover:text-accent-700/75',
            ],
        };
        return [
            ...$baseClasses,
            ...$colorClasses,
        ];
    }
}
