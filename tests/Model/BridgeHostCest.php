<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Tests\Model;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Field\Elastic;
use Blackcube\Bleet\Tests\Support\ModelTester;

/**
 * The hosts of the Aurelia bridges post the data-* targets the bridges select.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class BridgeHostCest
{
    public function wysiwygHostPostsItsTargets(ModelTester $I): void
    {
        $I->wantTo('render the quill host with its value and editor targets');

        $elastic = new class () extends Elastic {
            public function wysiwyg(): string
            {
                return $this->makeWysiwyg('form-body', 'Form[body]', '<p>x</p>', []);
            }
        };
        $html = $elastic->wysiwyg();

        $I->assertStringStartsWith('<div bleet-quilljs>', $html);
        $I->assertStringContainsString('name="Form[body]"', $html);
        $I->assertStringContainsString('data-quilljs="value"', $html);
        $I->assertStringContainsString('<div data-quilljs="editor"></div>', $html);
    }

    public function jsonEditorHostPostsItsTargets(ModelTester $I): void
    {
        $I->wantTo('render the jsoneditor host with its value and editor targets');

        $html = Bleet::jsonEditor()->name('Form[schema]')->value('{"type":"object"}')->render();

        $I->assertStringContainsString('bleet-jsoneditor.bind=', $html);
        $I->assertStringContainsString('name="Form[schema]"', $html);
        $I->assertStringContainsString('data-jsoneditor="value"', $html);
        $I->assertStringContainsString('<div data-jsoneditor="editor"></div>', $html);
    }

    public function prismjsHostAttribute(ModelTester $I): void
    {
        $I->wantTo('get the host attribute of a code block for the prismjs bridge');

        $I->assertSame([
            'bleet-prismjs' => 'php',
        ], Bleet::prismjs('php'));
    }
}
