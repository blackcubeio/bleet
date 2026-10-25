<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Traits;

use Blackcube\Bleet\Bleet;
use InvalidArgumentException;

/**
 * The Bleet color and size of a tag, with their defaults per component.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait BleetColorSizeTrait
{
    protected ?string $color = null;
    protected ?string $size = null;

    public function getColor(): string
    {
        return $this->color ?? $this->defaultColor();
    }

    public function getSize(): string
    {
        return $this->size ?? $this->defaultSize();
    }

    public function color(string $color): static
    {
        if (in_array($color, Bleet::COLORS, true) === false) {
            throw new InvalidArgumentException(
                sprintf('Invalid color "%s". Valid: %s', $color, implode(', ', Bleet::COLORS))
            );
        }

        $new = clone $this;
        $new->color = $color;
        return $new;
    }

    public function size(string $size): static
    {
        if (in_array($size, Bleet::SIZES, true) === false) {
            throw new InvalidArgumentException(
                sprintf('Invalid size "%s". Valid: %s', $size, implode(', ', Bleet::SIZES))
            );
        }

        $new = clone $this;
        $new->size = $size;
        return $new;
    }

    public function primary(): static
    {
        return $this->color(Bleet::COLOR_PRIMARY);
    }

    public function secondary(): static
    {
        return $this->color(Bleet::COLOR_SECONDARY);
    }

    public function success(): static
    {
        return $this->color(Bleet::COLOR_SUCCESS);
    }

    public function danger(): static
    {
        return $this->color(Bleet::COLOR_DANGER);
    }

    public function warning(): static
    {
        return $this->color(Bleet::COLOR_WARNING);
    }

    public function info(): static
    {
        return $this->color(Bleet::COLOR_INFO);
    }

    public function accent(): static
    {
        return $this->color(Bleet::COLOR_ACCENT);
    }

    public function xs(): static
    {
        return $this->size(Bleet::SIZE_XS);
    }

    public function sm(): static
    {
        return $this->size(Bleet::SIZE_SM);
    }

    public function md(): static
    {
        return $this->size(Bleet::SIZE_MD);
    }

    public function lg(): static
    {
        return $this->size(Bleet::SIZE_LG);
    }

    public function xl(): static
    {
        return $this->size(Bleet::SIZE_XL);
    }

    /**
     * The color of the component when the caller sets none.
     */
    protected function defaultColor(): string
    {
        return Bleet::COLOR_PRIMARY;
    }

    /**
     * The size of the component when the caller sets none.
     */
    protected function defaultSize(): string
    {
        return Bleet::SIZE_MD;
    }
}
