# CLAUDE.md

Knihovna `flexsyscz/application`: základní `Presenter`, `Control` a `Template` pro Nette aplikace, Latte rozšíření (`asset()`, `data()`, `humanFileSize`) a trait `JsScope`.

Společná pravidla knihoven (PHP verze, DressCode, CI, konvence, vydávání) jsou v nadřazeném `../CLAUDE.md`. Tady je jen to, co je specifické pro tento balíček.

## Prostředí

- Závislosti: `nette/application ^3.2.3`, `nette/http ^3.3`, `nette/security`, `nette/utils ^4.0.4`, `latte/latte`, `flexsyscz/file-system`, `flexsyscz/flash-messages ^2.1`, `flexsyscz/localization`. Dev: `nette/tester`, `phpstan/phpstan ^2.2`, `phpstan/phpstan-nette`.
- `flexsyscz/file-system` vyžaduje `ext-gd` a `ext-fileinfo`, proto je má i CI.
- Autoload: PSR-4 `Flexsyscz\Application\` → `src/`, dev `Tests\Application\Fixtures\` → `tests/Application/Fixtures/`.

## Příkazy

```sh
./run-tests.sh           # PHPStan (src/ i tests/) + testy na PHP 8.1–8.4; potřebuje adresář tests/log
./check-cs.sh            # DressCode kontrola
./fix-cs.sh              # DressCode oprava
```

## Struktura

- `src/UI/Presenters/Presenter.php`, `src/UI/Components/Control.php`: abstraktní základy s traity `FlashMessages` a `TranslatedComponent`, implementují `Nette\Security\Resource` (ID = název třídy). Šablona dostane překladač.
  - `Presenter::beforeRender()` nemá návratový typ jako rodič v Nette. Přidání `: void` by rozbilo potomky bez typu, nechat do 2.0.
- `src/UI/Presenters/Template.php`: typované `$presenter`, `$control`, `$flashes`.
- `src/UI/Accessory/LatteExtension.php`: `asset()` a `data()` vracejí absolutní URL souboru z `AssetsDirectory`/`DataDirectory` s `?hash=<sha256 obsahu>`. Hash se počítá při každém vykreslení.
- `src/UI/Accessory/JsScope.php`: `setJsScope(?string)` nastaví `$template->scope` z názvu presenteru (`Admin:UserList` → `admin.userList`).
- `src/DI/Injectable.php`: značkovací rozhraní pro `decorator: inject: true`.
- `tests/`: Nette Tester, `TestCase` s `@testCase`. Dočasné soubory jen v `TempDir` (`tests/temp/<pid>`), maže je `tearDown()`.
  - `Fixtures/ScopedComponent.php` nahrazuje presenter pro `JsScope`, skutečný presenter potřebuje továrnu šablon.

## Použití v ostatních balíčcích

- `framework`: `BasePresenter` dědí `Presenter`, `LatteExtension` dědí rozšíření, `JsScope` v presenterech, `Injectable` v `services.neon`.
- `datagrids`: `Datagrid` dědí `Control` a implementuje `Injectable`.

## Stav projektu

- Aktuální verze je **v1.1** (tag na `main`, vydaná 2026-12-14 přes PR #1), větev `release/1.1`. `branch-alias` `dev-main: 1.1-dev`. Řada 1.0 je ve větvi `release/1.0`.
- 1.1 přinesla převod na DressCode a GitHub CI, testy a opravu `JsScope` s explicitním scope. Další změny zatím nejsou naplánované.
- Změny se dělají ve vlastní větvi a do `main` jdou přes pull request na GitHubu.
