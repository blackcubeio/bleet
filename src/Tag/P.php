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
use Blackcube\Html\Tag\P as BaseP;

/**
 * The p tag with the Bleet colors and sizes.
 *
 * Usage:
 *   Bleet::p('Paragraph text')->render();
 *   Bleet::p('Introduction')->lg()->render();
 *   Bleet::p('Note')->primary()->sm()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class P extends BaseP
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
            ...$this->getSizeClasses(),
            ...$this->getColorClasses(),
        ];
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
