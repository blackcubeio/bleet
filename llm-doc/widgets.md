# bleet — Components

The components: a `Yiisoft\Widget\Widget` that renders a block of HTML — a heading with its CTA, a card, a dialog shell, a pager… Where a tag is the element, a component is a structure; it is not a `Blackcube\Html` tag.

## 1. `AbstractWidget`

`src/Widgets/AbstractWidget.php:26`: `Yiisoft\Widget\Widget` + `Interfaces\WidgetInterface` (`render(): string`, `src/Interfaces/WidgetInterface.php:22`, so a component can be the slot of another one). `$color` (`primary`, `src/Widgets/AbstractWidget.php:28`), `$size` (`md`, `:29`), validated `color()` / `size()` (`:36-60`), the shortcuts (`:62-120`), abstract `prepareClasses()` (`:126`). Each component holds its own state in `private` properties with cloning setters.

## 2. Attributes on the main element — `BleetAttributesTrait`

`src/Traits/BleetAttributesTrait.php`: the `Blackcube\Html\Tag\Base\Tag` API on the component — `attribute()`, `attributes()` (replace), `addAttributes()`, `unionAttributes()`, `id()`, `addClass()`, `class()`, `addStyle()`, `removeStyle()`, plus its own `removeClass()` (`:127`), which `Tag` does not declare (`:55-155`). The component builds its element with `prepareTagAttributes($defaults, $defaultClasses)` (`:174-193`): the caller attributes win over the defaults, `null` removes one, the classes follow the class rule in `prepareTagClasses()` (`:203-222`). Measured: `tests/Model/BleetAttributesCest.php`.

`BleetFieldDataTrait::fieldData(['key' => 'v'])` renders `data-key="v"` on the element (`src/Traits/BleetFieldDataTrait.php:30-48`); `Widgets\Button` uses it (`src/Widgets/Button.php:206`).

## 3. Views and slots

- `RenderViewTrait::renderView($name, $params)` includes `src/Widgets/Views/<name>.php` with the params extracted (`src/Widgets/RenderViewTrait.php:32-44`); used by `H1`, `Header`, `Footer`, `Sidebar`, `Profile`, `Breadcrumb`, `Step`, `Tab`, `Pager`, `Toaster`, `Modal`, `Drawer`, `DialogFrame`, and by the fields `Field\Select` (`dropdown`) and `Field\Upload` (`upload`).
- `SlotCaptureTrait` (`src/Traits/SlotCaptureTrait.php`): a slot is a string, a `WidgetInterface`, a `Closure` (returned or echoed content) or a `beginSlot()` / `endSlot()` capture (`:37-61`); `renderSlot()` resolves it (`:74-91`). Measured: `tests/Model/SlotCaptureCest.php`.
- `BleetExportableTrait::asArray()` (`src/Traits/BleetExportableTrait.php:27`): the component as an array for a trigger, an EA message, an AJAX answer — `Modal::asArray()` is `['id' => …]` (`src/Widgets/Modal.php:79-84`).

## 4. The components by family

| Family | Factory (`src/Bleet.php`) → class |
|---|---|
| Headings | `h1($title)`…`h6($title)` → `H1`…`H6` (`:714-757`); `hr($text)` → `Hr` (`:590`) |
| Text blocks | `pre($content)` → `Pre`, `blockquote($content)` → `Blockquote`, `figure($src, $alt)` → `Figure`, `dl($items)` + `termItem($term)` + `detailItem($content)` → `DescriptionList`, `TermItem`, `DetailItem` (`:473-492`) |
| Content | `badge($content)`, `card($content)`, `cardHeader()`, `statCard($label, $value)`, `shortcutCard($label, $url)`, `activityFeed()` + `activityItem($content)`, `emptyState()`, `progress($percent)`, `step()`, `pagination($paginator, $urlGenerator)` → `Pager` (`:785`) |
| Layout | `header($title)` (`:793`), `footer()`, `sidebar()` + `sidebarItem($label)`, `breadcrumb()`, `profile()`; `Tab` + `TabPanel` |
| Feedback | `alert()`, `toast()`, `toaster()`, `popover($content)` |
| Dialogs | `modal($id = 'modal')`, `drawer($id = 'drawer')`, `dialogFrame(DialogType $type)`, `ajaxify($id)` (`:857-917`) |
| Editors | `jsonEditor($model, $property)` → `JsonEditor` (`blak-jsoneditor`, `language()`, `disabled()`, `:354-357`) |

