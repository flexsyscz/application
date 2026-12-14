Flexsys Application
===================

[![Tests](https://github.com/flexsyscz/application/actions/workflows/tests.yml/badge.svg)](https://github.com/flexsyscz/application/actions/workflows/tests.yml)

Base classes for [Nette](https://nette.org) web applications:

- `Presenter` and `Control` with typed flash messages ([flexsyscz/flash-messages](https://github.com/flexsyscz/flash-messages)),
  translations ([flexsyscz/localization](https://github.com/flexsyscz/localization)) and ACL resource ID
- `Template` with typed `$presenter`, `$control` and `$flashes`
- Latte extension with functions `asset()`, `data()` and filter `humanFileSize`
- trait `JsScope` for the scope of JavaScript modules

See [CHANGELOG](CHANGELOG.md) for the list of changes.


Requirements
------------

- PHP 8.1 – 8.4
- extensions `gd` and `fileinfo` (required by `flexsyscz/file-system`)


Installation
------------

```shell
composer require flexsyscz/application
```


Presenters and controls
-----------------------

```php
use Flexsyscz\Application\UI\Presenters\Presenter;

/**
 * @property-read BaseTemplate $template
 */
abstract class BasePresenter extends Presenter
{
}
```

`Presenter` and `Control` use the traits `FlashMessages` and `TranslatedComponent`, so they provide `flashInfo()`,
`flashSuccess()`, … with translated messages, and their templates get the translator. Both implement
`Nette\Security\Resource`, the resource ID is the class name.

Extend `Flexsyscz\Application\UI\Presenters\Template` for the template class of your presenters.


Latte extension
---------------

Register the extension, it needs the `AssetsDirectory` and `DataDirectory` services from
[flexsyscz/file-system](https://github.com/flexsyscz/file-system):

```neon
latte:
	extensions:
		- Flexsyscz\Application\UI\Accessory\LatteExtension
```

```latte
<link rel="stylesheet" href="{asset('css/main.css')}">
<a href="{data('reports/2026.pdf')}">Report</a> ({$size|humanFileSize})
```

`asset()` and `data()` return the absolute URL of a file in the assets or data directory with the SHA-256 hash of its
content (`?hash=…`) for cache busting. A missing file throws `AssetNotFoundException` or `FileNotFoundException`.

`humanFileSize` formats the number of bytes: `1536` → `1.5KB`, optional argument is the precision (default 2).


JS scope
--------

```php
use Flexsyscz\Application\UI\Accessory\JsScope;

final class UserListPresenter extends BasePresenter
{
	use JsScope;

	public function beforeRender(): void
	{
		parent::beforeRender();
		$this->setJsScope(); // $scope = 'admin.userList' for presenter 'Admin:UserList'
	}
}
```

```latte
<html data-scope="{$scope}">
```

`setJsScope('Admin:Users')` sets the scope explicitly.


Dependency injection
--------------------

Services implementing the marker interface `Flexsyscz\Application\DI\Injectable` can get the `inject` flag for all of them at once:

```neon
decorator:
	Flexsyscz\Application\DI\Injectable:
		inject: true
```
