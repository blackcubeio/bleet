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
 * The ins tag, inserted text in the Bleet colors.
 *
 * Usage:
 *   Bleet::ins('inserted text')->render();
 *   Bleet::ins('new price')->datetime('2025-01-15')->render();
 *   Bleet::ins('content')->cite('https://example.com/changelog')->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Ins extends NormalTag
{
    use TagContentTrait;
    use BleetTagTrait;
    use BleetColorSizeTrait;

    /**
     * The date and time of the insertion (ISO 8601)
     */
    public function datetime(?string $datetime): static
    {
        $new = clone $this;
        $new->attributes['datetime'] = $datetime;
        return $new;
    }

    /**
     * The URL explaining the insertion
     */
    public function cite(?string $cite): static
    {
        $new = clone $this;
        $new->attributes['cite'] = $cite;
        return $new;
    }

    protected function getName(): string
    {
        return 'ins';
    }

    protected function defaultColor(): string
    {
        return Bleet::COLOR_SUCCESS;
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [
            'no-underline',
            $this->textColorClass(),
        ];
    }

    private function textColorClass(): string
    {
        return match ($this->getColor()) {
            Bleet::COLOR_PRIMARY => 'text-primary-700',
            Bleet::COLOR_SECONDARY => 'text-secondary-700',
            Bleet::COLOR_SUCCESS => 'text-success-700',
            Bleet::COLOR_DANGER => 'text-danger-700',
            Bleet::COLOR_WARNING => 'text-warning-700',
            Bleet::COLOR_INFO => 'text-info-700',
            Bleet::COLOR_ACCENT => 'text-accent-700',
        };
    }
}
