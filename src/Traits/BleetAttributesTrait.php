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
 * Provides homogeneous HTML attribute management for Bleet widgets.
 *
 * Mirrors the Blackcube\Html\Tag\Base\Tag API:
 * - attribute(), attributes() (replace), addAttributes() (merge), unionAttributes() (union)
 * - id(), addClass(), class() (replace), removeClass(), addStyle(), removeStyle()
 *
 * Attributes target the **main HTML element** of the widget. The widget gives its own attributes and classes to
 * prepareTagAttributes() / prepareTagClasses(), which apply the same rule everywhere:
 * - class() replaces every class, the widget ones included; class() without argument leaves none
 * - addClass() adds to the widget classes
 * - removeClass() removes classes, the widget ones included
 * - an attribute set by the caller wins over the widget one; null removes it (Yii does not render null)
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait BleetAttributesTrait
{
    private array $tagAttributes = [];

    /**
     * Has the caller replaced the component classes?
     *
     * class() and the replacing setters of the widgets set it; the adding
     * setters - addClass() - leave it alone: they add to the standard styling
     * instead of erasing it.
     */
    protected bool $classesReplaced = false;

    /**
     * @var string[] classes removed by removeClass(), applied after every other class
     */
    private array $removedClasses = [];

    /**
     * Set an attribute value.
     */
    public function attribute(string $name, mixed $value): static
    {
        $new = clone $this;
        $new->tagAttributes[$name] = $value;
        return $new;
    }

    /**
     * Replace all attributes with a new set.
     */
    public function attributes(array $attributes): static
    {
        $new = clone $this;
        $new->tagAttributes = $attributes;
        return $new;
    }

    /**
     * Merge attributes into existing ones (new values win on conflict).
     */
    public function addAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->tagAttributes = array_merge($new->tagAttributes, $attributes);
        return $new;
    }

    /**
     * Union attributes with existing ones (existing values win on conflict).
     */
    public function unionAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->tagAttributes += $attributes;
        return $new;
    }

    /**
     * Set the tag ID.
     */
    public function id(?string $id): static
    {
        $new = clone $this;
        $new->tagAttributes['id'] = $id;
        return $new;
    }

    /**
     * Add one or more CSS classes.
     */
    public function addClass(BackedEnum|string|null ...$class): static
    {
        $new = clone $this;
        Html::addCssClass($new->tagAttributes, $class);
        return $new;
    }

    /**
     * Replace CSS classes with a new set.
     */
    public function class(BackedEnum|string|null ...$class): static
    {
        $new = clone $this;
        $new->classesReplaced = true;
        unset($new->tagAttributes['class']);
        Html::addCssClass($new->tagAttributes, $class);
        return $new;
    }

    /**
     * Remove one or more CSS classes, the widget ones included (Html::removeCssClass).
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
     * Add CSS inline styles.
     */
    public function addStyle(array|string $style, bool $overwrite = true): static
    {
        $new = clone $this;
        Html::addCssStyle($new->tagAttributes, $style, $overwrite);
        return $new;
    }

    /**
     * Remove CSS inline styles.
     */
    public function removeStyle(string|array $properties): static
    {
        $new = clone $this;
        Html::removeCssStyle($new->tagAttributes, $properties);
        return $new;
    }

    /**
     * @return array Raw user-defined attributes
     */
    protected function getTagAttributes(): array
    {
        return $this->tagAttributes;
    }

    /**
     * Merge user attributes on top of widget defaults.
     * - Classes: see prepareTagClasses(); a 'class' entry of $defaults counts as a widget class
     * - Everything else: user values override defaults
     *
     * @param array $defaults Widget-specific default attributes (e.g., ['title' => $this->title])
     * @param array $defaultClasses Widget classes (prepareClasses())
     * @return array Merged attributes ready for rendering
     */
    protected function prepareTagAttributes(array $defaults = [], array $defaultClasses = []): array
    {
        $tagAttributes = $this->tagAttributes;
        unset($tagAttributes['class']);

        $widgetClasses = [];
        if (isset($defaults['class']) === true) {
            Html::addCssClass($widgetClasses, $defaults['class']);
            unset($defaults['class']);
        }
        Html::addCssClass($widgetClasses, $defaultClasses);

        $attributes = array_merge($defaults, $tagAttributes);
        $classes = $this->prepareTagClasses((array) ($widgetClasses['class'] ?? []));
        if ($classes !== []) {
            $attributes['class'] = $classes;
        }

        return $attributes;
    }

    /**
     * Final classes of the main element: the widget classes unless class() replaced them, then the caller classes
     * (addClass() / class()), minus the removeClass() ones. For a widget whose classes do not go on the tag itself
     * (a dialog, a view).
     *
     * @param array $defaultClasses Widget classes
     * @return string[]
     */
    protected function prepareTagClasses(array $defaultClasses = []): array
    {
        $attributes = [];
        if ($this->classesReplaced === false) {
            Html::addCssClass($attributes, $defaultClasses);
        }
        if (isset($this->tagAttributes['class']) === true) {
            Html::addCssClass($attributes, $this->tagAttributes['class']);
        }
        if ($this->removedClasses !== []) {
            Html::removeCssClass($attributes, $this->removedClasses);
        }

        $classes = $attributes['class'] ?? [];
        if (is_string($classes) === true) {
            $classes = preg_split('/\s+/', $classes, -1, PREG_SPLIT_NO_EMPTY);
        }

        return array_values($classes);
    }
}
