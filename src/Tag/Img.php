<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tag;

use Blackcube\Bleet\Traits\BleetTagTrait;
use Blackcube\Html\Tag\Img as BaseImg;

/**
 * The img tag, fluid height, optionally rounded.
 *
 * Usage:
 *   Bleet::img('/path/to/image.jpg', 'Description')->render();
 *   Bleet::img('/path/to/image.jpg', 'Description')->rounded()->render();
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Img extends BaseImg
{
    use BleetTagTrait;

    private bool $rounded = false;

    public function rounded(bool $rounded = true): static
    {
        $new = clone $this;
        $new->rounded = $rounded;
        return $new;
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        $classes = [
            'h-auto',
        ];
        if ($this->rounded === true) {
            $classes[] = 'rounded-lg';
        }
        return $classes;
    }
}
