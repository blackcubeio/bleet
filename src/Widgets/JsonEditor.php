<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Bleet\Widgets;

use Blackcube\Bleet\Traits\BleetAttributesTrait;
use Yiisoft\FormModel\FormModelInputData;
use Yiisoft\FormModel\FormModelInterface;
use Blackcube\Html\Html;
use Yiisoft\Json\Json;

/**
 * JsonEditor widget - JSON field edited by the bleet-jsoneditor attribute of the jsoneditor bridge
 *
 * Renders the wrapper carrying bleet-jsoneditor, the hidden input holding the JSON (posted with the
 * form, data-jsoneditor="value") and the div that becomes the editor (data-jsoneditor="editor"). The
 * JSONEditor styles come from the application, which targets a class of the wrapper (addClass()).
 *
 * Usage:
 *   Bleet::jsonEditor($model, 'schema')->language('fr')->addClass('dboard-schema-editor')->render()
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class JsonEditor extends AbstractWidget
{
    use BleetAttributesTrait;

    private ?string $name = null;
    private ?string $jsonValue = null;
    private string $language = 'en';
    private bool $disabled = false;

    public function __construct(
        private ?FormModelInterface $model = null,
        private ?string $property = null,
    ) {
    }

    /**
     * Sets the name of the hidden input
     */
    public function name(string $name): self
    {
        $new = clone $this;
        $new->name = $name;
        return $new;
    }

    /**
     * Sets the JSON value
     */
    public function value(string $jsonValue): self
    {
        $new = clone $this;
        $new->jsonValue = $jsonValue;
        return $new;
    }

    /**
     * Sets the language for JSONEditor
     */
    public function language(string $language): self
    {
        $new = clone $this;
        $new->language = $language;
        return $new;
    }

    /**
     * Disables the editor (read-only mode)
     */
    public function disabled(bool $disabled = true): self
    {
        $new = clone $this;
        $new->disabled = $disabled;
        return $new;
    }

    public function render(): string
    {
        $inputData = null;
        if ($this->model !== null && $this->property !== null) {
            $inputData = new FormModelInputData($this->model, $this->property);
        }

        $name = $this->name ?? $inputData?->getName();
        $jsonValue = $this->jsonValue ?? $inputData?->getValue() ?? '{}';

        $editorAttributes = $this->prepareTagAttributes([
            'bleet-jsoneditor.bind' => Json::encode([
                'language' => $this->language,
            ]),
        ], $this->prepareClasses());
        $hiddenAttributes = [
            'id' => $inputData?->getId(),
            'data-jsoneditor' => 'value',
        ];
        if ($this->disabled === true) {
            $hiddenAttributes['disabled'] = true;
        }

        $html = Html::openTag('div', $editorAttributes);
        $html .= Html::hiddenInput($name, $jsonValue, $hiddenAttributes)->render();
        $html .= Html::div('', [
            'data-jsoneditor' => 'editor',
        ])->render();
        $html .= Html::closeTag('div');

        return $html;
    }

    /**
     * @return string[]
     */
    protected function prepareClasses(): array
    {
        return [];
    }
}
