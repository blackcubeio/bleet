<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tag;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Traits\BleetListTrait;
use Blackcube\Bleet\Traits\BleetColorSizeTrait;
use Blackcube\Bleet\Traits\BleetTagTrait;
use Blackcube\Html\Tag\Ul as BaseUl;

/**
 * The ul tag with the Bleet colors and sizes.
 *
 * Usage:
 *   Bleet::ul(['Item 1', 'Item 2'])->render();
 *   Bleet::ul(['Item 1', 'Item 2'])->sm()->primary()->render();
 *   Bleet::ul([
 *       'Plain item',
 *       ['With icon', ['solid' => 'check-circle']],
 *       ['Color override', ['solid' => 'x-circle', 'color' => 'danger']],
 *   ])->success()->render();
 *   Bleet::ul()->addItem(Bleet::listItem('Text')->solid('check-circle'))->success()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Ul extends BaseUl
{
    use BleetTagTrait;
    use BleetColorSizeTrait;
    use BleetListTrait;

    protected function defaultColor(): string
    {
        return Bleet::COLOR_SECONDARY;
    }

    protected function listStyleClass(): string
    {
        return 'list-disc';
    }
}