The headings are components, not `Blackcube\Html\Tag\H1`: `Bleet::h1('Title')->subtitle('…')->primaryCta('Start', '/start')` renders a page header block — gradient container, white title, CTA buttons (`src/Widgets/H1.php:53-131`) — not a bare `<h1>`.

## 5. The Aurelia components: shell, trigger, answer

Each interactive component has two sides on the page and one in the handler:

- **The shell**, rendered once in the layout: `Bleet::modal('edit')->render()` → the `blak-dialog` host with `data-dialog-class` (the classes of the `<dialog>`, class rule applied), `data-dialog-show` / `data-dialog-hide`, the `load-error` / `submit-error` texts (`src/Widgets/Modal.php:107-124`, view `modal.php`); `Bleet::drawer()` (`src/Widgets/Drawer.php:107`) and `Bleet::toaster()` alike. `Bleet::overlay()` renders the backdrop once per page, a second call throws `RuntimeException` (`src/Traits/BleetAureliaTrait.php:35-67`; `resetOverlay()` for tests, `:72`).
- **The trigger**, an attribute array to spread on any element: `Bleet::modal('edit')->trigger('/edit/1')` → `['blak-dialog-trigger' => 'id: edit; url: /edit/1;']` through `Blackcube\Html\Aurelia::attributesCustomAttribute()` (`src/Widgets/Modal.php:91-100`); `Drawer::trigger()` (`src/Widgets/Drawer.php:91`), `Toast::trigger()` (`src/Widgets/Toast.php:174`), `Popover::trigger()` (`src/Widgets/Popover.php:58`), `Ajaxify::trigger()` (`src/Widgets/Ajaxify.php:127`) the same. Usage: `Bleet::button('Edit')->attributes(Bleet::modal('edit')->trigger('/edit/1'))`.
- **The answer**, from a handler (`Helper\AureliaCommunication`): the content of a dialog with `AureliaCommunication::dialogContent(Bleet::dialogFrame(DialogType::Modal)->title('Deletion')->danger()->content($html)->render())` (`src/Widgets/DialogFrame.php:35-70`, `src/Helper/AureliaCommunication.php:87`); close it with `AureliaCommunication::dialog(DialogResponseAction::Close)` (`:77`; `Keep`, `RefreshAndClose`); a toast with `AureliaCommunication::toast($title, $content, UiLevel::Info, 5000)` (`:35`); a zone refresh with `AureliaCommunication::ajaxify($id, $url, AjaxifyAction::Refresh)` (`:62`).
- `Ajaxify` (`src/Widgets/Ajaxify.php:37`, no base): `open()` / `close()` wrap a zone (`:170-186`); `trigger()` with `url()`, `verb()`, `event()`, `mode(AjaxifyTriggerMode)`, `target()`, `method()`, `errorTitle()`, `errorContent()` (`:54-127`).
- `Toast` carries `level(UiLevel)`, `title()`, `content()`, `duration()`, `icon(UiToastIcon|string)`, `asArray()`, `toAttribute()` (`src/Widgets/Toast.php:58-194`): rendered, it fires on page load; as `trigger()`, on the click of its element.
- The facade helpers `Bleet::tabs()`, `pager()`, `burger()`, `menu()` return the attribute of the matching custom attribute, from a string or an options array (`src/Traits/BleetAureliaTrait.php:83-119`); `Bleet::prismjs($language)` returns `['blak-prismjs' => $language]` for a code block host (`:121-130`), whose view posts `data-prismjs="code"` on the code element and `data-prismjs="copy"` on the copy button.
- The bridge hosts post the targets their attributes select, nothing structural: `Field\Elastic::makeWysiwyg()` renders `data-quilljs="value"` on the hidden input and `data-quilljs="editor"` on the mount div (`src/Field/Elastic.php:83-105`); `Widgets\JsonEditor::render()` renders `data-jsoneditor="value"` and `data-jsoneditor="editor"` (`src/Widgets/JsonEditor.php:103-116`). Measured: `tests/Model/BridgeHostCest.php`.
