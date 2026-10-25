<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Field;

use Blackcube\Bleet\Traits\BleetColorTrait;
use Blackcube\Bleet\Traits\BleetFieldTrait;
use Blackcube\Bleet\Traits\BleetItemListTrait;
use Blackcube\BridgeForm\Field\Checkbox as BaseCheckbox;
use Blackcube\BridgeForm\Field\CheckboxList as BaseCheckboxList;

/**
 * The checkbox group styled with the Bleet colors.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class CheckboxList extends BaseCheckboxList
{
    use BleetColorTrait;
    use BleetFieldTrait;
    use BleetItemListTrait;

    /**
     * Each box of the list is dressed like Bleet::checkbox() (label, hint and error classes)
     */
    protected function makeCheckbox(): BaseCheckbox
    {
        return Checkbox::widget()
            ->color($this->color)
            ->bleetParts();
    }
}
