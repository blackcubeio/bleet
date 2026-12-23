# Changelog

All notable changes to this project will be documented in this file.

## [2.0.0] - 2026-12-23

### Changed

- The major version follows the Blackcube 2.0.0 packages.
- The custom elements and attributes the widgets render are the ones of `@blackcube/aurelia-kit` 2.0 and of its
  bridges: `blak-*` instead of `bleet-*`, and `blak-dialog-trigger` instead of `bleet-modal-trigger` for the modals and
  the drawers. The front end needs `@blackcube/aurelia-kit` `^2.0.0` and the bridges `^2.0.0`.
- The enums follow the names of `@blackcube/aurelia-kit`: `DialogAction` is renamed `DialogResponseAction`; the
  icon of a toast is a `UiToastIcon` (`Toast::icon()`, `AureliaCommunication::toast()`, the Toaster templates),
  `UiIcon` stays the icon of a dialog frame.
- Requires `blackcube/html`, `blackcube/bridge-form`, `blackcube/bridge-form-model` and `blackcube/icons` `^2.0`.

## [1.1.0] - 2026-12-02

## [1.0.0] - 2026-10-25

Initial release.
