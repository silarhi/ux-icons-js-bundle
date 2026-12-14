# CLAUDE.md

This file provides guidance for Claude Code when working on the UX Icons JS Bundle project.

## Project Overview

UX Icons JS Bundle renders [Symfony UX Icons](https://symfony.com/bundles/ux-icons) in JavaScript, React, Preact and
Vue, with the same attributes, configuration and HTML as `ux_icon()`, without `innerHTML`. It is a backport of
[symfony/ux#4072](https://github.com/symfony/ux/pull/4072) on top of an unmodified `symfony/ux-icons`, in two packages
released from the same git tag:

- **`silarhi/ux-icons-js-bundle`** (Composer, `src/`): dumps the local icons, with the attributes `ux_icon()` gives
  them, as a JavaScript module with one named export per icon (`lucide:trash-2` → `LucideTrash2Icon`).
- **`@silarhi/ux-icons-js`** (npm, `assets/`): renders that data in vanilla JavaScript, React, Preact or Vue, and the
  `<ux-icon name="…">` custom element.

## Tech Stack

- **Language**: PHP 8.2+ (`ext-ctype`, `ext-dom`, `ext-libxml`)
- **Framework**: Symfony 6.4 / 7.x / 8.x: `symfony/console` (the command, the listener's output),
  `symfony/event-dispatcher` (the listener), `symfony/filesystem`, `symfony/finder`, `symfony/http-kernel` (the cache
  warmer, the bundle class), `symfony/ux-icons` `^2.36.1 || ^3.5`
- **Dev**: `symfony/framework-bundle`, `symfony/config`, `symfony/dependency-injection` (the bundle class and
  `DependencyInjection/`: registering the bundle needs the framework, installing the package does not),
  `symfony/twig-bundle` (the test kernel), `symfony/asset-mapper`, `symfony/error-handler`, `symfony/http-client`
- **Optional**: `symfony/asset-mapper` (maps the dump directory as `var/icons` in the importmap),
  `symfony/framework-bundle` (registering the bundle)
- **`symfony/ux-icons` 3** needs PHP 8.4; on 2.x, `ux:icons:lock` cannot scan JavaScript (no `IconFinderInterface`).
  Up to 3.8 it requires `symfony/framework-bundle` itself: only 3.9+ (symfony/ux#4378) installs without the framework
- **JavaScript**: TypeScript, tsdown (build), Vitest + jsdom (tests), Biome; React 18/19, Preact 10/11 and Vue 3 are
  optional peer dependencies
- No syntax above PHP 8.2: the `Dom\HTMLDocument` code path is guarded by `class_exists()` (see Architecture Notes)

## Repository Structure

```
src/
├── CacheWarmer/        # IconsDumperCacheWarmer: dumps on cache warmup (not optional: AssetMapper needs the directory)
├── Command/            # DumpIconsCommand (ux-icons-js:dump [-v lists the names])
├── DependencyInjection/ # UxIconsConfigurationPass: copies the ux_icons configuration (the renderer and local registry
│                       #   arguments) into the resolver and the dumper, tracks the icon directories for the dev rebuild
├── EventListener/      # IconsCommandListener: dumps again after ux:icons:import / ux:icons:lock, prints the new exports
├── Exception/          # UxIconsJsExceptionInterface and the exceptions implementing it (see Domain Exceptions)
├── Finder/             # JavaScriptIconFinder (@internal, ux_icons.finder tag, ux-icons 3.x): imports from the dumped
│                       #   module and <ux-icon name="…"> elements, for ux:icons:lock
├── IconResolver.php    # Resolves an icon with its configured attributes, port of ux-icons' internal IconRenderer
├── IconsDumper.php     # Writes index.js / index.d.ts, loaders.js / loaders.d.ts and icons/<id>.js
└── SilarhiUxIconsJsBundle.php # Bundle class: configuration tree, AssetMapper path, service wiring
assets/                 # @silarhi/ux-icons-js: src/{index,element,react,preact,vue}.ts, test/ (Vitest, parity.test.ts
                        #   compares renderIcon() with the committed ux_icon() renders of docs/src/data)
docs/                   # Starlight site (ux-icons-js-bundle.silarhi.dev); examples/ + scripts/render-examples.php
                        #   render the live examples with ux_icon() into src/data/ (committed, checked by CI)
tests/                  # PHPUnit tests mirroring src/ ("unit" suite), StandaloneDumpTest (the README's "Without the
                        #   bundle"), SilarhiUxIconsJsBundleTest and DependencyInjection/ ("bundle" group),
                        #   Functional/BundleTest ("functional" suite), Fixtures/ (TestKernel, icons, images, assets)
```

## Build & Test Commands

```bash
# Install dependencies (pnpm install sets up the pre-commit hook)
composer install
pnpm install

# Run tests
vendor/bin/phpunit

# Unit tests only, as the "PHPUnit without the bundle dependencies" job runs them
vendor/bin/phpunit --testsuite unit --exclude-group bundle --no-coverage

# Static analysis (level: max)
vendor/bin/phpstan analyse

# Code style check (drop --dry-run --diff to fix)
vendor/bin/php-cs-fixer fix --dry-run --diff

# Code modernization check (not run in CI)
vendor/bin/rector process --dry-run

# composer.json validation + normalization check
composer validate --strict
composer normalize --dry-run

# Lowest dependencies on the lowest PHP (symfony/ux-icons 2.x)
PATH=/opt/homebrew/opt/php@8.2/bin:$PATH composer update --prefer-lowest
PATH=/opt/homebrew/opt/php@8.2/bin:$PATH vendor/bin/phpunit

# JavaScript package
cd assets && pnpm install && pnpm lint && pnpm typecheck && pnpm test && pnpm build

# Documentation examples (commit docs/src/data afterwards)
php docs/scripts/render-examples.php
```

## CI/CD

- **Laminas CI Matrix Action** (`.github/workflows/continuous-integration.yml`): PHPUnit on every supported PHP with
  the lowest and latest dependencies (PHP 8.2 and 8.3 test `symfony/ux-icons` 2.x, 8.4+ both majors). Runs on pull
  requests and pushes to `main` / `*.x`, not on tags.
- The matrix PHPStan job is excluded (`.laminas-ci.json`): PHPStan runs once, "PHPStan on the latest PHP" (8.5,
  latest dependencies), where every version-dependent path exists (the PHP 8.4 `Dom\` API, ux-icons 3.x). Ignore an
  error inline with `@phpstan-ignore`.
- Configured extensions: `pcov`; PHP platform requirements ignored on 8.6; no PHPUnit job on 8.6 (no pcov yet).
- Additional checks: `composer validate --strict && composer normalize --dry-run --diff`, and "PHPUnit without the
  bundle dependencies": it removes `symfony/framework-bundle`, `symfony/dependency-injection`, `symfony/config` and
  `symfony/twig-bundle`, checks the first three are gone, then runs the `unit` suite without the `bundle` group. It
  runs on **PHP 8.4**, not the lowest PHP: there `symfony/ux-icons` resolves to 3.9+, the first version that does not
  require the framework; on 8.2 and 8.3 only ux-icons 2.x installs, which does. Keep `src/` outside
  `SilarhiUxIconsJsBundle.php` and `DependencyInjection/` free of DI and Config APIs.
- JavaScript jobs (in `assets/`): Lint (Biome + typecheck), Test (locked versions, the lowest peer versions, Preact 10) with coverage, Build. "Docs examples" renders the examples on PHP 8.5 and fails if `docs/src/data` changes.
- `CI passed` aggregates every job: it is the only required check of the `main` ruleset, so a new job goes in its
  `needs`. Coverage (PHP + JS) is published to the `badges` branch by the reusable `coverage-report.yml`.
- `docs.yml`: the `silarhi/docs-kit` workflow builds `docs/` on pull requests and deploys it from `main`.
- `publish.yml`: publishes `@silarhi/ux-icons-js` to npm (Trusted Publishing, provenance) when a GitHub release is
  published, with the version taken from the tag.
- pnpm is the package manager (root for the git hooks, `assets/` and `docs/` each with their own lockfile): its version
  is pinned by `packageManager`, and `pnpm-workspace.yaml` lists the dependencies allowed to run install scripts
  (`allowBuilds`).

## Architecture Notes

- **The dump is the contract.** `IconsDumper::dump()` resolves every local icon (icon directory + icon set paths +
  aliases, filtered by the `icons` patterns, `!` excludes) through `IconResolver`, and writes `index.js` (one
  `export const XIcon = {name, attributes, children}` per icon, tree-shakeable), `index.d.ts`, and with
  `dump_loaders` `loaders.js` / `loaders.d.ts` plus one `icons/<id>.js` module per icon for the names known only at
  runtime. Files are rewritten only when their content changes (a watching bundler would rebuild every chunk), stale
  icon modules are removed. Two names with the same export name are an `ExportNameCollisionException`.
- **Same attributes as `ux_icon()`.** `IconResolver` ports the attribute resolution of the final, internal
  `Symfony\UX\Icons\IconRenderer` (default, icon set and suffix attributes, aliases); invocation attributes and the
  automatic `aria-hidden` are applied on the JavaScript side. `assets/test/parity.test.ts` and the docs build compare
  `renderIcon()` with the `ux_icon()` renders committed in `docs/src/data`.
- **No `innerHTML`.** The inner SVG becomes a tree of `[tag, attributes, children?]` tuples (`IconsDumper::children()`):
  on PHP 8.4+ with `Dom\HTMLDocument` (parsed like a browser parses the `ux_icon()` output), before with the libxml
  HTML 4 parser (`legacyChildren()`), which lowercases names: the SVG tag and attribute names are adjusted back with
  the HTML spec tables.
- **Local icons only.** The resolver is given ux-icons' local SVG registry (`.ux_icons.local_svg_icon_registry`), never
  the chain with Iconify: a dump never downloads. An alias of a remote icon not imported yet is skipped.
- **Wiring through a compiler pass.** `loadExtension()` registers the services with `AbstractArgument`s;
  `UxIconsConfigurationPass` fills them from the `.ux_icons.icon_renderer` and local registry definitions (a
  `MissingUxIconsBundleException` when UXIconsBundle is missing) and tracks the icon directories with `fileExists()`,
  so adding, changing or removing an SVG rebuilds the container in `dev`, which dumps again.
- **AssetMapper**: `prependExtension()` processes the bundle configuration early to map `dump_directory` as
  `var/icons` (`ASSET_MAPPER_NAMESPACE`), only when AssetMapper is available (FrameworkBundle's config before
  Symfony 8.2, `AssetMapperBundle` after).
- **ux:icons:lock / ux:icons:import**: `IconsCommandListener` records the icon names before those commands and dumps
  after them, printing the export names of the new icons; a collision never blocks an import. On ux-icons 3.x,
  `JavaScriptIconFinder` (tagged `ux_icons.finder` only when `IconFinderInterface` exists) returns every candidate name
  of the imported export names (they are not reversible) and the `<ux-icon name>` values.
- **Without the bundle**: `IconResolver`, `IconsDumper` and `DumpIconsCommand` are `new`-able by hand (README
  "Without the bundle", `tests/Command/StandaloneDumpTest.php`). Runtime code never reads the bundle class (loading it
  needs DI): `IconsDumper::PACKAGE` / `LAZY_DIRECTORY` hold the shared names.
- The listener is registered as a `kernel.event_subscriber` without autoconfiguration: Rector's
  `EventSubscriberToAttributeRector` is skipped.

## Domain Exceptions

Every exception the package throws implements `Exception\UxIconsJsExceptionInterface` (extends `Throwable`), so users
catch any of them with one type. Never throw a bare SPL exception from `src/`: add a class to `src/Exception/`,
extending the SPL exception it is. Since 1.1 each one extends the SPL class thrown at its place before, so existing
`catch (LogicException)` / `catch (RuntimeException)` blocks still catch it: keep it that way until the next major.

| Exception                       | Extends            | Thrown by                                     | When                                       |
| ------------------------------- | ------------------ | --------------------------------------------- | ------------------------------------------ |
| `ExportNameCollisionException`  | `LogicException`   | `IconsDumper::dump()`, `iconNames()`          | Two icon names would share one export name |
| `MissingUxIconsBundleException` | `LogicException`   | `UxIconsConfigurationPass`                    | UXIconsBundle is not registered            |
| `InvalidSvgException`           | `RuntimeException` | `IconsDumper::children()`, `legacyChildren()` | The icon body is not valid SVG             |

Exceptions of the dependencies are let through, never wrapped:

| Exception                                            | Thrown by                 | When                                              |
| ---------------------------------------------------- | ------------------------- | ------------------------------------------------- |
| `Symfony\Component\Filesystem\Exception\IOException` | `IconsDumper::dump()`     | A file of the dump directory cannot be written    |
| `Symfony\UX\Icons\Exception\IconNotFoundException`   | `IconResolver::resolve()` | No local icon has this name (the dumper skips it) |

`docs/src/content/docs/reference/services.md` lists them for users: keep both in sync.

## Coding Conventions

- Strict types everywhere: `declare(strict_types=1)` and the SILARHI license header in all PHP files
- PSR-4 autoloading under `Silarhi\UxIconsJsBundle\`
- Code style enforced by PHP-CS-Fixer (`.php-cs-fixer.dist.php`): `@Symfony` and `@Symfony:risky` rulesets
- Static analysis enforced by PHPStan (`phpstan.neon`) at **level max** on `src` and `tests`
- Code modernization by Rector (`rector.php`): PHP sets from the composer floor, deadCode, codeQuality,
  typeDeclarations
- JavaScript: Biome (`assets/biome.json`: 4 spaces, 120 columns, single quotes, no semicolons); Markdown and YAML:
  Prettier. The pre-commit hook (husky + lint-staged) runs them, PHP-CS-Fixer and `composer normalize` on the staged
  files

### Dependency Constraints

- `require` holds only what `src/` uses at runtime. `symfony/framework-bundle`, `symfony/config` and
  `symfony/dependency-injection` stay in `require-dev`, in `conflict` below 6.4 and in `suggest`: only the bundle class
  and `DependencyInjection/` use them. `symfony/http-kernel` stays in `require` (the cache warmer).
- **Integration libraries** (`symfony/*`) keep **wide version ranges** (`^6.4 || ^7.0 || ^8.0`) so the CI matrix
  tests from the lowest to the latest supported versions. Never bump their floors to the installed version; Renovate
  widens them for new majors.
- **Hard floors**: `symfony/ux-icons` 2.36.1 and 3.5 are the first versions with every extension point the bundle needs
  (icon set paths, suffixes, the `IconFactory` / `LocalSvgIconRegistry` constructors); PHP 8.2.
- **QA tools** (composer-normalize, php-cs-fixer, phpstan/\*, phpunit, rector) are bumped with `composer bump:tools`.
  `config.bump-after-update` is left out on purpose: it would raise the Symfony dev dependencies the lowest jobs test.

## Documentation

Document a change in `docs/` (the site at ux-icons-js-bundle.silarhi.dev), never by growing the README: the README is
the landing page (features, requirements, installation, quick start, links). Update `CLAUDE.md` (Repository
Structure, Architecture Notes, Domain Exceptions) and the PHPDoc of the public classes with it. After changing
`docs/examples/` or the rendering code, run `php docs/scripts/render-examples.php` and commit `docs/src/data/`.

`CHANGELOG.md`: an entry under the next version (`## [X.Y.Z] - Unreleased`, semver from the change), never a bare
`[Unreleased]` section, with its link (`[X.Y.Z]: …/compare/vA.B.C...HEAD` until tagged). Prefix breaking changes with
**BC break:**.

## Releases

Follow the `silarhi-package-release` skill: add the version's section to `CHANGELOG.md` and merge it, then publish a
GitHub release whose tag (`v1.2.3`) is on `main` once CI is green. Packagist updates from the GitHub hook, and
`publish.yml` publishes `@silarhi/ux-icons-js` with the tag's version: never bump `assets/package.json` by hand.

## Common Patterns

- **A new configuration option**: add it to `SilarhiUxIconsJsBundle::configure()`, pass it in `loadExtension()`, cover
  it in `tests/Functional/BundleTest.php`, document it in `docs/src/content/docs/reference/configuration.mdx`.
- **A value from the `ux_icons` configuration**: read it from the renderer or local registry definition in
  `UxIconsConfigurationPass`, not from the ux-icons configuration tree (its services are internal but their arguments
  are what `ux_icon()` uses).
- **A change of the dumped format**: change `IconsDumper` and `assets/src/index.ts` together, regenerate the docs
  examples; the JavaScript side must keep rendering exactly what `ux_icon()` renders.
