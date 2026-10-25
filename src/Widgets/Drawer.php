<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Html\Aurelia;
use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Traits\BleetAttributesTrait;
use Blackcube\Bleet\Traits\BleetExportableTrait;
use Blackcube\Html\Html;

/**
 * Drawer widget - Side panel (AJAX version)
 *
 * Usage:
 *   // Trigger with URL (uses default id 'drawer')
 *   Bleet::button('Details')->attributes(Bleet::drawer()->trigger('/api/user/1'))->render()
 *
 *   // Shell (once in layout)
 *   Bleet::drawer()->render()
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Drawer extends AbstractWidget
{
    use BleetAttributesTrait;
    use BleetExportableTrait;
    use RenderViewTrait;

    protected string $color = Bleet::COLOR_PRIMARY;

    private string $id;
    private ?string $loadError = null;
    private ?string $submitError = null;

    public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Text of the danger toast shown when the content cannot be loaded (no toast when unset)
     */
    public function loadError(string $text): self
    {
        $new = clone $this;
        $new->loadError = $text;
        return $new;
    }

    /**
     * Text of the danger toast shown when a form of the drawer cannot be posted (no toast when unset)
     */
    public function submitError(string $text): self
    {
        $new = clone $this;
        $new->submitError = $text;
        return $new;
    }

    /**
     * Export for EA, AJAX
     * @return array<string, mixed>
     */
    public function asArray(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    /**
     * Attributes triggering the drawer opening
     * @param string|null $url URL AJAX a charger (optionnel)
     * @return array<string, string>
     */
    public function trigger(?string $url = null): array
    {
        $options = [
            'id' => $this->id,
        ];
        if ($url !== null) {
            $options['url'] = $url;
        }
        return ['bleet-modal-trigger' => Aurelia::attributesCustomAttribute($options)];
    }

    /**
     * Renders the bleet-dialog of this drawer (once per drawer id), with its loader slot.
     * The content comes from the server response, the whole HTML of the side panel.
     * The classes (widget ones, class(), addClass(), removeClass()) go to the <dialog>, not to its host.
     */
    public function render(): string
    {
        $dialogAttributes = $this->prepareTagAttributes([
            'id' => $this->id,
            'data-dialog-class' => implode(' ', $this->prepareTagClasses($this->prepareClasses())),
            'data-dialog-show' => 'translate-x-0',
            'data-dialog-hide' => 'translate-x-full',
        ]);
        unset($dialogAttributes['class']);
        if ($this->loadError !== null) {
            $dialogAttributes['load-error'] = $this->loadError;
        }
        if ($this->submitError !== null) {
            $dialogAttributes['submit-error'] = $this->submitError;
        }

        return $this->renderView('drawer', ['dialogAttributes' => $dialogAttributes]);
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'fixed',
            'inset-0',
            'z-50',
            'size-auto',
            'max-h-none',
            'max-w-none',
            'overflow-hidden',
            'backdrop:bg-transparent',
            'bg-transparent',
            'transform',
            'translate-x-full',
            'transition',
            'ease-in-out',
            'duration-300',
        ];
    }
}
