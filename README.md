# Blackcube Bleet

UIKit for Yii — PHP widgets + Aurelia 2 components.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)
[![Packagist Version](https://img.shields.io/packagist/v/blackcube/bleet.svg)](https://packagist.org/packages/blackcube/bleet)

## Installation

```bash
composer require blackcube/bleet
```

The Aurelia 2 companion package:

```bash
npm install @blackcube/aurelia-kit
```

The widgets render the `blak-*` elements and attributes of `@blackcube/aurelia-kit` 2.0 and of its bridges
(`@blackcube/aurelia-bridge-quill`, `-jsoneditor`, `-prismjs`, `-resumablejs`), registered by the application.

## Requirements

- PHP ^8.2
- Yii (widget, router, form-model)
- [blackcube/html](https://github.com/blackcubeio/html) ^2.0 — the tags, extensible
- [blackcube/bridge-form](https://github.com/blackcubeio/bridge-form) ^2.0 — the form fields, without styling
- [blackcube/bridge-form-model](https://github.com/blackcubeio/bridge-form-model) ^2.0 — the bridged `FormModel` of the fields
- [blackcube/icons](https://github.com/blackcubeio/icons) ^2.0 — Heroicons and the SVG renderer
- Aurelia 2 (for interactive components: modal, drawer, ajaxify, toaster, upload, quill)

## Where the fields come from

```
blackcube/bridge-form-model   the model
blackcube/bridge-form         the fields, native HTML, no CSS
blackcube/bleet               extends them and dresses them for its UI
```

Bleet inherits every field from `blackcube/bridge-form` and only adds the
styling: classes, colors, sizes — plus what is not native, such as the icon
inside a field, the password toggle, the drawn checkmark, the switch, the
searchable dropdown and the resumable upload dropzone.

A project that wants the fields without Bleet's look uses `bridge-form`
directly and overrides the same extension points.

## What it is

A fluent PHP API that generates HTML. You never write raw HTML in views.

Aurelia 2 handles interactivity client-side: AJAX loading, drawers, modals, toasts, rich text, file uploads.

7 colors (`primary`, `secondary`, `success`, `danger`, `warning`, `info`, `accent`), 5 sizes (`xs`, `sm`, `md`, `lg`, `xl`).

## Quick Start

### Buttons

```php
use Blackcube\Bleet\Bleet;

Bleet::button('Save')->primary()->render();
Bleet::button('Delete')->danger()->sm()->render();

Bleet::buttonGroup()
    ->addButton(Bleet::button()->icon('pencil')->info())
    ->addButton(Bleet::button()->icon('trash')->danger())
    ->render();
```

### Form fields

```php
Bleet::label('Name')->render();
Bleet::input($model, 'name')->render();
Bleet::textarea($model, 'description')->render();
Bleet::select($model, 'status')->optionsData($items)->render();
Bleet::checkbox($model, 'active')->render();
Bleet::toggle($model, 'published')->render();
```

### Upload

```php
Bleet::upload($model, 'document')
    ->accept(['jpg', 'jpeg', 'png', 'pdf'])
    ->maxFiles(5)
    ->multiple()
    ->render();
```

### Elastic fields (auto-render from JSON Schema)

```php
Bleet::elastic($model, $attribute, $elasticOptions)->render();
```

### Cards

```php
Bleet::cardHeader()->title('Contents')->icon('document-text')->primary()->render();
Bleet::card('Body content here')->render();
Bleet::statCard('Visitors', '12,458')->icon('users')->render();
```

### Layout

```php
Bleet::header('Admin')->render();
Bleet::sidebar()->addItem(Bleet::sidebarItem('Dashboard'))->render();
Bleet::breadcrumb()->render();
Bleet::footer()->render();
```

### Feedback

```php
Bleet::alert()->title('Warning')->content('Check your input')->warning()->render();
Bleet::toast()->success()->title('Saved')->content('Changes applied')->render();
```

### Modal and Drawer (AJAX)

```php
// Trigger — loads content via AJAX
Bleet::button('Edit')->attributes(Bleet::modal('editUser')->trigger('/user/1'))->render();
Bleet::button('Details')->attributes(Bleet::drawer()->trigger('/user/1'))->render();

// Shell — once in layout
Bleet::modal('editUser')->render();
Bleet::drawer()->render();
```

### Ajaxify

```php
// Trigger on element
Bleet::toggle()->attributes(Bleet::ajaxify()->event('change')->trigger())->render();

// Ajaxify zone
Bleet::ajaxify('myZone')->url('/api/content')->open();
// ... content ...
Bleet::ajaxify()->close();
```

## Widgets

### Layout

| Widget | Factory | Description |
|--------|---------|-------------|
| Header | `Bleet::header()` | Sticky header |
| Footer | `Bleet::footer()` | Page footer |
| Sidebar | `Bleet::sidebar()` | Navigation sidebar |
| SidebarItem | `Bleet::sidebarItem()` | Sidebar entry |
| Breadcrumb | `Bleet::breadcrumb()` | Breadcrumb trail |

### Forms

| Widget | Factory | Description |
|--------|---------|-------------|
| Input | `Bleet::input()` | Text input |
| Textarea | `Bleet::textarea()` | Multiline input |
| Select | `Bleet::select()` | Select with custom display (`searchable()`, `multiple()`, `withTags()`) |
| Checkbox | `Bleet::checkbox()` | Single checkbox |
| CheckboxList | `Bleet::checkboxList()` | Checkbox group |
| Radio | `Bleet::radio()` | Single radio |
| RadioList | `Bleet::radioList()` | Radio group |
| Toggle | `Bleet::toggle()` | Toggle switch |
| Upload | `Bleet::upload()` | File upload (Resumable.js) |
| JsonEditor | `Bleet::jsonEditor()` | JSON field edited with JSONEditor |
| Elastic | `Bleet::elastic()` | Auto-render from JSON Schema |
| Label | `Bleet::label()` | Form label |

### Feedback

| Widget | Factory | Description |
|--------|---------|-------------|
| Alert | `Bleet::alert()` | Alert message (dismissible) |
| Toast | `Bleet::toast()` | Toast notification |
| Toaster | `Bleet::toaster()` | Toast container |
| Modal | `Bleet::modal()` | AJAX modal dialog |
| Drawer | `Bleet::drawer()` | AJAX side panel |
| Popover | `Bleet::popover()` | Tooltip shown next to its trigger |
| DialogFrame | `Bleet::dialogFrame()` | Whole HTML of a modal or drawer answer (header and content) |
| Ajaxify | `Bleet::ajaxify()` | AJAX zone and triggers |

### Content

| Widget | Factory | Description |
|--------|---------|-------------|
| Card | `Bleet::card()` | Container card |
| CardHeader | `Bleet::cardHeader()` | Colored card header with icon |
| Badge | `Bleet::badge()` | Inline badge |
| Button | `Bleet::button()` | Action button |
| ButtonGroup | `Bleet::buttonGroup()` | Grouped action buttons |
| StatCard | `Bleet::statCard()` | Dashboard stat card with trend |
| ShortcutCard | `Bleet::shortcutCard()` | Clickable shortcut card |
| ActivityFeed | `Bleet::activityFeed()` | Activity timeline |
| EmptyState | `Bleet::emptyState()` | Placeholder with CTA |
| Progress | `Bleet::progress()` | Progress bar |
| Step | `Bleet::step()` | Stepper / progress steps |
| Pager | `Bleet::pagination()` | Pagination |
| Profile | `Bleet::profile()` | User profile widget |

### Typography

| Widget | Factory | Description |
|--------|---------|-------------|
| H1–H6 | `Bleet::h1()` … `Bleet::h6()` | Headings |
| Hr | `Bleet::hr('Section')` | Separator with label |
| P | `Bleet::p()` | Paragraph |
| A | `Bleet::a()` | Link |
| Strong | `Bleet::strong()` | Bold |
| Em | `Bleet::em()` | Italic |
| Code | `Bleet::code()` | Inline code |
| Pre | `Bleet::pre()` | Code block |
| Blockquote | `Bleet::blockquote()` | Blockquote |
| Mark | `Bleet::mark()` | Highlight |
| Small | `Bleet::small()` | Small text |
| Del / Ins | `Bleet::del()` / `Bleet::ins()` | Deleted / inserted text |
| Abbr | `Bleet::abbr()` | Abbreviation |
| Lists | `Bleet::ul()` / `Bleet::ol()` / `Bleet::dl()` | Unordered, ordered, description lists |
| Img | `Bleet::img()` | Image |
| Figure | `Bleet::figure()` | Image with caption |
| Svg | `Bleet::svg()` / `Bleet::icon()` | Heroicons / custom SVG |

## Aurelia 2 Components

Interactive components live in `@blackcube/aurelia-kit`. They are driven by the PHP widgets — you rarely instantiate them directly.

### Custom elements

| Component | Element | Description |
|-----------|---------|-------------|
| Ajaxify | `<blak-ajaxify>` | AJAX content zone |
| Modal, Drawer | `<blak-dialog>` | Centered dialog or side panel, rendered by `Bleet::modal()` and `Bleet::drawer()` |

### Custom attributes

| Attribute | Description |
|-----------|-------------|
| `blak-ajaxify-trigger` | Triggers AJAX load |
| `blak-dialog-trigger` | Opens a modal or a drawer |
| `blak-overlay` | Backdrop of the modals and drawers |
| `blak-toaster` | Toast container |
| `blak-toast` | Toast published on page load |
| `blak-toaster-trigger` | Triggers a toast |
| `blak-popover` | Popover |
| `blak-popover-trigger` | Shows a popover |
| `blak-alert` | Alert behavior |
| `blak-badge` | Badge behavior |
| `blak-burger` | Burger menu toggle |
| `blak-dropdown` | Dropdown of every select (search, multiple choice and tags on demand) |
| `blak-menu` | Menu behavior |
| `blak-pager` | Pagination behavior |
| `blak-password` | Password visibility toggle |
| `blak-profile` | Profile widget behavior |
| `blak-tabs` | Tab switching |

### Bridges

Four attributes come from their own packages and only act on `data-*` targets the PHP side posts:

| Attribute | Package | Targets |
|-----------|---------|---------|
| `blak-upload` | `@blackcube/aurelia-bridge-resumablejs` | the drop zone rendered by `Bleet::upload()`, its list and its hidden input |
| `blak-quilljs` | `@blackcube/aurelia-bridge-quill` | `data-quilljs="value"` (hidden input), `data-quilljs="editor"` — rendered by `Bleet::elastic()` (format `wysiwyg`) |
| `blak-jsoneditor` | `@blackcube/aurelia-bridge-jsoneditor` | `data-jsoneditor="value"`, `data-jsoneditor="editor"` — rendered by `Bleet::jsonEditor()` |
| `blak-prismjs` | `@blackcube/aurelia-bridge-prismjs` | `data-prismjs="code"`, `data-prismjs="copy"` — written in the view, the host attribute comes from `Bleet::prismjs('php')` |

## Let's be honest

**This is an admin UIKit, not a design system.**

Bleet is built for Blackcube's back-office. It generates consistent, functional HTML. It is not a general-purpose component library.

**Aurelia 2 is required for interactivity.**

Modals, drawers, toasts, uploads, rich text — all need the Aurelia 2 companion package. Static widgets (buttons, cards, typography) work without it.

**Tight coupling with Yii.**

Widgets use `FormModelInterface`, `UrlGeneratorInterface` from Yii and `Blackcube\Html\Html` from `blackcube/html`. This is not framework-agnostic.

## Related packages

| Package | |
|---|---|
| [`@blackcube/aurelia-kit`](https://www.npmjs.com/package/@blackcube/aurelia-kit) ([GitHub](https://github.com/blackcubeio/aurelia-kit)) | the client side, Aurelia 2: the `blak-*` elements and attributes that read the markup of the widgets |

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).

Copyright (c) 2027 Blackcube — Philippe Gaultier.

## Author

Philippe Gaultier <philippe@blackcube.io>
