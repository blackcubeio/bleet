# bleet — Fields

The form fields: a `Blackcube\BridgeForm\Field\*` field plus the Bleet look. The mechanics — name, id, value, label, hint, errors, the attributes derived from the rules, the block template — live in `blackcube/bridge-form` (its `llm-doc/fields.md`); Bleet adds the classes, the colour and a few rendering variants.

## 1. What every field gets

| Trait | Gives | Source |
|---|---|---|
| `BleetFieldTrait` | colour `secondary` by default (`:35`), validated `color()` (`:37-49`), the shortcuts; `bleetParts()` — `fieldParts()` of bridge-form, then the classes of the label, hint and error (`LABEL_CLASS`, `HINT_CLASS`, `ERROR_CLASS`, `:30-32`) and the `mt-2` input container (`:95-103`); `beforeRender()` drops `mt-2` when the label is hidden, so the control lines up with the buttons next to it (`:109-115`) | `src/Traits/BleetFieldTrait.php` |
| `BleetColorTrait` | the shade helpers by role: `textColorClass()` (700), `textStrongColorClass()` (900), `textMutedColorClass()` (500), `borderColorClass()` (300), `bgColorClass()` (600), `bgLightColorClass()` (50), `bgStrongColorClass()` (700), `outlineColorClass()` (300), `focusOutlineColorClass()` (600), `placeholderColorClass()` (400), `focusRingClasses()`, `inputColorClasses()`, `buttonColorClasses()`, `linkColorClasses()`…; all through `getEffectiveColor()` — `danger` only when the class defines a `hasErrors()` method that answers `true`, which no field of the package does (`:35-42`) | `src/Traits/BleetColorTrait.php` |
| `BleetItemListTrait` | `listClasses()` = `space-y-2` for `RadioList`, `CheckboxList` | `src/Traits/BleetItemListTrait.php:25` |

The facade builds every field the same way (`src/Bleet.php:215-346`, `:922-931`): `X::widget()` (or `new X()`), `inputData(new FormModelInputData($model, $property))` when a model and a property are given, then `bleetParts()`. Without a model: `Bleet::input()->name('q')`. Except `Bleet::radio()`: a bare `new Radio()` (`src/Bleet.php:285-287`), no model, no `bleetParts()` — `Field\Radio` has no `BleetFieldTrait`.

## 2. The fields

| Factory | Field | Base (`Blackcube\BridgeForm\Field`) | Bleet adds |
|---|---|---|---|
| `input($model, $property)` | `Field\Input` | `Input` | `icon($name\|Svg)` (right), `iconLeft()`, `showable()` (the password eye, `blak-password`, `src/Field/Input.php:194-282`); the error look with the `exclamation-circle` icon (`:147-158`); the floating label classes (`:496-567`); `prepareClasses()` = `block w-full rounded-md bg-white px-3 py-1.5 text-base sm:text-sm/6 outline-1 -outline-offset-1 focus:outline-2 focus:-outline-offset-2` + `inputColorClasses()` (`src/Field/Input.php:473-490`) |
| `textarea()` | `Field\Textarea` | `Textarea` | the same classes on the textarea |
| `select()` | `Field\Select` | `Select` | always the dropdown (`blak-dropdown`, view `dropdown.php`): `searchable()`, `multiple()`, `withTags()` (`src/Field/Select.php:46-71`) |
| `checkbox()`, `radio()` | `Field\Checkbox`, `Field\Radio` | `Checkbox`, `Radio` | the coloured control |
| `checkboxList()`, `radioList()` | `Field\CheckboxList`, `Field\RadioList` | `CheckboxList`, `RadioList` | `space-y-2` between the items |
| `toggle()`, `toggleList()` | `Field\Toggle`, `Field\ToggleList` | `Toggle`, `ToggleList` | the switch look |
| `upload()` | `Field\Upload` | `Upload` | the drop zone (view `upload.php`, `blak-upload`); the endpoints `endpoint()`, `previewEndpoint()`, `deleteEndpoint()` and the texts `dropzoneText()`, `browseSeparator()`, `browseLabel()` are declared by `Field\Upload` (`src/Field/Upload.php:56-127`); `accept()`, `multiple()` come from bridge-form |
| `label($content, $model, $property)` | `Field\Label` | `Label` | `block text-sm/6 font-medium text-{color}-900`, required mark `text-{color}-500` (`src/Field/Label.php:52-68`) |
| `elastic($model, $property, $options)` | `Field\Elastic` | `Elastic` | §4 |

