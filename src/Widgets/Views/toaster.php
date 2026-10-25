<?php

declare(strict_types=1);

/**
 * Fixed container at top right for all toasts.
 * The bleet-toaster attribute clones the toast template of the requested level
 * and the icon template of the requested icon.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 *
 * @var array $containerAttributes
 * @var string|null $closeLabel
 * @var array<string, array{card: string[], icon: string[], text: string[], button: string[]}> $toastClasses
 * @var string[] $icons
 */

use Blackcube\Icons\Svg;
use Blackcube\Html\Html;

?>
<?php echo Html::openTag('div', $containerAttributes); ?>
<?php foreach ($toastClasses as $level => $classes): ?>
    <?php echo Html::openTag('template', ['data-toaster' => $level]); ?>
        <?php echo Html::openTag('div', [
            'class' => [
                'w-90',
                'max-w-full',
                'translate-x-full',
                'opacity-0',
                'transition-all',
                'duration-500',
                'ease-in-out',
                'pointer-events-auto',
            ],
            'data-toaster-show' => 'translate-x-0 opacity-100',
            'data-toaster-hide' => 'translate-x-full opacity-0',
        ]); ?>
            <?php echo Html::openTag('div', [
                'class' => [
                    'rounded-md',
                    'border-l-4',
                    'p-4',
                    'shadow-lg',
                    ...$classes['card'],
                ],
            ]); ?>
                <div class="flex">
                    <?php echo Html::openTag('div', [
                        'data-toaster' => 'icon',
                        'class' => [
                            'shrink-0',
                            ...$classes['icon'],
                        ],
                    ]); ?>
                    <?php echo Html::closeTag('div'); ?>
                    <div class="ml-3 flex-1">
                        <?php echo Html::openTag('p', [
                            'data-toaster' => 'title',
                            'class' => [
                                'mb-2',
                                'text-sm',
                                'font-medium',
                                ...$classes['text'],
                            ],
                        ]); ?>
                        <?php echo Html::closeTag('p'); ?>
                        <?php echo Html::openTag('div', [
                            'data-toaster' => 'content',
                            'class' => [
                                'text-sm',
                                ...$classes['text'],
                            ],
                        ]); ?>
                        <?php echo Html::closeTag('div'); ?>
                    </div>
                    <div class="ml-auto pl-3">
                        <?php echo Html::openTag('button', [
                            'type' => 'button',
                            'data-toaster' => 'close',
                            'class' => [
                                'inline-flex',
                                'rounded-md',
                                'cursor-pointer',
                                ...$classes['button'],
                            ],
                        ]); ?>
                            <?php if ($closeLabel !== null): ?>
                                <?php echo Html::tag('span', $closeLabel, ['class' => 'sr-only']); ?>
                            <?php endif; ?>
                            <?php echo Svg::heroicon()->solid('x-mark')->addClass('size-5'); ?>
                        <?php echo Html::closeTag('button'); ?>
                    </div>
                </div>
            <?php echo Html::closeTag('div'); ?>
        <?php echo Html::closeTag('div'); ?>
    <?php echo Html::closeTag('template'); ?>
<?php endforeach; ?>
<?php foreach ($icons as $icon): ?>
    <?php echo Html::openTag('template', ['data-toaster' => 'icon-' . $icon]); ?>
        <?php echo Svg::heroicon()->solid($icon)->addClass('size-5'); ?>
    <?php echo Html::closeTag('template'); ?>
<?php endforeach; ?>
<?php echo Html::closeTag('div'); ?>
