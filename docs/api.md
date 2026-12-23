# API

## Bleet

Static factory for all widgets. Every widget is created through `Bleet::method()`.

### Colors and sizes

7 colors: `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `accent`.

5 sizes: `xs`, `sm`, `md`, `lg`, `xl`.

Every widget extending `AbstractWidget` exposes both color and size shortcuts:

```php
Bleet::badge('New')->success()->sm()->render();
```

### Widget catalog

#### Layout

| Factory | Widget | Description |
|---------|--------|-------------|
| `Bleet::header()` | Header | Sticky header |
| `Bleet::footer()` | Footer | Page footer |
| `Bleet::sidebar()` | Sidebar | Navigation sidebar |
| `Bleet::sidebarItem()` | SidebarItem | Sidebar entry |
| `Bleet::breadcrumb()` | Breadcrumb | Breadcrumb trail |

#### Forms

| Factory | Widget | Description |
|---------|--------|-------------|
| `Bleet::input()` | Input | Text input |
| `Bleet::textarea()` | Textarea | Multiline input |
| `Bleet::select()` | Select | Select with custom display (`searchable()`, `multiple()`, `withTags()`) |
| `Bleet::checkbox()` | Checkbox | Single checkbox |
| `Bleet::checkboxList()` | CheckboxList | Checkbox group |
| `Bleet::radio()` | Radio | Single radio |
| `Bleet::radioList()` | RadioList | Radio group |
| `Bleet::toggle()` | Toggle | Toggle switch |
| `Bleet::upload()` | Upload | File upload (Resumable.js) |
| `Bleet::jsonEditor()` | JsonEditor | JSON field edited with JSONEditor (`blak-jsoneditor`): `language()`, `disabled()`; the application styles target a class of the wrapper (`addClass()`) |
| `Bleet::elastic()` | Elastic | Auto-render from JSON Schema |
| `Bleet::label()` | Label | Form label |

#### Feedback / Interactive (Aurelia 2)

| Factory | Widget | Description |
|---------|--------|-------------|
| `Bleet::alert()` | Alert | Alert message (dismissible) |
| `Bleet::toast()` | Toast | Toast notification |
| `Bleet::toaster()` | Toaster | Toast container |
| `Bleet::modal()` | Modal | AJAX modal dialog |
| `Bleet::drawer()` | Drawer | AJAX side panel |
| `Bleet::popover()` | Popover | Tooltip shown next to its trigger (`trigger()` gives the attributes of the element that shows it) |
| `Bleet::dialogFrame($type)` | DialogFrame | Whole HTML of a modal or drawer answer: header (`title()`, color, close button) and `content()`, for `AureliaCommunication::dialogContent()` |
| `Bleet::ajaxify()` | Ajaxify | AJAX zone and triggers |

#### Content

| Factory | Widget | Description |
|---------|--------|-------------|
| `Bleet::card()` | Card | Container card |
| `Bleet::cardHeader()` | CardHeader | Colored card header with icon |
| `Bleet::button()` | Button | Action button |
| `Bleet::buttonGroup()` | ButtonGroup | Grouped action buttons |
| `Bleet::badge()` | Badge | Inline badge |
| `Bleet::statCard()` | StatCard | Dashboard stat card with trend |
| `Bleet::shortcutCard()` | ShortcutCard | Clickable shortcut card |
| `Bleet::activityFeed()` | ActivityFeed | Activity timeline |
| `Bleet::emptyState()` | EmptyState | Placeholder with CTA |
| `Bleet::progress()` | Progress | Progress bar |
| `Bleet::step()` | Step | Stepper / progress steps |
| `Bleet::pagination()` | Pager | Pagination |
| `Bleet::profile()` | Profile | User profile widget |

#### Typography

| Factory | Widget | Description |
|---------|--------|-------------|
| `Bleet::h1()` … `Bleet::h6()` | H1–H6 | Headings |
| `Bleet::hr()` | Hr | Separator with label |
| `Bleet::p()` | P | Paragraph |
| `Bleet::a()` | A | Link |
| `Bleet::strong()` | Strong | Bold |
| `Bleet::em()` | Em | Italic |
| `Bleet::code()` | Code | Inline code |
| `Bleet::pre()` | Pre | Code block |
| `Bleet::blockquote()` | Blockquote | Blockquote |
| `Bleet::mark()` | Mark | Highlight |
| `Bleet::small()` | Small | Small text |
| `Bleet::del()` / `Bleet::ins()` | Del / Ins | Deleted / inserted text |
| `Bleet::abbr()` | Abbr | Abbreviation |
| `Bleet::ul()` / `Bleet::ol()` / `Bleet::dl()` | Lists | Unordered, ordered, description lists |
| `Bleet::img()` | Img | Image |
| `Bleet::figure()` | Figure | Image with caption |
| `Bleet::svg()` / `Bleet::icon()` | `Blackcube\Icons\Svg` | Heroicons / custom SVG |

### Aurelia attribute helpers

Static methods on `Bleet` for Aurelia 2 custom attributes: `overlay()` returns the rendered HTML, the others return attribute arrays:

| Method | Description |
|--------|-------------|
| `Bleet::overlay(array $options = []): string` | Rendered `<div blak-overlay hidden>` backdrop for modals/drawers (once per page, a second call throws `RuntimeException`) |
| `Bleet::tabs()` | Tab switching |
| `Bleet::pager()` | Pagination behavior |
| `Bleet::burger()` | Burger menu toggle |
| `Bleet::menu()` | Menu behavior |
| `Bleet::prismjs($language)` | Code block host of the prismjs bridge (`['blak-prismjs' => $language]`); the view posts `data-prismjs="code"` and `data-prismjs="copy"` |

## Aurelia

`Blackcube\Html\Aurelia` (`blackcube/html`): helper for generating Aurelia 2 attribute strings.

| Method | Returns | Description |
|--------|---------|-------------|
| `attributesCustomAttribute(array $options)` | `string` | Generates Aurelia custom attribute binding string |
| `attributesCustomElement(array $options)` | `array` | Generates attribute array for custom elements |

Keys in `$options` are converted from camelCase to kebab-case. Binding commands (`bind`, `one-way`, `two-way`, `one-time`, `trigger`, `capture`, `ref`, `attr`) are detected from key suffixes.

```php
Aurelia::attributesCustomAttribute(['id' => 'myModal', 'url' => '/api/user/1']);
// → "id: myModal; url: /api/user/1;"
```

## AbstractWidget

Base class for all Bleet widgets. Extends `Yiisoft\Widget\Widget`.

| Method | Description |
|--------|-------------|
| `color(string $color)` | Set color (`primary`, `secondary`, …) |
| `size(string $size)` | Set size (`xs`, `sm`, `md`, `lg`, `xl`) |
| `primary()` … `accent()` | Color shortcuts |
| `xs()` … `xl()` | Size shortcuts |

## HTML attributes

The widgets extending `AbstractWidget`, except `Pager`, `ActivityItem`, `Step`, `Profile` and `DialogFrame`, use `BleetAttributesTrait` for homogeneous HTML attribute management. The API mirrors `Blackcube\Html\Tag\Base\Tag`. The tags (`Bleet::abbr()`, `Bleet::a()`…) carry that `Tag` API itself, and the fields and buttons (`Bleet::input()`, `Bleet::submitButton()`…) the same methods through `Blackcube\BridgeForm\Traits\AttributesTrait`: the calls below read the same on the three families.

### Element attributes (`BleetAttributesTrait`)

Attributes target the **main HTML element** of the widget (`<button>`, `<input>`, `<abbr>`, etc.).

| Method | Description |
|--------|-------------|
| `attribute(string $name, mixed $value)` | Set a single attribute |
| `attributes(array $attributes)` | Replace all user attributes |
| `addAttributes(array $attributes)` | Merge into existing (new values win) |
| `unionAttributes(array $attributes)` | Merge into existing (existing values win) |
| `id(?string $id)` | Set the ID |
| `addClass(BackedEnum\|string\|null ...$class)` | Add CSS classes |
| `class(BackedEnum\|string\|null ...$class)` | Replace CSS classes |
| `addStyle(array\|string $style, bool $overwrite = true)` | Add inline CSS |
| `removeStyle(string\|array $properties)` | Remove inline CSS |

```php
Bleet::abbr('HTML', 'HyperText Markup Language')
    ->attribute('data-tooltip', 'true')
    ->addClass('my-custom-class')
    ->render();

