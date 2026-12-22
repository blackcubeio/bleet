<?php

declare(strict_types=1);

/**
 * @copyright 2010-2027 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Enums;

/**
 * Primary actions of a dialog response (mutually exclusive), the DialogResponseAction of @blackcube/aurelia-kit
 *
 * @copyright 2010-2027 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
enum DialogResponseAction: string
{
    case Keep = 'keep';
    case Close = 'close';
    case RefreshAndClose = 'refreshAndClose';
}
