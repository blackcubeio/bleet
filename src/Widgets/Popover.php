<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Html\Aurelia;
use Blackcube\Bleet\Traits\BleetAttributesTrait;
use Blackcube\Html\Html;

/**
 * Popover widget - tooltip shown next to its trigger
 *
 * Renders the hidden bleet-popover tooltip; the element that shows it carries the attributes of
 * trigger() (bleet-popover-trigger with the same id).
 *
 * Usage:
 *   $popover = Bleet::popover('Slug / Sitemap')->id('content-popover-slug-sitemap');
 *   Bleet::button()->icon('link')->attributes($popover->trigger())->render();
 *   echo $popover->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Popover extends AbstractWidget
{
    use BleetAttributesTrait;

    private string $id = '';
    private string $content = '';

    public function __construct(string $content = '')
    {
        $this->content = $content;
    }

    /**
     * Sets the id of the popover, the one its trigger targets
     */
    public function id(string $id): self
    {
        $new = clone $this;
        $new->id = $id;
        return $new;
    }

    /**
     * Attributes of the element that shows the popover
     * @return array<string, string>
     */
    public function trigger(): array
    {
        return ['bleet-popover-trigger' => Aurelia::attributesCustomAttribute([
            'id' => $this->id,
        ])];
    }

    public function render(): string
    {
        $attributes = $this->prepareTagAttributes([
            'bleet-popover' => $this->id,
            'data-popover-show' => 'block',
            'data-popover-hide' => 'hidden',
        ], $this->prepareClasses());

        return Html::tag('div', $this->content, $attributes)->render();
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'fixed',
            'z-50',
            'hidden',
            'bg-secondary-50',
            'text-secondary-700',
            'text-sm',
            'font-medium',
            'border',
            'border-secondary-900',
            'rounded',
            'shadow-sm',
            'px-3',
            'py-1.5',
            'pointer-events-none',
            'whitespace-nowrap',
        ];
    }
}