## 3. The buttons

`Field\AbstractButton` extends `BridgeForm\Field\AbstractButton` (`src/Field/AbstractButton.php:30`); `Button`, `SubmitButton`, `ResetButton` only set `getType()` (`src/Field/Button.php:22-25`). The facade: `Bleet::button($content, $model, $property)` → `Button::widget()->text($content)`, the `name` from `FormModelInputData` when a model is given (`src/Bleet.php:143-152`); `submitButton()` (`:157`), `resetButton()` (`:171`) alike.

- Colour `primary`, size `md` (`src/Field/AbstractButton.php:34-35`); `text()`, `outline()`, `ghost()`, `inverse()`, `icon($name, $type)`, `badge($count)`, `disabled()`… come from bridge-form.
- `prepareClasses()` (`:121-182`): `inline-flex items-center gap-2` when icon and text; the base set per mode — filled (`font-semibold text-white shadow-xs`), outline (padding only), ghost (`font-semibold border`), inverse (`font-semibold shadow-xs`, `bg-white/90`) — then `getColorClasses()` (`:187-379`) and `getSizeClasses()` (`:381-422`): `md` is `px-3 py-1.5 text-sm/6`, the height of a field; outline sizes are `p-1`…`p-3`. `roundedClass()` is `rounded-sm` for `xs` / `sm`, `rounded-md` above (`:430-436`).
- The icon renders before the text (`renderBeforeText()`, `:470-485`, `size-6`, `size-4` in outline), the badge after it (`renderAfterText()`, `:490-501`).
- `Field\ButtonGroup` (`src/Field/ButtonGroup.php`) styles its children: `itemClasses()` gives each button the ring, the corners and the overlap of the group (`:39-69`), `renderButton()` sets them with `class()` — the own classes of the button are replaced, its colour stays through `getTextColorClass($button->getColor())` (`:103-114`, `:129-138`). Usage: `Bleet::buttonGroup()->addButton(Bleet::button()->icon('pencil')->info())->addButton(Bleet::button()->icon('trash')->danger())` (`src/Bleet.php:183-194`).

`Widgets\Button` is another button: a plain component (`AbstractWidget` + `BleetAttributesTrait`, `src/Widgets/Button.php:30`), no form model, the same looks and `renderAsMenuItem()`; `Bleet::button()` returns the field one.

## 4. `Elastic`

`Field\Elastic` extends `BridgeForm\Field\Elastic`, the schema-driven field (`blackcube/bridge-form`, `llm-doc/elastic.md`); the dispatch stays there, Bleet only says which field each `make*()` returns — the Bleet one, `->secondary()` (`src/Field/Elastic.php:39-77`) — and:

- `makeWysiwyg($id, $name, $value, $meta)` (`:83-105`): a `div` carrying `blak-quilljs` (or `blak-quilljs.bind` with the JSON of `$meta['options']`), the hidden input with the value (`data-quilljs="value"`), an empty `div` the editor mounts on (`data-quilljs="editor"`) — the two targets the quill bridge selects.
- `hintClasses()` = `mt-2 text-sm text-secondary-500`, `blockClasses()` = `mb-4`, `controlClasses()` = `mt-2` (`:107-130`).

Usage: `Bleet::elastic($model, 'content', $elasticOptions)->render()` (`src/Bleet.php:367-370`).

## 5. `Field\AbstractField`

`src/Field/AbstractField.php:32`: a base on `Yiisoft\Form\Field\Base\InputField` directly — the template `{label}\n{input}\n{hint}\n{error}`, the `div.mt-2` container (`:39-41`), `bleetParts()` with the hint and error ids `<id>-description` / `<id>-error` (`:112-131`), `bleetClasses()` (`:102-107`), `describedById()` (`:137-152`). None of the package fields extends it: they all extend the bridge-form fields and use `BleetFieldTrait`.
