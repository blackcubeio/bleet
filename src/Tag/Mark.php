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
use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagContentTrait;

/**
 * The mark tag, highlighted in the Bleet colors.
 *
 * Usage:
 *   Bleet::mark('highlighted text')->render();
 *   Bleet::mark('important')->warning()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Mark extends NormalTag
{
    use TagContentTrait;
    use BleetTagTrait;
    use BleetColorSizeTrait;

    protected function getName(): string
    {
        return 'mark';
    }

    protected function defaultColor(): string
    {
        return Bleet::COLOR_WARNING;
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'px-1',
            'rounded',
            $this->bgColorClass(),
        ];
    }

    private function bgColorClass(): string
    {
        return match ($this->getColor()) {
            Bleet::COLOR_PRIMARY => 'bg-primary-200',
            Bleet::COLOR_SECONDARY => 'bg-secondary-200',
            Bleet::COLOR_SUCCESS => 'bg-success-200',
            Bleet::COLOR_DANGER => 'bg-danger-200',
            Bleet::COLOR_WARNING => 'bg-warning-200',
            Bleet::COLOR_INFO => 'bg-info-200',
            Bleet::COLOR_ACCENT => 'bg-accent-200',
        };
    }
}
