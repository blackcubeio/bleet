<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Traits;

use Blackcube\Html\Aurelia;
use RuntimeException;
use Blackcube\Html\Html;

/**
 * Trait for the high level Aurelia helpers (overlay, tabs, pager, burger, menu)
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait BleetAureliaTrait
{
    private static bool $overlayRendered = false;

    /**
     * Generates the bleet-overlay backdrop of modals and drawers, hidden until a modal or a drawer opens.
     *
     * @param array<string, mixed> $options HTML options
     * @return string
     * @throws RuntimeException If called more than once
     */
    public static function overlay(array $options = []): string
    {
        if (self::$overlayRendered) {
            throw new RuntimeException('overlay() can only be called once per page.');
        }
        self::$overlayRendered = true;

        $existingClasses = $options['class'] ?? [];
        if (is_string($existingClasses) === true) {
            $existingClasses = explode(' ', $existingClasses);
        }
        $options['class'] = implode(' ', array_merge(
            $existingClasses,
            [
                'fixed',
                'inset-0',
                'bg-black/70',
                'z-40',
                'lg:z-60',
                'opacity-0',
                'transition-opacity',
                'duration-300',
            ]
        ));
        $options['data-overlay-show'] = 'opacity-100';
        $options['data-overlay-hide'] = 'opacity-0';

        $attributes = Aurelia::attributesCustomElement($options);
        $attributes['bleet-overlay'] = true;
        $attributes['hidden'] = true;

        return Html::tag('div', '', $attributes)->render();
    }

    /**
     * Reset overlay rendered flag (useful for testing)
     */
    public static function resetOverlay(): void
    {
        self::$overlayRendered = false;
    }

    /**
     * Attribute for tabs handling
     *
     * @param array<string, mixed>|string $options
     * @return array<string, string>
     */
    public static function tabs(array|string $options = ''): array
    {
        return ['bleet-tabs' => is_string($options) === true ? $options : Aurelia::attributesCustomAttribute($options)];
    }

    /**
     * Attribute for pager handling
     *
     * @param array<string, mixed>|string $options
     * @return array<string, string>
     */
    public static function pager(array|string $options = ''): array
    {
        return ['bleet-pager' => is_string($options) === true ? $options : Aurelia::attributesCustomAttribute($options)];
    }

    /**
     * Attribute for burger menu handling
     *
     * @param array<string, mixed>|string $options
     * @return array<string, string>
     */
    public static function burger(array|string $options = ''): array
    {
        return ['bleet-burger' => is_string($options) === true ? $options : Aurelia::attributesCustomAttribute($options)];
    }

    /**
     * Attribute for menu handling
     *
     * @param array<string, mixed>|string $options
     * @return array<string, string>
     */
    public static function menu(array|string $options = ''): array
    {
        return ['bleet-menu' => is_string($options) === true ? $options : Aurelia::attributesCustomAttribute($options)];
    }

    /**
     * Attribute of a code block host for the prismjs bridge: the view posts data-prismjs="code" on the code
     * element and data-prismjs="copy" on the copy button.
     *
     * @return array<string, string>
     */
    public static function prismjs(string $language): array
    {
        return ['bleet-prismjs' => $language];
    }
}