Bleet::submitButton('Save')
    ->addAttributes(['data-confirm' => 'Are you sure?', 'data-loading' => 'true'])
    ->render();
```

User-defined attributes override widget defaults. For example, `->attribute('title', 'Custom')` on the `Abbr` tag overrides the title set by `Bleet::abbr()` through `title()`. `addClass()` adds to the component classes; `class()` replaces them, the component classes included.

### Wrapper attributes

Form widgets with wrapper elements (Input in icon/floating mode, Textarea in floating mode, Select, Toggle) also expose wrapper-level attributes with the same API prefixed `wrapper`, from `Blackcube\BridgeForm\Traits\WrapperAttributesTrait` (`blackcube/bridge-form`). `BleetWrapperAttributesTrait` exists with the same API but is used by no class of the package (available for an application class):

| Method | Target |
|--------|--------|
| `wrapperAttribute(string $name, mixed $value)` | Wrapper element |
| `wrapperAttributes(array $attributes)` | Wrapper element (replace) |
| `wrapperAddAttributes(array $attributes)` | Wrapper element (merge) |
| `wrapperUnionAttributes(array $attributes)` | Wrapper element (union) |
| `wrapperId(?string $id)` | Wrapper element |
| `wrapperAddClass(BackedEnum\|string\|null ...$class)` | Wrapper element |
| `wrapperClass(BackedEnum\|string\|null ...$class)` | Wrapper element (replace) |
| `wrapperAddStyle(array\|string $style, bool $overwrite = true)` | Wrapper element |
| `wrapperRemoveStyle(string\|array $properties)` | Wrapper element |

```php
Bleet::select($model, 'status')
    ->optionsData($statusOptions)
    ->wrapperAddClass('flex-1')       // on the wrapper <div>
    ->attribute('data-field', 'status') // on the <select>
    ->render();

