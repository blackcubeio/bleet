<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Model;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Tag\A;
use Blackcube\Bleet\Tag\P;
use Blackcube\Bleet\Tests\Support\ModelTester;

/**
 * The semantic tags: the component classes follow the color and the size, the caller keeps the last word,
 * a list hands its color to its items.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class TagCest
{
    public function componentClassesFollowColorAndSize(ModelTester $I): void
    {
        $I->wantTo('render a paragraph with the classes of its color and its size');

        $I->assertSame('<p class="text-base text-secondary-700">Note</p>', Bleet::p('Note')->render());
        $I->assertSame('<p class="text-lg text-primary-700">Note</p>', Bleet::p('Note')->lg()->primary()->render());
    }

    public function callerKeepsTheLastWord(ModelTester $I): void
    {
        $I->wantTo('add, replace and remove classes on a tag');

        $I->assertSame('<p class="text-base text-secondary-700 mt-2">x</p>', Bleet::p('x')->addClass('mt-2')->render());
        $I->assertSame('<p class="only">x</p>', Bleet::p('x')->class('only')->render());
        $I->assertSame('<p class="text-secondary-700">x</p>', Bleet::p('x')->removeClass('text-base')->render());
        $I->assertSame('<p data-role="intro" class="text-base text-secondary-700">x</p>', Bleet::p('x')->attribute('data-role', 'intro')->render());
    }

    public function tagFactoriesBuildBleetTags(ModelTester $I): void
    {
        $I->wantTo('get Bleet tags from the facade, still extensible');

        $link = new class () extends A {
        };

        $I->assertInstanceOf(P::class, Bleet::p());
        $I->assertInstanceOf(A::class, Bleet::a('Go', '/page'));
        $I->assertInstanceOf($link::class, $link->href('/page')->danger());
    }

    public function linkModes(ModelTester $I): void
    {
        $I->wantTo('render a link as text, as an icon button and as an external link');

        $text = Bleet::a('Go', '/page')->render();
        $button = Bleet::a()->url('/edit')->icon('pencil')->info()->outline()->xs()->button()->render();
        $external = Bleet::a('Ext', 'https://example.com')->external()->render();

        $I->assertSame('<a href="/page" class="underline focus-visible:ring-2 focus-visible:ring-offset-2 text-base text-primary-700 hover:text-primary-600 focus-visible:ring-primary-600">Go</a>', $text);
        $I->assertStringStartsWith('<a href="/edit" class="inline-flex items-center gap-2 justify-center rounded-md font-semibold cursor-pointer', $button);
        $I->assertStringContainsString('px-2 py-1 text-xs text-info-700 hover:bg-info-700 hover:text-white"><svg', $button);
        $I->assertStringContainsString('target="_blank" rel="noopener noreferrer"', $external);
    }

    public function listHandsItsColorToItsItems(ModelTester $I): void
    {
        $I->wantTo('render a list whose icon items take the list color unless they carry their own');

        $html = Bleet::ul([
            'one',
            [
                'two',
                [
                    'solid' => 'check-circle',
                ],
            ],
            [
                'three',
                [
                    'micro' => 'x-mark',
                    'color' => 'danger',
                ],
            ],
        ])->success()->sm()->render();

        $I->assertStringStartsWith('<ul class="space-y-3 text-sm text-success-700">', $html);
        $I->assertStringContainsString('<li>one</li>', $html);
        $I->assertStringContainsString('class="size-5 shrink-0 text-success-700"', $html);
        $I->assertStringContainsString('class="size-4 shrink-0 text-danger-700"', $html);
        $I->assertSame('<ol class="list-decimal list-inside space-y-2 text-base text-secondary-700">' . "\n" . '<li>a</li>' . "\n" . '</ol>', Bleet::ol([
            'a',
        ])->render());
    }
}
