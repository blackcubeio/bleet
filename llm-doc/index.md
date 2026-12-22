# blackcube/bleet — LLM index

**Role:** the admin interface kit of Blackcube on Tailwind v4. Three layers, one facade: the semantic tags of `blackcube/html` in the Bleet colours and sizes (`Tag\*`), the form fields of `blackcube/bridge-form` styled (`Field\*`), and the components — headings, cards, dialogs, menus, pager… — with their Aurelia 2 counterparts in `@blackcube/aurelia-kit` (`Widgets\*`). Everything is built through `Bleet::xxx()`.

## Package card

| | |
|---|---|
| Namespace | `Blackcube\Bleet` |
| Facade | `Bleet` (`src/Bleet.php:99`): one static factory per tag, field and component; the colour and size constants `COLOR_*`, `COLORS`, `SIZE_*`, `SIZES` (`:103-138`); the Aurelia helpers of `Traits\BleetAureliaTrait` — `overlay()`, `tabs()`, `pager()`, `burger()`, `menu()` |
| Tags | `Tag\A`, `P`, `Ul`, `Ol`, `Li`, `Strong`, `Em`, `Small`, `Mark`, `Del`, `Ins`, `Abbr`, `Code`, `Img` — each extends its `Blackcube\Html\Tag\*` tag; `Mark`, `Del`, `Ins`, `Abbr` extend `Tag\Base\NormalTag`, yiisoft has no tag for them |
| Fields | `Field\Input`, `Textarea`, `Select`, `Checkbox`, `CheckboxList`, `Radio`, `RadioList`, `Toggle`, `ToggleList`, `Upload`, `Elastic`, `Label`, `ButtonGroup`, `Button`, `SubmitButton`, `ResetButton` — each extends its `Blackcube\BridgeForm\Field\*` field; bases `Field\AbstractButton` (on `BridgeForm\Field\AbstractButton`) and `Field\AbstractField` (on `Yiisoft\Form\Field\Base\InputField`, used by none of the package fields) |
| Components | `Widgets\*` on `Widgets\AbstractWidget` (`Yiisoft\Widget\Widget`, `src/Widgets/AbstractWidget.php:26`): `H1`…`H6`, `Hr`, `Pre`, `Blockquote`, `Figure`, `DescriptionList` + `TermItem` + `DetailItem`, `Button`, `Badge`, `Card`, `CardHeader`, `StatCard`, `ShortcutCard`, `ActivityFeed` + `ActivityItem`, `EmptyState`, `Progress`, `Step`, `Pager`, `Breadcrumb`, `Tab` + `TabPanel`, `Header`, `Footer`, `Sidebar` + `SidebarItem`, `Profile`, `Alert`, `Toast`, `Toaster`, `Modal`, `Drawer`, `Popover`, `DialogFrame`, `JsonEditor`; `Ajaxify` stands alone (no base, `src/Widgets/Ajaxify.php:37`), and so do the items `TermItem`, `DetailItem`, `TabPanel`, `SidebarItem` |
| Traits | tags: `Traits\BleetTagTrait`, `BleetColorSizeTrait`, `BleetListTrait` · fields: `BleetFieldTrait`, `BleetColorTrait`, `BleetItemListTrait`, `BleetWrapperAttributesTrait` · components: `BleetAttributesTrait`, `BleetFieldDataTrait`, `BleetExportableTrait`, `SlotCaptureTrait`, `Widgets\RenderViewTrait` · facade: `BleetAureliaTrait` |
| Enums | `Enums\DialogType` (`Modal`, `Drawer`), `DialogResponseAction` (`Keep`, `Close`, `RefreshAndClose`), `AjaxifyAction`, `AjaxifyTriggerMode`, `UiColor`, `UiToastIcon` (toasts), `UiIcon` (dialog frames), `UiLevel` |
| Helper | `Helper\AureliaCommunication`: the arrays a handler answers to the Aurelia side — `toast()`, `ajaxify()`, `dialog()`, `dialogContent()` (`src/Helper/AureliaCommunication.php:35-87`) |
| Views | `src/Widgets/Views/*.php` (breadcrumb, dialog-frame-drawer, dialog-frame-modal, drawer, dropdown, footer, h1, header, modal, pager, profile, sidebar, step, tabs, toaster, upload), rendered by `RenderViewTrait::renderView()` (`src/Widgets/RenderViewTrait.php:32`) |
| Requires | PHP ^8.2, `blackcube/html` ^1.0, `blackcube/bridge-form` ^2.0, `blackcube/bridge-form-model` ^1.0, `blackcube/icons` ^2.0, `yiisoft/widget` ^2.2, `yiisoft/form-model` ^1.1, `yiisoft/data` ^2.0, `yiisoft/data-response` ^2.2, `yiisoft/router` ^4.0, `yiisoft/http` ^1.4, `yiisoft/json` ^1.1, `yiisoft/aliases` ^3.1, `psr/http-message` ^2.0; suggests `blackcube/resumable` (the server side of `Upload`) |
| JS | `@blackcube/aurelia-kit`: the custom elements and attributes the PHP side posts (`README.md`, "Aurelia 2 Components") |
| Yii config | none: no DI, no config-plugin (`docs/installation.md`) |
| License | BSD-3-Clause |

