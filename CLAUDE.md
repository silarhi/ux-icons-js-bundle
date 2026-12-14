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
- pnpm is the package manager (root for the git hooks, `assets/` and `docs/` each with their own lockfile): its version
  is pinned by `packageManager`, and `pnpm-workspace.yaml` lists the dependencies allowed to run install scripts
  (`allowBuilds`).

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

## Architecture Notes

The architecture notes live in the topic rules below.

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

## Topic Rules

Detailed conventions live in `.claude/rules/` and load automatically when a matching file is read. When planning or
starting something new before opening such a file, read the rule first.

| Rule               | Covers                                                                | Loads with                                                                          |
| ------------------ | --------------------------------------------------------------------- | ----------------------------------------------------------------------------------- |
| `dumper.md`        | The dump contract, `IconResolver` parity, SVG tree, local icons only  | `src/IconsDumper.php`, `src/IconResolver.php`, `src/Command`, `assets/src/index.ts` |
| `bundle.md`        | Compiler pass, AssetMapper mapping, standalone use, new config option | `src/SilarhiUxIconsJsBundle.php`, `src/DependencyInjection`, `tests/Functional`     |
| `icon-commands.md` | `ux:icons:lock` / `ux:icons:import` listener and JavaScript finder    | `src/EventListener`, `src/Finder`, their tests, `rector.php`                        |
| `exceptions.md`    | Domain exception classes and the dependencies' exceptions             | `src/Exception`, `tests/Exception`, `reference/services.md`                         |
| `dependencies.md`  | `require` vs `require-dev`, version ranges, hard floors, `bump:tools` | `composer.json`, `renovate.json`                                                    |
| `ci.md`            | CI jobs, Laminas matrix, "without the bundle" job, docs and publish   | `.github`, `.laminas-ci.json`, `phpstan.neon`, `phpunit.xml.dist`                   |
| `documentation.md` | Where to document a change, docs examples, CHANGELOG entries          | `docs/src`, `docs/examples`, `docs/scripts`, `README.md`, `CHANGELOG.md`            |
| `releases.md`      | GitHub release, Packagist, npm publish from the tag                   | `CHANGELOG.md`, `.github/workflows/publish.yml`, `assets/package.json`              |

Applies everywhere, even outside those paths:

- **No DI or Config outside the bundle class**: keep `src/` outside `SilarhiUxIconsJsBundle.php` and
  `DependencyInjection/` free of them (see `ci.md`, `dependencies.md`).
- **Exceptions**: never throw a bare SPL exception from `src/`, add a class to `src/Exception/` (see `exceptions.md`).
- **Parity with `ux_icon()`**: the JavaScript side must keep rendering exactly what `ux_icon()` renders (see
  `dumper.md`).
- **A change** is documented in `docs/`, never by growing the README, and gets a `CHANGELOG.md` entry under
  `## [X.Y.Z] - Unreleased` (see `documentation.md`).
- **Releases** follow the `silarhi-package-release` skill (see `releases.md`).
