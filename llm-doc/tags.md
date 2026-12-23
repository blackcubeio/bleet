# bleet — Tags

The semantic tags: a `Blackcube\Html\Tag\*` tag plus the Bleet classes. No wrapper, no view: the class is the tag — `Bleet::p('x')` is a `Blackcube\Html\Tag\P` — and every yiisoft method is there (`attribute()`, `id()`, `addClass()`, `encode()`, `content()`, `href()`…).

## 1. The three traits

| Trait | Gives | Source |
|---|---|---|
| `BleetTagTrait` | the class rule: `class()` sets `classesReplaced` (`:42-47`), `removeClass()` stacks `removedClasses` (`:52-60`), `prepareAttributes()` builds the final `class` — the component classes unless replaced, plus the caller ones, minus the removed ones, unset when empty (`:65-83`); abstract `prepareClasses()` (`:90`) | `src/Traits/BleetTagTrait.php` |
| `BleetColorSizeTrait` | `?string $color`, `?string $size`; `getColor()` / `getSize()` fall back on `defaultColor()` / `defaultSize()` (`:28-36`, `:127-138`); validated `color()` / `size()`; the shortcuts `primary()`…`accent()`, `xs()`…`xl()` | `src/Traits/BleetColorSizeTrait.php` |
| `BleetListTrait` | `items(BaseLi ...)` keeps its own `$listItems` on top of the parent (`:35-40`), `addItem()` (`:42-48`), `generateContent()` gives the list colour to every `Li` without one (`:53-65`), `prepareClasses()` (`:70-89`), abstract `listStyleClass()` (`:94`) | `src/Traits/BleetListTrait.php` |

`prepareAttributes()` is the yiisoft hook called right before the attributes are rendered (`blackcube/html`, `src/Tag/Base/Tag.php:175`, called at `:171`): the Bleet classes are computed at render time, from the final state of the tag, and keep the position of a `class` attribute set earlier — measured: `<p data-role="intro" class="text-base text-secondary-700">x</p>` (`tests/Model/TagCest.php:43`).

## 2. Tags and factories

| Factory (`src/Bleet.php`) | Tag | Base | Own methods | Default colour, classes |
|---|---|---|---|---|
| `p($content)` (`:399`) | `Tag\P` | `Html\Tag\P` | — | secondary; `text-{size} text-{color}-700` (`src/Tag/P.php:43-79`) |
| `a($content, $url)` (`:497`) | `Tag\A` | `Html\Tag\A` | `icon($name, $type)`, `badge($count)`, `outline()`, `ghost()`, `button()`, `external()`, `renderAsMenuItem(...$classes)`, `hasIcon()`, `hasBadge()` | primary; see §3 |
| `ul($items)` (`:408`), `ol($items)` (`:417`) | `Tag\Ul`, `Tag\Ol` | `Html\Tag\Ul`, `Html\Tag\Ol` | `items(BaseLi ...)`, `addItem(BaseLi)` | secondary; `list-disc` / `list-decimal` + `list-inside space-y-2`, or `space-y-3` when an item carries an icon; `text-{size} text-{color}-700` (`src/Traits/BleetListTrait.php:70-89`, `src/Tag/Ul.php:42-50`, `src/Tag/Ol.php:37-45`) |
| `listItem($content)` (`:425`) | `Tag\Li` | `Html\Tag\Li` | `solid($name)`, `outline($name)`, `mini($name)`, `micro($name)`, `hasIcon()`, `hasColor()` | secondary; `flex gap-3` with an icon, no class without (`src/Tag/Li.php:139-149`) |
| `strong($content)` (`:542`), `em($content)` (`:550`) | `Tag\Strong`, `Tag\Em` | `Html\Tag\Strong`, `Html\Tag\Em` | — | `src/Tag/Strong.php`, `src/Tag/Em.php` |
| `small($content)` (`:518`) | `Tag\Small` | `Html\Tag\Small` | — | default size `sm` (`src/Tag/Small.php`) |
| `mark($content)` (`:510`), `del($content)` (`:526`), `ins($content)` (`:534`) | `Tag\Mark`, `Tag\Del`, `Tag\Ins` | `Html\Tag\Base\NormalTag` + `TagContentTrait` | `Del`, `Ins`: `datetime()`, `cite()` | `src/Tag/Mark.php`, `Del.php`, `Ins.php` |
| `abbr($content, $title)` (`:566`) | `Tag\Abbr` | `NormalTag` + `TagContentTrait` | `title(?string)` (`src/Tag/Abbr.php:39-44`) | `cursor-help border-b border-dotted border-{color}-400` (`:54-62`) |
| `code($content)` (`:574`) | `Tag\Code` | `Html\Tag\Code` | — | `px-2 py-1 rounded font-mono text-{size} bg-{color}-50 text-{color}-700` (`src/Tag/Code.php:37-47`) |
| `img($src, $alt)` (`:598`) | `Tag\Img` | `Html\Tag\Img` | `rounded()` | `BleetTagTrait` only, no colour, no size — `size()` is the yiisoft width / height setter; `h-auto`, `rounded-lg` (`src/Tag/Img.php:27-52`) |

