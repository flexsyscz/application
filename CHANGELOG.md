Changelog
=========

1.1 (unreleased)
----------------

**Upgrade notes**

- PHP is limited to 8.1 - 8.4.
- Raised minimal versions of dependencies to those that really work: `nette/application` 3.2.3, `nette/http` 3.3
  and `nette/utils` 4.0.4 (the last two were used directly but not required).

**Added**

- Documentation, tests and continuous integration.

**Changed**

- Coding standard switched to DressCode.
- PSR-4 autoloading only, the redundant classmap is removed.

**Fixed**

- `JsScope::setJsScope()` with an explicit scope, e.g. `setJsScope('Admin:Users')`, threw `TypeError`.


1.0.3 (2026-12-14)
------------------

**Upgrade notes**

- Requires `flexsyscz/flash-messages` 2.1, see its [upgrade notes](https://github.com/flexsyscz/flash-messages/blob/main/CHANGELOG.md).
  Flash messages of presenters and controls are escaped in templates now; use `Flexsyscz\FlashMessages\HtmlMessage` for a message containing HTML.


1.0.2 (2026-03-03)
------------------

**Added**

- `LatteExtension`: method `data($path)`.


1.0.1 (2025-09-02)
------------------

**Fixed**

- HTTP path of assets in `LatteExtension`.


1.0 (2025-01-17)
----------------

- Initial version.