## Rules

- Seven colours — `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `accent` — and five sizes — `xs`, `sm`, `md`, `lg`, `xl` — everywhere (`Bleet::COLORS`, `Bleet::SIZES`); `Badge` alone also takes `2xl` and `3xl` (`src/Bleet.php:130`). The shortcuts `primary()`…`accent()`, `xs()`…`xl()` exist on every tag, field and component; an unknown value throws `InvalidArgumentException` (`src/Widgets/AbstractWidget.php:38`, `src/Traits/BleetColorSizeTrait.php:40`, `src/Traits/BleetFieldTrait.php:39`).
- Default colour per layer: components `primary` (`AbstractWidget.php:28`), fields `secondary` (`src/Traits/BleetFieldTrait.php:35`), tags per class through `defaultColor()` — `P`, `Li`, `Ul`, `Ol`, `Strong`, `Em` `secondary`, `Mark` `warning`, `Del` `danger`, `Ins` `success`, the others `primary` (`BleetColorSizeTrait.php:127`). Default size `md`; `Small` `sm`.
- One class rule, three implementations, the caller keeps the last word: `class()` replaces the component classes, `addClass()` adds to them, `removeClass()` removes any of them, component ones included — tags in `BleetTagTrait::prepareAttributes()` (`src/Traits/BleetTagTrait.php:65`), components in `BleetAttributesTrait::prepareTagClasses()` (`src/Traits/BleetAttributesTrait.php:203`), fields through the `classesReplaced` flag of `blackcube/bridge-form` (`src/Field/AbstractField.php:102`). Measured: `tests/Model/TagCest.php::callerKeepsTheLastWord`, `tests/Model/BleetAttributesCest.php`.
- Immutable: every setter clones (`$new = clone $this`) and returns the copy; a chain never mutates its left side. The tag and field setters return `static`; the own setters of most components return `self` (`src/Widgets/Button.php:57`) — the clone keeps the subclass, only the declared type differs.
- Icons are heroicons through `blackcube/icons`: `Bleet::svg()` is `Svg::heroicon()`, `Bleet::icon()` is `Svg::icon()` (`src/Bleet.php:698-709`); a tag or component takes the icon name (`icon('pencil')`, `solid('check-circle')`), never an SVG string.
- A field in error turns `danger`: `BleetColorTrait::getEffectiveColor()` (`src/Traits/BleetColorTrait.php:35`) when the field `hasErrors()`.
- Aurelia attributes are posted with `Blackcube\Html\Aurelia` only (`Modal::trigger()`, `src/Widgets/Modal.php:91-100`); an interactive component renders a shell once in the layout and a trigger array to spread on any element — `Bleet::button('Edit')->attributes(Bleet::modal('edit')->trigger('/edit/1'))`.
- Tests: codeception; suite `Model` without database (`tests/Model/TagCest.php`, `BleetAttributesCest.php`, `SlotCaptureCest.php`, `BleetModelCest.php`, `FormHydratorCest.php`); suite `Integration` (`UrlElasticCest.php`, `UrlWithAttributeCest.php`) on a real MySQL database through `tests/Support/DatabaseCestTrait.php` and `MysqlHelper.php`. `vendor/bin/codecept run Model`.

## Parts

| File | Content | Read when |
|---|---|---|
| `tags.md` | The semantic tags: the three traits, the factories, the item array of `ul()` / `ol()`, the looks of `A`, the icons of `Li`, the colour a list hands to its items. | before rendering text, links, lists |
| `fields.md` | The form fields: what Bleet adds on the bridge-form fields (parts classes, colour, error colour, icons, floating label, password toggle), the buttons and their modes, `ButtonGroup`, `Elastic`. | before a form |
| `widgets.md` | The components: `AbstractWidget`, `BleetAttributesTrait`, views and slots, the families, the Aurelia components (shell, trigger, answer) and `AureliaCommunication`. | before a page layout, a dialog, a card list |
| `extension.md` | Extend or add a tag, a field, a component; extend the facade; what does not extend. | before extending |
