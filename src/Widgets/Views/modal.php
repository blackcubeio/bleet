<?php

declare(strict_types=1);

/**
 * bleet-dialog of a modal: its loader slot is the centered card with a spinner,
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
    <div au-slot="loader" class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="relative transform overflow-visible rounded-lg bg-white text-left shadow-xl sm:my-8 sm:w-full sm:max-w-lg">
            <div class="flex items-center justify-center py-12">
                <div class="size-8 animate-spin rounded-full border-4 border-primary-200 border-t-primary-600"></div>
            </div>
        </div>
    </div>
<?php echo Html::closeTag('bleet-dialog'); ?>
