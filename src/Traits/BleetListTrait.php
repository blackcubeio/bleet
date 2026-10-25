<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Traits;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Tag\Li;
use Blackcube\Html\Tag\Li as BaseLi;

/**
 * The Bleet list, ul or ol: its items take its color when they have none, and the list loses its marker
 * when an item carries an icon.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait BleetListTrait
{
    /**
     * @var BaseLi[]
     */
    private array $listItems = [];

    /**
     * @param BaseLi ...$items One or more list items.
     */
    public function items(BaseLi ...$items): static
    {
        $new = parent::items(...$items);
        $new->listItems = array_values($items);
        return $new;
    }

    public function addItem(BaseLi $item): static
    {
        return $this->items(...[
            ...$this->listItems,
            $item,
        ]);
    }

    /**
     * The items, colored like the list unless they carry their own color.
     */
    protected function generateContent(): string
    {
        $rendered = [];
        foreach ($this->listItems as $item) {
            $listItem = $item;
            if ($item instanceof Li && $item->hasColor() === false) {
                $listItem = $item->color($this->getColor());
            }
            $rendered[] = $listItem->render();
        }

        return $rendered === [] ? '' : "\n" . implode("\n", $rendered) . "\n";
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        if ($this->hasIconItems() === true) {
            $baseClasses = [
                'space-y-3',
            ];
        } else {
            $baseClasses = [
                $this->listStyleClass(),
                'list-inside',
                'space-y-2',
            ];
        }

        return [
            ...$baseClasses,
            ...$this->getSizeClasses(),
            ...$this->getColorClasses(),
        ];
    }

    /**
     * The marker class of the list: list-disc, list-decimal.
     */
    abstract protected function listStyleClass(): string;

    private function hasIconItems(): bool
    {
        $hasIcon = false;
        foreach ($this->listItems as $item) {
            if ($item instanceof Li && $item->hasIcon() === true) {
                $hasIcon = true;
            }
        }
        return $hasIcon;
    }

    /**
     * @return string[]
     */
    private function getSizeClasses(): array
    {
        return match ($this->getSize()) {
            Bleet::SIZE_XS => ['text-xs'],
            Bleet::SIZE_SM => ['text-sm'],
            Bleet::SIZE_MD => ['text-base'],
            Bleet::SIZE_LG => ['text-lg'],
            Bleet::SIZE_XL => ['text-xl'],
        };
    }

    /**
     * @return string[]
     */
    private function getColorClasses(): array
    {
        return match ($this->getColor()) {
            Bleet::COLOR_PRIMARY => ['text-primary-700'],
            Bleet::COLOR_SECONDARY => ['text-secondary-700'],
            Bleet::COLOR_SUCCESS => ['text-success-700'],
            Bleet::COLOR_DANGER => ['text-danger-700'],
            Bleet::COLOR_WARNING => ['text-warning-700'],
            Bleet::COLOR_INFO => ['text-info-700'],
            Bleet::COLOR_ACCENT => ['text-accent-700'],
        };
    }
}
