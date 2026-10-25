<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tag;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Traits\BleetColorSizeTrait;
use Blackcube\Bleet\Traits\BleetTagTrait;
use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagContentTrait;

/**
 * The abbr tag, an abbreviation with its meaning in the title, underlined in the Bleet colors.
 *
 * Usage:
 *   Bleet::abbr('HTML', 'HyperText Markup Language')->render();
 *   Bleet::abbr('CSS', 'Cascading Style Sheets')->primary()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Abbr extends NormalTag
{
    use TagContentTrait;
    use BleetTagTrait;
    use BleetColorSizeTrait;

    /**
     * The full meaning of the abbreviation
     */
    public function title(?string $title): static
    {
        $new = clone $this;
        $new->attributes['title'] = $title;
        return $new;
    }

    protected function getName(): string
    {
        return 'abbr';
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'cursor-help',
            'border-b',
            'border-dotted',
            $this->borderColorClass(),
        ];
    }

    private function borderColorClass(): string
    {
        return match ($this->getColor()) {
            Bleet::COLOR_PRIMARY => 'border-primary-400',
            Bleet::COLOR_SECONDARY => 'border-secondary-400',
            Bleet::COLOR_SUCCESS => 'border-success-400',
            Bleet::COLOR_DANGER => 'border-danger-400',
            Bleet::COLOR_WARNING => 'border-warning-400',
            Bleet::COLOR_INFO => 'border-info-400',
            Bleet::COLOR_ACCENT => 'border-accent-400',
        };
    }
}
