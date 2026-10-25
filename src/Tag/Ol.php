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
use Blackcube\Html\Tag\Ol as BaseOl;

/**
 * The ol tag with the Bleet colors and sizes.
 *
 * Usage:
 *   Bleet::ol(['Step 1', 'Step 2'])->render();
 *   Bleet::ol(['Step 1', 'Step 2'])->sm()->primary()->render();
 *   Bleet::ol()->addItem(Bleet::listItem('Text')->solid('check-circle'))->success()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Ol extends BaseOl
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
        return 'list-decimal';
    }
}
