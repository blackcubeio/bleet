<?php

declare(strict_types=1);

/**
 * Frame of a drawer answer: the side panel with a fixed header (title, close button) and a scrollable content.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 *
 * @var string $title
 * @var string $content
 * @var string $drawerHeaderClass
 * @var string $closeClass
 */

use Blackcube\Icons\Svg;
use Blackcube\Html\Html;

?>
<div class="absolute inset-0 pl-10 sm:pl-16 overflow-hidden">
    <div class="ml-auto flex flex-col h-full w-full sm:w-2/3 sm:min-w-md transform bg-white shadow-xl">
        <div class="shrink-0">
<?php echo Html::openTag('div', [
    'class' => 'px-4 py-6 sm:px-6 ' . $drawerHeaderClass,
]); ?>
    <div class="flex items-center justify-between">
        <?php echo Html::tag('h3', $title, [
            'class' => 'text-lg font-medium text-white',
        ]); ?>
        <div class="ml-3 flex h-7 items-center">
            <?php echo Html::button(Svg::heroicon()->solid('x-mark')->addClass('size-6')->render(), [
                'type' => 'button',
                'class' => 'relative rounded-md ' . $closeClass . ' hover:text-white focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-white cursor-pointer',
                'data-dialog' => 'close',
            ])->encode(false); ?>
        </div>
    </div>
<?php echo Html::closeTag('div'); ?>
        </div>
        <div class="flex-1 overflow-y-auto">
            <?php echo $content; ?>
        </div>
    </div>
</div>
