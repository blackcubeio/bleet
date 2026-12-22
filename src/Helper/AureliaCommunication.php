<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Helper;

use Blackcube\Bleet\Enums\AjaxifyAction;
use Blackcube\Bleet\Enums\DialogResponseAction;
use Blackcube\Bleet\Enums\UiToastIcon;
use Blackcube\Bleet\Enums\UiLevel;

/**
 * Class to build communication data for Aurelia frontend.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class AureliaCommunication
{
    public const ACTION = 'action';
    public const TOAST = 'toast';
    public const AJAXIFY = 'ajaxify';
    public const DIALOG = 'dialog';

    /**
     * A toast of the blak-toaster: its level picks the template the Toaster widget renders for it, and its icon.
     */
    public static function toast(string $title = '', string $content = '', UiLevel $level = UiLevel::Info, int $duration = 5000): array
    {
        switch ($level) {
            case UiLevel::Success:
                $icon = UiToastIcon::Success;
                break;
            case UiLevel::Warning:
                $icon = UiToastIcon::Warning;
                break;
            case UiLevel::Danger:
                $icon = UiToastIcon::Danger;
                break;
            default:
                $icon = UiToastIcon::Info;
                break;
        }
        return [
            self::TOAST => [
                'title' => $title,
                'content' => $content,
                'level' => $level->value,
                'icon' => $icon->value,
                'duration' => $duration,
            ],
        ];
    }

    public static function ajaxify(string $id, ?string $url = null, AjaxifyAction $action = AjaxifyAction::Refresh, ?string $method = null): array
    {
        $data = [
            'id' => $id,
            'url' => $url,
            'action' => $action->value,
        ];
        if ($method !== null) {
            $data['method'] = $method;
        }
        return [
            self::AJAXIFY => $data,
        ];
    }

    public static function dialog(DialogResponseAction $action = DialogResponseAction::Close): array
    {
        return [
            self::ACTION => $action->value,
        ];
    }

    /**
     * Response of a blak-dialog (modal, drawer): $content is the whole HTML of the dialog.
     */
    public static function dialogContent(string $content): array
    {
        return [
            'content' => $content,
        ];
    }
}