A tag is extensible and the facade builds it with `new X()`: `Bleet::a()` is a `Tag\A`, a subclass chained through `href()->danger()` stays itself (`tests/Model/TagCest.php::tagFactoriesBuildBleetTags`).

## 3. `A` — the looks

`src/Tag/A.php:164-229` picks the base classes on the flags, then `getSizeClasses()` (`:234-283`) and `getColorClasses()` (`:288-466`):

| Call | Look | Classes |
|---|---|---|
| `Bleet::a('Go', '/page')` | text link | `underline focus-visible:ring-2 focus-visible:ring-offset-2 text-{size} text-{color}-700 hover:text-{color}-600 focus-visible:ring-{color}-600` |
| `->icon('pencil')` without text | icon only | `relative focus-visible:ring-2 focus-visible:ring-offset-2`, icon `size-6` (`size-4` with `outline()`) |
| `->outline()` | coloured text, background on hover | `cursor-pointer`, padding `p-1`…`p-3` by size, `text-{color}-700 hover:bg-{color}-700 hover:text-white` |
| `->ghost()` | bordered | `rounded-md font-semibold border cursor-pointer …`, `text-{color}-700 border-{color}-300 hover:bg-{color}-600 hover:text-white hover:border-{color}-600` |
| `->button()` | filled, like `Field\Button` | `inline-flex items-center gap-2 justify-center rounded-md font-semibold shadow-xs text-white cursor-pointer …`, `bg-{color}-600 hover:bg-{color}-700` |
| `->outline()->button()` | outline button | `inline-flex items-center gap-2 justify-center rounded-md font-semibold cursor-pointer …` + the outline colours, the button paddings |

Button and ghost paddings: `xs` `px-2 py-1 text-xs`, `sm` `px-3 py-2 text-sm`, `md` `px-3 py-1.5 text-sm/6` (the height of a field), `lg` `px-5 py-3 text-base`, `xl` `px-6 py-4 text-lg` (`:244-271`).

- `generateContent()` (`:135-159`) puts the icon, then the text, then the badge (`<span>` absolute `-top-1 -right-1 size-4 … bg-danger-600 rounded-full`); an icon with a text turns the link `inline-flex items-center gap-2`.
- `external()` adds `target="_blank" rel="noopener noreferrer"` (`:108-114`).
- `renderAsMenuItem(...$classes)` renders a bare `Html\Tag\A` with the attributes and the content, without the Bleet classes (`:120-130`): for a menu whose item classes come from the menu (`Widgets\Header`, `Widgets\Profile`).
- Measured (`tests/Model/TagCest.php::linkModes`): `Bleet::a()->url('/edit')->icon('pencil')->info()->outline()->xs()->button()` → `<a href="/edit" class="inline-flex items-center gap-2 justify-center rounded-md font-semibold cursor-pointer … px-2 py-1 text-xs text-info-700 hover:bg-info-700 hover:text-white"><svg…`.

## 4. Lists

- `Bleet::ul($items)` / `ol($items)` accept, per item, a string, a `[text, options]` array or a `Blackcube\Html\Tag\Li` (`src/Bleet.php:436-467`); the options are `solid`, `outline`, `mini`, `micro` (the icon name for that style) and `color`. `Bleet::ul()->addItem(Bleet::listItem('x')->solid('check-circle'))` is the explicit form.
- A `Li` without its own colour takes the colour of its list at render (`BleetListTrait::generateContent()`, `src/Traits/BleetListTrait.php:53-65`); one built with `color` keeps it. `Li::hasColor()` tells (`src/Tag/Li.php:96-99`).
- With at least one icon item the list drops its marker: `space-y-3` instead of `list-disc list-inside space-y-2` (`BleetListTrait.php:72-82`); an icon item is `flex gap-3`, the icon `size-5 shrink-0 text-{color}-700` (`size-4` for `micro`), the text in a `<span>` (`src/Tag/Li.php:109-134`).
- Measured (`tests/Model/TagCest.php::listHandsItsColorToItsItems`): `Bleet::ul(['one', ['two', ['solid' => 'check-circle']], ['three', ['micro' => 'x-mark', 'color' => 'danger']]])->success()->sm()` → `<ul class="space-y-3 text-sm text-success-700">`, `<li>one</li>`, the icon of "two" `text-success-700`, the icon of "three" `text-danger-700`; `Bleet::ol(['a'])` → `<ol class="list-decimal list-inside space-y-2 text-base text-secondary-700">`.
- `items()` is typed `Blackcube\Html\Tag\Li` (`src/Traits/BleetListTrait.php:35`): a `Yiisoft\Html\Tag\Li` is refused.
