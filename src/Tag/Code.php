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
use Blackcube\Html\Tag\Code as BaseCode;

/**
 * The code tag, inline code in the Bleet colors and sizes.
 *
 * Usage:
 *   Bleet::code('$variable')->render();
 *   Bleet::code('SELECT *')->secondary()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Code extends BaseCode
{
    use BleetTagTrait;
    use BleetColorSizeTrait;

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'px-2',
            'py-1',
            'rounded',
            'font-mono',
            $this->sizeClass(),
            ...$this->colorClasses(),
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

    /**
     * @return string[]
     */
    private function colorClasses(): array
    {
        return match ($this->getColor()) {
            Bleet::COLOR_PRIMARY => [
                'bg-primary-50',
                'text-primary-700',
            ],
            Bleet::COLOR_SECONDARY => [
                'bg-secondary-50',
                'text-secondary-700',
            ],
            Bleet::COLOR_SUCCESS => [
                'bg-success-50',
                'text-success-700',
            ],
            Bleet::COLOR_DANGER => [
                'bg-danger-50',
                'text-danger-700',
            ],
            Bleet::COLOR_WARNING => [
                'bg-warning-50',
                'text-warning-700',
            ],
            Bleet::COLOR_INFO => [
                'bg-info-50',
                'text-info-700',
            ],
            Bleet::COLOR_ACCENT => [
                'bg-accent-50',
                'text-accent-700',
            ],
        };
    }
}