Bleet::input($model, 'email')
    ->icon('envelope')
    ->wrapperAddClass('mt-4')         // on the grid wrapper
    ->render();
```

## Contracts

### WidgetInterface

```php
interface WidgetInterface
{
    public function render(): string;
}
```

## Enums

| Enum | Values | Description |
|------|--------|-------------|
| `UiColor` | `Primary`, `Secondary`, `Success`, `Danger`, `Warning`, `Info`, `Accent` | UI color palette |
| `UiLevel` | `Info`, `Success`, `Warning`, `Danger` | Level of a toast (the `UiLevel` of `@blackcube/aurelia-kit`): the Toaster template it is rendered with, and its icon |
| `UiToastIcon` | `Info`, `Success`, `Warning`, `Danger` | Heroicon of a toast (the `UiToastIcon` of `@blackcube/aurelia-kit`): `Toast::icon()`, `AureliaCommunication::toast()`, the Toaster templates |
| `UiIcon` | `Info`, `Success`, `Warning`, `Danger` | Heroicon of a dialog frame (the `UiIcon` of `@blackcube/aurelia-kit`) |
| `AjaxifyAction` | `Refresh`, `Run` | Secondary ajaxify action |
| `DialogResponseAction` | `Keep`, `Close`, `RefreshAndClose` | Primary action of a dialog response (the `DialogResponseAction` of `@blackcube/aurelia-kit`) |
| `DialogType` | `Modal`, `Drawer` | Type of a dialog frame (`Bleet::dialogFrame()`) |

## Traits

### BleetAttributesTrait

HTML attribute management for the main element. See [HTML attributes](#html-attributes) for the full method list.

### BleetWrapperAttributesTrait

HTML attribute management for a wrapper element, used by no class of the package (available for an application class). See [Wrapper attributes](#wrapper-attributes) for the full method list.

### BleetFieldTrait

Styling shared by every Bleet field: the color setters and the classes of the
three parts of the block — label, hint, error.

Model binding is not done here: fields extend
[blackcube/bridge-form](https://github.com/blackcubeio/bridge-form), which reads the
model through `yiisoft/form`. Pass the model to the factory:

```php
Bleet::input($model, 'email')->render();
```

### BleetColorTrait

Normalized color CSS class generation. Provides `protected` methods for text, border, focus ring, background, and icon container color classes.

Switches to `danger` only when the class defines a `hasErrors()` method that answers `true`; no field of the package defines one. The error look of `Field\Input` comes from its `renderWithError()`, with fixed `danger` classes.

### BleetFieldDataTrait

Adds `data-*` attributes on field elements.

| Method | Description |
|--------|-------------|
| `fieldData(array $data)` | Set data attributes (without `data-` prefix) |

### BleetExportableTrait

Widgets that can be exported to arrays (for Aurelia communication).

| Method | Description |
|--------|-------------|
| `asArray()` | Returns widget data as array |

### SlotCaptureTrait

Content capture for widgets with slots (header, footer, content, caption). Supports 4 modes:

| Mode | Example |
|------|---------|
| String | `->content('<p>Hello</p>')` |
| Widget | `->content($alert)` |
| Closure | `->content(fn() => '<p>Dynamic</p>')` |
| Capture | `->beginContent()` / `->endContent()` |

## Helpers

### AureliaCommunication

Builds response data arrays for Aurelia frontend communication (toasts, ajaxify, dialog actions).

| Method | Description |
|--------|-------------|
| `toast($title, $content, $level, $duration)` | Toast notification data: its `UiLevel` and the icon of that level |
| `ajaxify(string $id, ?string $url = null, AjaxifyAction $action = AjaxifyAction::Refresh, ?string $method = null)` | Ajaxify refresh data |
| `dialog($action)` | Dialog action data (keep/close/refreshAndClose) |
| `dialogContent($content)` | Dialog content data: the whole HTML of the dialog |

