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
use Blackcube\Html\Tag\Strong as BaseStrong;

/**
 * The strong tag with the Bleet colors.
 *
 * Usage:
 *   Bleet::strong('important text')->render();
 *   Bleet::strong('warning')->danger()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Strong extends BaseStrong
{
    use BleetTagTrait;
    use BleetColorSizeTrait;

    protected function defaultColor(): string
    {
        return Bleet::COLOR_SECONDARY;
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'font-semibold',
            $this->textColorClass(),
        ];
    }

    private function textColorClass(): string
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
