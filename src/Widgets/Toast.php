<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Html\Aurelia;
use Blackcube\Bleet\Enums\UiToastIcon;
use Blackcube\Bleet\Enums\UiLevel;
use Blackcube\Bleet\Traits\BleetAttributesTrait;
use Blackcube\Bleet\Traits\BleetExportableTrait;
use InvalidArgumentException;
use Blackcube\Html\Html;

/**
 * Toast widget - Trigger toast notifications
 *
 * Usage - Toast on page load:
 *   <?php echo Bleet::toast()->success()->title('Success')->content('Action successful')->render(); ?>
 *
 * Usage - Toast trigger attribute on button:
 *   <?php echo Bleet::button('Save')->attributes(Bleet::toast()->success()->content('Saved!')->trigger()); ?>
 *
 * The level (UiLevel) is set by level() or by the shortcuts info(), success(), warning(), danger();
 * a color that is no level (primary, secondary, accent) is refused.
 *
 * Icons are auto-selected based on level:
 * - success -> check-circle
 * - danger -> x-circle
 * - warning -> exclamation-triangle
 * - info -> information-circle
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Toast extends AbstractWidget
{
    use BleetAttributesTrait;
    use BleetExportableTrait;

    private UiLevel $level = UiLevel::Info;
    private ?string $id = null;
    private ?string $title = null;
    private string $content = '';
    private int $duration = 0;
    private ?string $icon = null;

    /**
     * Sets the level of the toast: the template of the toaster it is rendered with, and its icon
     */
    public function level(UiLevel $level): self
    {
        $new = clone $this;
        $new->level = $level;
        return $new;
    }

    /**
     * The shortcuts info(), success(), warning(), danger() give the level of the same name:
     * a color that is no level is refused
     */
    public function color(string $color): static
    {
        $level = UiLevel::tryFrom($color);
        if ($level === null) {
            $levels = array_column(UiLevel::cases(), 'value');
            throw new InvalidArgumentException(
                sprintf('Invalid toast level "%s". Valid: %s', $color, implode(', ', $levels))
            );
        }
        return $this->level($level);
    }

    /**
     * Definit l'ID du toast
     */
    public function id(string $id): self
    {
        $new = clone $this;
        $new->id = $id;
        return $new;
    }

    /**
     * Definit the title du toast
     */
    public function title(string $title): self
    {
        $new = clone $this;
        $new->title = $title;
        return $new;
    }

    /**
     * Definit the content du toast
     */
    public function content(string $content): self
    {
        $new = clone $this;
        $new->content = $content;
        return $new;
    }

    /**
     * Sets the delay before auto closing (in ms, 0 = no auto close)
     */
    public function duration(int $duration): self
    {
        $new = clone $this;
        $new->duration = $duration;
        return $new;
    }

    /**
     * Definit l'icone manuellement (override auto-selection)
     */
    public function icon(UiToastIcon|string $icon): self
    {
        $new = clone $this;
        $new->icon = $icon instanceof UiToastIcon ? $icon->value : $icon;
        return $new;
    }

    /**
     * Export for EA, AJAX, attributs
     * @return array<string, mixed>
     */
    public function asArray(): array
    {
        switch ($this->level) {
            case UiLevel::Success:
                $levelIcon = UiToastIcon::Success;
                break;
            case UiLevel::Warning:
                $levelIcon = UiToastIcon::Warning;
                break;
            case UiLevel::Danger:
                $levelIcon = UiToastIcon::Danger;
                break;
            default:
                $levelIcon = UiToastIcon::Info;
                break;
        }
        $data = [
            'level' => $this->level->value,
            'content' => $this->content,
            'icon' => $this->icon ?? $levelIcon->value,
        ];

        if ($this->id !== null) {
            $data['id'] = $this->id;
        }
        if ($this->title !== null) {
            $data['title'] = $this->title;
        }
        if ($this->duration > 0) {
            $data['duration'] = $this->duration;
        }

        return $data;
    }

    /**
     * Attributes triggering a toast on click
     * @return array<string, string>
     */
    public function trigger(): array
    {
        return ['blak-toaster-trigger' => Aurelia::attributesCustomAttribute($this->asArray())];
    }

    /**
     * Render invisible element (the blak-toast attribute publishes the toast on page load)
     */
    public function render(): string
    {
        return Html::tag('div', '', $this->prepareTagAttributes([
            'hidden' => true,
            'blak-toast' => Aurelia::attributesCustomAttribute($this->asArray()),
        ]))->render();
    }

    /**
     * @deprecated Use trigger() instead
     * @return array<string, string>
     */
    public function toAttribute(): array
    {
        return $this->trigger();
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [];
    }
}
