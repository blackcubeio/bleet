<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

/**
 * @var array $containerAttributes
 * @var array|null $info
 * @var array $pages
 * @var int $currentPage
 * @var int $totalPages
 * @var array|null $prevPage
 * @var array|null $nextPage
 * @var bool $showMobileSelect
 * @var string $infoText
 * @var string $previousLabel
 * @var string $nextLabel
 * @var array $infoContainerClasses
 * @var array $infoTextClasses
 * @var array $infoNumberClasses
 * @var array $navClasses
 * @var array $navInnerClasses
 * @var array $desktopContainerClasses
 * @var array $mobileContainerClasses
 * @var string $mobileSelect
 * @var array $buttonClasses
 * @var array $buttonDisabledClasses
 * @var array $numberButtonClasses
 * @var array $numberButtonActiveClasses
 * @var array $svgClasses
 */

use Blackcube\Bleet\Bleet;
use Blackcube\Html\Html;

?>
<?php echo Html::openTag('div', $containerAttributes); ?>

<?php if ($info !== null): ?>
    <?php echo Html::openTag('div', ['class' => $infoContainerClasses]); ?>
    <?php echo Html::openTag('p', ['class' => $infoTextClasses]); ?>
    <?php echo strtr(Html::encode($infoText), [
        '{begin}' => Html::tag('span', (string) $info['begin'], ['class' => $infoNumberClasses])->render(),
        '{end}' => Html::tag('span', (string) $info['end'], ['class' => $infoNumberClasses])->render(),
        '{total}' => Html::tag('span', (string) $info['total'], ['class' => $infoNumberClasses])->render(),
    ]); ?>
    <?php echo Html::closeTag('p'); ?>
    <?php echo Html::closeTag('div'); ?>
<?php endif; ?>

<?php echo Html::openTag('div', ['class' => $navClasses]); ?>
<?php echo Html::openTag('nav', [
    'class' => $navInnerClasses,
    'aria-label' => 'Pagination',
]); ?>

<?php if ($prevPage !== null): ?>
    <?php echo Html::openTag('a', [
        'href' => $prevPage['url'],
        'class' => $buttonClasses,
    ]); ?>
    <?php echo Bleet::svg()->solid('chevron-left')->addClass(...$svgClasses); ?>
    <?php echo Html::tag('span', $previousLabel, ['class' => 'sr-only']); ?>
    <?php echo Html::closeTag('a'); ?>
<?php else: ?>
    <?php echo Html::openTag('span', [
        'class' => $buttonDisabledClasses,
        'aria-disabled' => 'true',
    ]); ?>
    <?php echo Bleet::svg()->solid('chevron-left')->addClass(...$svgClasses); ?>
    <?php echo Html::tag('span', $previousLabel, ['class' => 'sr-only']); ?>
    <?php echo Html::closeTag('span'); ?>
<?php endif; ?>

<?php echo Html::openTag('div', ['class' => $desktopContainerClasses]); ?>
<?php foreach ($pages as $page): ?>
    <?php if ($page['active']): ?>
        <?php echo Html::tag('a', (string) $page['number'], [
            'href' => $page['url'],
            'class' => $numberButtonActiveClasses,
            'aria-current' => 'page',
            'data-pager' => 'page-' . $page['number'],
        ]); ?>
    <?php else: ?>
        <?php echo Html::tag('a', (string) $page['number'], [
            'href' => $page['url'],
            'class' => $numberButtonClasses,
            'data-pager' => 'page-' . $page['number'],
        ]); ?>
    <?php endif; ?>
<?php endforeach; ?>
<?php echo Html::closeTag('div'); ?>

<?php if ($showMobileSelect === true): ?>
    <?php echo Html::openTag('div', ['class' => $mobileContainerClasses]); ?>
        <?php echo $mobileSelect; ?>
    <?php echo Html::closeTag('div'); ?>
<?php endif; ?>

<?php if ($nextPage !== null): ?>
    <?php echo Html::openTag('a', [
        'href' => $nextPage['url'],
        'class' => $buttonClasses,
    ]); ?>
    <?php echo Html::tag('span', $nextLabel, ['class' => 'sr-only']); ?>
    <?php echo Bleet::svg()->solid('chevron-right')->addClass(...$svgClasses); ?>
    <?php echo Html::closeTag('a'); ?>
<?php else: ?>
    <?php echo Html::openTag('span', [
        'class' => $buttonDisabledClasses,
        'aria-disabled' => 'true',
    ]); ?>
    <?php echo Html::tag('span', $nextLabel, ['class' => 'sr-only']); ?>
    <?php echo Bleet::svg()->solid('chevron-right')->addClass(...$svgClasses); ?>
    <?php echo Html::closeTag('span'); ?>
<?php endif; ?>

<?php echo Html::closeTag('nav'); ?>
<?php echo Html::closeTag('div'); ?>

<?php echo Html::closeTag('div'); ?>
