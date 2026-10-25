<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Enums;

/**
 * UI icons - values are Heroicons names (the icon templates of the Toaster widget)
 * Short names matching the colors (Info, Success, Warning, Danger)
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
