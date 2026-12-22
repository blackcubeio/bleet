# Installation

## PHP

```bash
composer require blackcube/bleet
```

## Aurelia 2 companion

```bash
npm install @blackcube/aurelia-kit
```

The widgets render the `blak-*` elements and attributes of `@blackcube/aurelia-kit` 1.0 and of its bridges
(`@blackcube/aurelia-bridge-quill`, `-jsoneditor`, `-prismjs`, `-resumablejs`), registered by the application.

## Requirements

- PHP 8.2+
- `blackcube/bridge-form ^1.0`
- `blackcube/bridge-form-model ^1.0`
- `blackcube/html ^1.0`
- `blackcube/icons ^1.0`
- `psr/http-message ^2.0`
- `yiisoft/aliases ^3.1`
- `yiisoft/data ^2.0`
- `yiisoft/data-response ^2.2`
- `yiisoft/form-model ^1.1`
- `yiisoft/http ^1.4`
- `yiisoft/json ^1.1`
- `yiisoft/router ^4.0`
- `yiisoft/widget ^2.2`

Suggested: `blackcube/resumable` (server actions of the Upload widget).

## Usage

No DI or config-plugin registration needed. The package is a pure widget library — import and use widgets directly via `Bleet::*` factory methods.

Icon resources are resolved internally via `__DIR__` in `Svg` widget — no alias configuration required.
