<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Traits;

use BackedEnum;
use Blackcube\Html\Html;

/**
 * The component classes on a blackcube/html tag.
 *
 * The classes go on the tag in prepareAttributes(), the hook the tag base calls before rendering its
 * attributes. The caller keeps the last word, as on every Bleet widget: class() replaces the component
 * classes, addClass() adds to them, removeClass() removes some, the component ones included.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait BleetTagTrait
{
    /**
     * Has the caller replaced the component classes?
     */
    protected bool $classesReplaced = false;

    /**
     * @var string[] classes removed by removeClass(), applied after every other class
     */
    protected array $removedClasses = [];

    /**
     * Replace the classes, the component ones included.
     */
    public function class(BackedEnum|string|null ...$class): static
    {
        $new = parent::class(...$class);
        $new->classesReplaced = true;
        return $new;
    }

    /**
     * Remove one or more classes, the component ones included.
     */
    public function removeClass(string ...$class): static
    {
        $new = clone $this;
        $new->removedClasses = [
            ...$new->removedClasses,
            ...$class,
        ];
        return $new;
    }

    /**
     * The component classes, then the caller ones, minus the removed ones.
     */
    protected function prepareAttributes(): void
    {
        $classes = [];
        if ($this->classesReplaced === false) {
            Html::addCssClass($classes, $this->prepareClasses());
        }
        if (isset($this->attributes['class']) === true) {
            Html::addCssClass($classes, $this->attributes['class']);
        }
        if ($this->removedClasses !== []) {
            Html::removeCssClass($classes, $this->removedClasses);
        }

        if (isset($classes['class']) === true) {
            $this->attributes['class'] = $classes['class'];
        } else {
            unset($this->attributes['class']);
        }
    }

    /**
     * The classes of the component.
     *
     * @return string[]
     */
    abstract protected function prepareClasses(): array;
}
