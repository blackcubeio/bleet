<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Enums\DialogType;
use Blackcube\Bleet\Enums\UiIcon;
use Blackcube\Bleet\Traits\BleetColorTrait;

/**
 * DialogFrame widget - the whole HTML of a dialog answer
 *
 * The header (title and close button [data-dialog=close], in the color of the widget; for a modal, the
 * icon of that color) and the content, laid out as a centered card (DialogType::Modal, Bleet::modal())
 * or a side panel (DialogType::Drawer, Bleet::drawer()). It is the content that
 * AureliaCommunication::dialogContent() sends to the bleet-dialog.
 *
 * Usage:
 *   AureliaCommunication::dialogContent(
 *       Bleet::dialogFrame(DialogType::Modal)->title('Deletion')->danger()->content($content)->render()
 *   )
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class DialogFrame extends AbstractWidget
{
    use BleetColorTrait;
    use RenderViewTrait;

    protected string $color = Bleet::COLOR_PRIMARY;

    private string $title = '';
    private string $content = '';

    public function __construct(
        private readonly DialogType $type,
    ) {
    }

    /**
     * Sets the title of the header (encoded)
     */
    public function title(string $title): self
    {
        $new = clone $this;
        $new->title = $title;
        return $new;
    }

    /**
     * Sets the content of the dialog (HTML, rendered as is)
     */
    public function content(string $content): self
    {
        $new = clone $this;
        $new->content = $content;
        return $new;
    }

    public function render(): string
    {
        switch ($this->type) {
            case DialogType::Drawer:
                $view = 'dialog-frame-drawer';
                break;
            default:
                $view = 'dialog-frame-modal';
                break;
        }
        return $this->renderView($view, $this->prepareViewParams());
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [];
    }

    /**
     * The texts and the classes of the color, the view only places them
     */
    private function prepareViewParams(): array
    {
        switch ($this->color) {
            case Bleet::COLOR_SUCCESS:
                $icon = UiIcon::Success;
                break;
            case Bleet::COLOR_WARNING:
                $icon = UiIcon::Warning;
                break;
            case Bleet::COLOR_DANGER:
                $icon = UiIcon::Danger;
                break;
            default:
                $icon = UiIcon::Info;
                break;
        }
        return [
            'title' => $this->title,
            'content' => $this->content,
            'icon' => $icon->value,
            'modalHeaderClass' => $this->bgColorClass(),
            'drawerHeaderClass' => $this->bgStrongColorClass(),
            'iconContainerClass' => $this->bgIconContainerColorClass(),
            'iconClass' => $this->textIconColorClass(),
            'closeClass' => $this->textOnBgColorClass(),
        ];
    }
}
