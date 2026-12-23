# bleet — Extension

## 1. Extend a tag

```php
namespace App\Html;

use Blackcube\Bleet\Bleet;
use Blackcube\Bleet\Tag\P;

class Lead extends P
{
    protected function defaultSize(): string
    {
        return Bleet::SIZE_LG;
    }

    protected function prepareClasses(): array
    {
        return [
            ...parent::prepareClasses(),
            'font-light',
        ];
    }
}

echo (new Lead())->content('Intro')->primary();
```

- The hooks: `prepareClasses()` (the component classes), `defaultColor()` / `defaultSize()` (`src/Traits/BleetColorSizeTrait.php:127-138`), `generateContent()` (the inner HTML, `src/Tag/A.php:135`, `src/Tag/Li.php:109`), and the yiisoft hooks of `blackcube/html` (`before()`, `after()`, `prepend()`, `prepareAttributes()` — call the parent, it builds the classes).
- Every setter returns `static` and the facade builds with `new X()`: `(new Lead())->content('x')->primary()` is a `Lead`. Measured on `A`: `tests/Model/TagCest.php::tagFactoriesBuildBleetTags`.
- Private state is not reachable: `A::$iconName`, `$badge`, `$outline`… (`src/Tag/A.php:37-42`) are `private`; a subclass reads them through `hasIcon()`, `hasBadge()` or keeps its own.

## 2. Add a tag

The model is `src/Tag/Abbr.php:30-34` — a `NormalTag` of `blackcube/html` with `TagContentTrait`, `BleetTagTrait`, `BleetColorSizeTrait`, `getName()` and `prepareClasses()`:

```php
namespace App\Html;

use Blackcube\Bleet\Traits\BleetColorSizeTrait;
use Blackcube\Bleet\Traits\BleetTagTrait;
use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagContentTrait;

class Kbd extends NormalTag
{
    use TagContentTrait;
    use BleetTagTrait;
    use BleetColorSizeTrait;

    protected function getName(): string
    {
        return 'kbd';
    }

    protected function prepareClasses(): array
    {
        return [
            'font-mono',
            'text-xs',
            'border',
            'rounded',
            'px-1',
        ];
    }
}
```

When yiisoft has the tag, extend the `Blackcube\Html\Tag\*` one instead (the model is `src/Tag/Code.php:29-33`). A tag without colour and size takes `BleetTagTrait` only (`src/Tag/Img.php:27-29`): `BleetColorSizeTrait::size()` would clash with a yiisoft `size()`.

## 3. Extend a field

The look lives in `protected` class hooks: `prepareClasses()` and the ones each bridge-form field declares (`blackcube/bridge-form`, `llm-doc/extension.md`). A Bleet field overrides them:

```php
namespace App\Form;

use Blackcube\Bleet\Field\Input;

class CompactInput extends Input
{
    protected function prepareClasses(): array
    {
        $classes = parent::prepareClasses();
        $classes[] = 'py-1';
        return $classes;
    }
}
```

- The factory: `Bleet::input()` builds `new Input()` (`src/Bleet.php:217`); an own field needs its own factory (§5) or the explicit form `CompactInput::widget()->inputData(new FormModelInputData($model, 'q'))->bleetParts()`.
- `Elastic`: override the `make*()` that should return another field (`src/Field/Elastic.php:39-77`), `makeWysiwyg()` for another editor, `hintClasses()` / `blockClasses()` / `controlClasses()` for the block.
- The buttons: `Field\AbstractButton::prepareClasses()`, `getColorClasses()`, `getSizeClasses()`, `roundedClass()`, `iconClasses()`, `badgeClasses()`, `renderBeforeText()`, `renderAfterText()` are `protected` (`src/Field/AbstractButton.php:121-501`).
- The group: `Field\ButtonGroup::itemClasses()`, `getRingColorClass()`, `getHoverColorClass()`, `getTextColorClass()` (`src/Field/ButtonGroup.php:39-114`).

## 4. Extend a component

- `prepareClasses()` and the `protected` helpers of `BleetColorTrait` are the hooks; the own state of a component is `private` (`src/Widgets/H1.php:40-43`), a subclass works through the setters.
- The views are resolved in the package (`__DIR__ . '/Views/'`, `src/Widgets/RenderViewTrait.php:34`): an own view means overriding `render()` and including it yourself; `renderView()` is `protected` and takes the view name only.
- `BleetAttributesTrait::$tagAttributes` is `private`: a subclass reads it with `getTagAttributes()` (`src/Traits/BleetAttributesTrait.php:160`) and builds its element with `prepareTagAttributes()` (`:174`).

## 5. Extend the facade

```php
namespace App\Html;

use Blackcube\Bleet\Bleet as BlackcubeBleet;

class Bleet extends BlackcubeBleet
{
    public static function lead(string $content = ''): Lead
    {
        return (new Lead())->content($content);
    }
}
```

`Bleet` has no state besides the overlay flag: the inherited factories keep returning the Bleet classes. `Bleet::ul()` / `ol()` call `static::listItems()`, a `private static` method (`src/Bleet.php:436`): a subclass that redeclares `ul()` cannot call it and converts its items itself.

## 6. What does not extend

- Nothing is `final`.
- Mixed state: `protected` for the colour and size (`src/Widgets/AbstractWidget.php:28-29`, `src/Traits/BleetColorSizeTrait.php:25-26`) and the own state of the fields (`src/Field/Input.php:35-36`), `private` for the own state of tags and components such as `A` and `H1` (`src/Tag/A.php:37-42`, `src/Widgets/H1.php:40-43`): the public and `protected` surface is the contract.
- `BleetAureliaTrait::$overlayRendered` is `private static` (`src/Traits/BleetAureliaTrait.php:26`): `resetOverlay()` is the only way back (`:72`), for tests.
- The custom attribute and element names (`blak-dialog-trigger`, `blak-dropdown`, `blak-quilljs`…) are the contract with `@blackcube/aurelia-kit`: renaming one on the PHP side breaks the JS side.
