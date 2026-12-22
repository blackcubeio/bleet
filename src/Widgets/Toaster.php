<?php

declare(strict_types=1);

/**
 * @copyright 2010-2027 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Enums\UiToastIcon;
use Blackcube\Bleet\Enums\UiLevel;
use Blackcube\Bleet\Traits\BleetAttributesTrait;
use Blackcube\Bleet\Traits\BleetColorTrait;

/**
 * Toaster widget - Container for toast notifications
 *
 * Generates the fixed container (top-right) that holds all dynamically created toasts,
 * with one toast template per level (UiLevel, in the color of the same name) and one icon
 * template per icon: the blak-toaster attribute clones them, it holds no markup of its own.
 * Toasts are added via the blak-toast (page load) and blak-toaster-trigger (click)
 * attributes, or by publishing on the toaster channel.
 *
 * Usage (once in layout):
 *   <?php echo Bleet::toaster()->render(); ?>
 *
 * @copyright 2010-2027 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Toaster extends AbstractWidget
{
    use BleetAttributesTrait;
    use BleetColorTrait;
    use RenderViewTrait;

    protected string $color = Bleet::COLOR_PRIMARY;

    private ?string $closeLabel = null;

    /**
     * Screen reader text of the close button of the toasts (no text when unset)
     */
    public function closeLabel(string $text): self
    {
        $new = clone $this;
        $new->closeLabel = $text;
        return $new;
    }

    public function render(): string
    {
        return $this->renderView('toaster', $this->prepareViewParams());
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'fixed',
            'inset-auto',
            'top-4',
            'right-0',
            'z-70',
            'm-0',
            'p-0',
            'pr-4',
            'border-0',
            'bg-transparent',
            'overflow-visible',
            'flex',
            'flex-col',
            'gap-4',
            'pointer-events-none',
        ];
    }

    private function prepareViewParams(): array
    {
        $containerAttributes = $this->prepareTagAttributes([
            'blak-toaster' => true,
            'popover' => 'manual',
        ], $this->prepareClasses());

        $toastClasses = [];
        foreach (UiLevel::cases() as $level) {
            switch ($level) {
                case UiLevel::Success:
                    $levelColor = Bleet::COLOR_SUCCESS;
                    break;
                case UiLevel::Warning:
                    $levelColor = Bleet::COLOR_WARNING;
                    break;
                case UiLevel::Danger:
                    $levelColor = Bleet::COLOR_DANGER;
                    break;
                default:
                    $levelColor = Bleet::COLOR_INFO;
                    break;
            }
            $toastClasses[$level->value] = $this->color($levelColor)->prepareToastClasses();
        }

        $icons = [];
        foreach (UiToastIcon::cases() as $icon) {
            $icons[] = $icon->value;
        }

        return [
            'containerAttributes' => $containerAttributes,
            'closeLabel' => $this->closeLabel,
            'toastClasses' => $toastClasses,
            'icons' => $icons,
        ];
    }

    /**
     * Classes of one toast for the current color.
     *
     * @return array{card: string[], icon: string[], text: string[], button: string[]}
     */
    private function prepareToastClasses(): array
    {
        return [
            'card' => [
                $this->borderColorClass(),
                $this->bgLightColorClass(),
            ],
            'icon' => [$this->textMutedColorClass()],
            'text' => [$this->textColorClass()],
            'button' => [
                $this->bgLightColorClass(),
                $this->textMutedColorClass(),
                $this->bgLightHoverColorClass(),
            ],
        ];
    }
}
