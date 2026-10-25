<?php

declare(strict_types=1);

/**
 * Frame of a modal answer: the centered card holding the header (icon, title, close button) and the content.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 *
 * @var string $title
 * @var string $content
 * @var string $icon
 * @var string $modalHeaderClass
 * @var string $iconContainerClass
 * @var string $iconClass
 * @var string $closeClass
 */

use Blackcube\Icons\Svg;
use Blackcube\Html\Html;

?>
<div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
    <div class="relative transform overflow-visible rounded-lg bg-white text-left shadow-xl sm:my-8 sm:w-full sm:max-w-lg">
<?php echo Html::openTag('div', [
    'class' => 'px-4 py-4 sm:px-6 ' . $modalHeaderClass,
]); ?>
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <?php echo Html::openTag('div', [
                'class' => $iconContainerClass . ' shrink-0 flex size-10 items-center justify-center rounded-full',
            ]); ?>
                <?php echo Html::tag('div', Svg::heroicon()->solid($icon)->addClass('size-6')->render(), [
                    'class' => $iconClass,
                ])->encode(false); ?>
            <?php echo Html::closeTag('div'); ?>
            <?php echo Html::tag('h3', $title, [
                'class' => 'text-lg font-medium text-white',
            ]); ?>
        </div>
        <div class="ml-3 flex h-7 items-center">
            <?php echo Html::button(Svg::heroicon()->solid('x-mark')->addClass('size-6')->render(), [
                'type' => 'button',
                'class' => 'relative rounded-md ' . $closeClass . ' hover:text-white focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-white cursor-pointer',
                'data-dialog' => 'close',
            ])->encode(false); ?>
        </div>
    </div>
<?php echo Html::closeTag('div'); ?>
        <?php echo $content; ?>
    </div>
</div>
