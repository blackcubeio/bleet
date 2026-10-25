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
use Blackcube\Html\Tag\Small as BaseSmall;

/**
 * The small tag with the Bleet colors and sizes.
 *
 * Usage:
 *   Bleet::small('small text')->render();
 *   Bleet::small('legal notice')->secondary()->xs()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Small extends BaseSmall
{
    use BleetTagTrait;
    use BleetColorSizeTrait;

    protected function defaultSize(): string
    {
        return Bleet::SIZE_SM;
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            $this->sizeClass(),
            $this->textColorClass(),
        ];
    }

    private function sizeClass(): string
    {
        return match ($this->getSize()) {
            Bleet::SIZE_XS => 'text-xs',
            Bleet::SIZE_SM => 'text-sm',
            Bleet::SIZE_MD => 'text-base',
            Bleet::SIZE_LG => 'text-lg',
            Bleet::SIZE_XL => 'text-xl',
        };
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
