<?php

declare(strict_types=1);

/**
 * bleet-dialog of a drawer: its loader slot is the side panel with a spinner,
 * the rest of the dialog comes from the server response.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 *
 * @var array $dialogAttributes
 */

use Blackcube\Html\Html;

?>
<?php echo Html::openTag('bleet-dialog', $dialogAttributes); ?>
    <div au-slot="loader" class="absolute inset-0 pl-10 sm:pl-16 overflow-hidden">
        <div class="ml-auto flex flex-col h-full w-full sm:w-2/3 sm:min-w-md transform bg-white shadow-xl">
            <div class="flex items-center justify-center h-full">
                <div class="size-8 animate-spin rounded-full border-4 border-primary-200 border-t-primary-600"></div>
            </div>
        </div>
    </div>
<?php echo Html::closeTag('bleet-dialog'); ?>
