<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Field;

use Blackcube\Bleet\Bleet;
use Blackcube\BridgeForm\Field\Checkbox as BaseCheckbox;
use Blackcube\BridgeForm\Field\CheckboxList as BaseCheckboxList;
use Blackcube\BridgeForm\Field\Elastic as BaseElastic;
use Blackcube\BridgeForm\Field\Input as BaseInput;
use Blackcube\BridgeForm\Field\Label as BaseLabel;
use Blackcube\BridgeForm\Field\RadioList as BaseRadioList;
use Blackcube\BridgeForm\Field\Select as BaseSelect;
use Blackcube\BridgeForm\Field\Textarea as BaseTextarea;
use Blackcube\BridgeForm\Field\Upload as BaseUpload;
use Yiisoft\FormModel\FormModelInterface;
use Blackcube\Html\Html;
use Yiisoft\Json\Json;

/**
 * The field derived from the schema, styled with the Bleet colors.
 *
 * The dispatch - which field for which type declared by the model - lives in
 * blackcube/bridge-form; here, the fields produced are the Bleet ones.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Elastic extends BaseElastic
{
    protected function makeInput(FormModelInterface $model, string $property): BaseInput
    {
        return Bleet::input($model, $property)->secondary();
    }

    protected function makeTextarea(FormModelInterface $model, string $property): BaseTextarea
    {
        return Bleet::textarea($model, $property)->secondary();
    }

    protected function makeSelect(FormModelInterface $model, string $property): BaseSelect
    {
        return Bleet::select($model, $property)->secondary();
    }

    protected function makeRadioList(FormModelInterface $model, string $property): BaseRadioList
    {
        return Bleet::radioList($model, $property)->secondary();
    }

    protected function makeCheckboxList(FormModelInterface $model, string $property): BaseCheckboxList
    {
        return Bleet::checkboxList($model, $property)->secondary();
    }

    protected function makeCheckbox(FormModelInterface $model, string $property): BaseCheckbox
    {
        return Bleet::checkbox($model, $property)->secondary();
    }

    protected function makeUpload(FormModelInterface $model, string $property): BaseUpload
    {
        return Bleet::upload($model, $property)->secondary();
    }

    protected function makeLabel(string $content): BaseLabel
    {
        return Bleet::label($content)->secondary();
    }

    /**
     * The quill host: the hidden input carries the value (data-quilljs="value"), the editor mounts on the div
     * next to it (data-quilljs="editor"); the schema options go to the attribute.
     */
    protected function makeWysiwyg(string $id, string $name, string $value, array $meta): string
    {
        $editorAttributes = [
            'bleet-quilljs' => true,
        ];
        if (empty($meta['options']) === false) {
            $editorAttributes = [
                'bleet-quilljs.bind' => Json::encode($meta['options']),
            ];
        }

        $html = Html::openTag('div', $editorAttributes);
        $html .= Html::hiddenInput($name, $value, [
            'id' => $id,
            'data-quilljs' => 'value',
        ])->render();
        $html .= Html::div('', [
            'data-quilljs' => 'editor',
        ])->render();
        $html .= Html::closeTag('div');

        return $html;
    }

    /**
     * @return string[]
     */
    protected function hintClasses(): array
    {
        return [
            'mt-2',
            'text-sm',
            'text-secondary-500',
        ];
    }

    /**
     * @return string[]
     */
    protected function blockClasses(): array
    {
        return ['mb-4'];
    }

    /**
     * @return string[]
     */
    protected function controlClasses(): array
    {
        return ['mt-2'];
    }
}
