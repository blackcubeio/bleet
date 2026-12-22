<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Enums;

/**
 * Icon of a dialog, the UiIcon of @blackcube/aurelia-kit: values are Heroicons names, one per level (Info,
 * Success, Warning, Danger); a toast takes a UiToastIcon
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
enum UiIcon: string
{
    case Info = 'information-circle';
    case Success = 'check-circle';
    case Warning = 'exclamation-triangle';
    case Danger = 'x-circle';
}
