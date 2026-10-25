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
use Blackcube\Html\Html;

/**
 * Hr widget (horizontal rule / separator)
 *
 * Usage:
 *   Bleet::hr()->render();
 *   Bleet::hr('OU')->render();
 *   Bleet::hr('SECTION')->secondary()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Hr extends AbstractWidget
{
    use BleetAttributesTrait;

    protected string $color = Bleet::COLOR_PRIMARY;

    private ?string $text = null;

    public function __construct(?string $text = null)
    {
        $this->text = $text;
    }

    /**
     * Sets the separator center text
     */
    public function text(string $text): self
    {
        $new = clone $this;
        $new->text = $text;
        return $new;
    }

    /**
     * The attributes of the caller go on the main element: the hr, or the wrapper of the text
     */
    public function render(): string
    {
        $attributes = $this->prepareTagAttributes([], $this->prepareClasses());
        $html = Html::tag('hr')
            ->attributes($attributes)
            ->render();

        if ($this->hasText() === true) {
            [$spanClasses, $hrClasses] = $this->getTextColorClasses();
            $content = Html::tag('hr')->class(...$hrClasses)->render()
                . Html::span($this->text)->class(...$spanClasses)->render()
                . Html::tag('hr')->class(...$hrClasses)->render();
            $html = Html::div($content)
                ->encode(false)
                ->attributes($attributes)
                ->render();
        }

        return $html;
    }

    private function hasText(): bool
    {
        return $this->text !== null && $this->text !== '';
    }

    /**
     * @return string[]
     */
    private function getSimpleClasses(): array
    {
        $baseClasses = ['my-4'];
        $colorClasses = match ($this->color) {
            Bleet::COLOR_PRIMARY => ['border-primary-200'],
            Bleet::COLOR_SECONDARY => ['border-secondary-200'],
            Bleet::COLOR_SUCCESS => ['border-success-200'],
            Bleet::COLOR_DANGER => ['border-danger-200'],
            Bleet::COLOR_WARNING => ['border-warning-200'],
            Bleet::COLOR_INFO => ['border-info-200'],
            Bleet::COLOR_ACCENT => ['border-accent-200'],
        };
        return [
            ...$baseClasses,
            ...$colorClasses,
        ];
    }

    /**
     * @return array{string[], string[]}
     */
    private function getTextColorClasses(): array
    {
        $baseSpanClasses = ['font-medium'];
        $baseHrClasses = [
            'flex-1',
            'my-4',
        ];
        $colorClasses = match ($this->color) {
            Bleet::COLOR_PRIMARY => [
                'text-primary-700',
                'border-primary-200',
            ],
            Bleet::COLOR_SECONDARY => [
                'text-secondary-700',
                'border-secondary-200',
            ],
            Bleet::COLOR_SUCCESS => [
                'text-success-700',
                'border-success-200',
            ],
            Bleet::COLOR_DANGER => [
                'text-danger-700',
                'border-danger-200',
            ],
            Bleet::COLOR_WARNING => [
                'text-warning-700',
                'border-warning-200',
            ],
            Bleet::COLOR_INFO => [
                'text-info-700',
                'border-info-200',
            ],
            Bleet::COLOR_ACCENT => [
                'text-accent-700',
                'border-accent-200',
            ],
        };
        return [
            [
                ...$baseSpanClasses,
                $colorClasses[0],
            ],
            [
                ...$baseHrClasses,
                $colorClasses[1],
            ],
        ];
    }

    /**
     * Classes of the main element: the hr, or the wrapper of the text
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        $classes = $this->getSimpleClasses();
        if ($this->hasText() === true) {
            $classes = [
                'flex',
                'items-center',
                'gap-4',
                'my-6',
            ];
        }
        return $classes;
    }
}
