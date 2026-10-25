<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Traits;

use Blackcube\Bleet\Interfaces\WidgetInterface;
use Closure;

/**
 * Trait for capturing slot content with begin/end pattern
 *
 * Supports 4 modes for slot content:
 * - String: Direct HTML string
 * - Widget: Any WidgetInterface implementation
 * - Closure: Function that returns or echoes content
 * - Capture: begin/end pattern with output buffering
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait SlotCaptureTrait
{
    private array $captureStack = [];
    private array $slots = [];

    /**
     * Starts slot capture
     */
    protected function beginSlot(string $name): static
    {
        $new = clone $this;
        $new->captureStack[] = $name;
        ob_start();
        return $new;
    }

    /**
     * Ends the capture and stores it in the slot
     */
    protected function endSlot(): static
    {
        if (empty($this->captureStack) === true) {
            throw new \LogicException('No slot capture in progress');
        }

        $name = array_pop($this->captureStack);
        $content = ob_get_clean();

        $new = clone $this;
        $new->slots[$name] = $content;
        $new->captureStack = $this->captureStack;
        return $new;
    }

    /**
     * Gets slot content
     */
    protected function getSlot(string $name): ?string
    {
        return $this->slots[$name] ?? null;
    }

    /**
     * Resolves a slot to an HTML string
     */
    protected function renderSlot(
        string|WidgetInterface|Closure|null $slot,
        bool $encode = false
    ): string {
        $html = '';
        if ($slot instanceof Closure) {
            ob_start();
            $returned = $slot();
            $echoed = ob_get_clean();
            $html = $returned !== null ? (string) $returned : $echoed;
        } elseif ($slot instanceof WidgetInterface) {
            $html = $slot->render();
        } elseif ($slot !== null) {
            $html = $encode === true ? htmlspecialchars($slot, ENT_QUOTES, 'UTF-8') : $slot;
        }

        return $html;
    }
}
