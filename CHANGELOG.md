# Changelog

All notable changes to `silarhi/ux-icons-js-bundle` (Composer) and `@silarhi/ux-icons-js` (npm) are documented in this
file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Both packages are released from the
same git tag; the npm package version follows that tag.

## [1.1.0] - Unreleased

### Added

- `Silarhi\UxIconsJsBundle\Exception\UxIconsJsExceptionInterface`, implemented by every exception of the bundle, to
  catch any of them with one type. Each exception extends the class thrown at its place before, so existing
  `catch (LogicException)` and `catch (RuntimeException)` blocks still catch it, with the same message:
    - `ExportNameCollisionException` (extends `LogicException`): two icons would share one export name, thrown by
      `IconsDumper::dump()` and `IconsDumper::iconNames()`;
    - `MissingUxIconsBundleException` (extends `LogicException`): `UXIconsBundle` is not registered, thrown when the
      container is compiled;
    - `InvalidSvgException` (extends `RuntimeException`): the body of an icon cannot be parsed as SVG, thrown by
      `IconsDumper::dump()` and `IconsDumper::children()`.

## [1.0.1] - 2026-12-11

### Changed

- With `symfony/ux-icons` 3.9+, which no longer requires the framework
  ([symfony/ux#4378](https://github.com/symfony/ux/pull/4378)), the package installs without
  `symfony/framework-bundle`, `symfony/config` and `symfony/dependency-injection`: a CI job runs the unit tests without
  them, on PHP 8.4 (`symfony/ux-icons` 2.x, the only major on PHP 8.2 and 8.3, still requires the framework).

## [1.0.0] - 2026-12-10

### Changed

- First stable release, with the same API as 0.5.0: from 1.0 on, the Composer and the npm package follow
  [Semantic Versioning](https://semver.org/spec/v2.0.0.html), so a BC break waits for the next major release and a
  minor release only adds features.

## [0.5.0] - 2026-11-27

### Added

- `IconResolver` and the `ux-icons-js:dump` command (`DumpIconsCommand`) are public API: an application without a
  kernel builds `IconsDumper` and the command by hand, see "Without the bundle" in the README.

### Changed

- `symfony/framework-bundle`, `symfony/config` and `symfony/dependency-injection` are no longer required: only the
  bundle class and its compiler pass use them, and a kernel always has them (`conflict` keeps them at 6.4+).
  `symfony/http-kernel` (the cache warmer) and `symfony/event-dispatcher` (the listener of `ux:icons:import` and
  `ux:icons:lock`) are required instead, with `ext-ctype` and `ext-libxml`. `symfony/ux-icons` still requires the
  framework until [symfony/ux#4378](https://github.com/symfony/ux/pull/4378) is released.
- The CI job running PHPUnit without the framework, `symfony/config` and `symfony/dependency-injection` comes once
  symfony/ux#4378 is released.

## [0.4.0] - 2026-11-26

### Added

- In `dev`, adding, changing or removing an SVG file of the icon directory or of an icon set `path` dumps the icons
  again: the directories are tracked by the container, like the translation directories.
- `@silarhi/ux-icons-js/element`: `defineIconElement(loaders)` registers a `<ux-icon name="…">` custom element, a
  placeholder replaced by the `<svg>` of `ux_icon()` once its icon is loaded, for Twig templates, Turbo Streams and
  Stimulus controllers. `ux:icons:lock` finds the names of these elements.
- `useIcon(loaders, name)`: a React and Preact hook, and a Vue composable, returning an icon loaded by its name.
- `preloadIcons(loaders, names)` loads several icons at once, `hasIcon(loaders, name)` tells whether the dump knows a
  name.
- The `icons` option dumps only the matching icons (`lucide:*`, `!lucide:*-off`), the `dump_loaders` option skips
  `loaders.js` and the icon modules.

### Changed

- `loadIcon()`, `getLoadedIcon()`, `useIcon()` and `UXLazyIcon` type the names from the loaders: editors suggest the
  dumped names, any other string is still accepted. The types need TypeScript 5.4+.
- `scan_directories` also scans `templates/` by default, and `.html` and `.twig` files.
- React and Preact `UXLazyIcon` render an icon loaded earlier at once when their `name` changes.

## [0.3.2] - 2026-10-29

### Changed

- No change to the library code: dependency updates, and `composer.json` links the documentation site.
- The npm package is published by a hardened workflow: build and publish in separate jobs, actions pinned by SHA,
  release tags must be on `main`.

## [0.3.1] - 2026-10-23

### Changed

- `@silarhi/ux-icons-js/preact` also supports Preact 11 (`^10.0 || ^11.0`), and its types work with every Preact 10
  release.
- The CI also runs the JavaScript tests on the lowest supported React, Vue and Preact versions, and on Preact 10.

## [0.3.0] - 2026-10-23

### Added

- `@silarhi/ux-icons-js/preact`: `UXIcon` and `UXLazyIcon` components for Preact 10, without `preact/compat`. Preact
  takes HTML attribute names, so the dumped attributes are given as they are; `className` replaces the dumped class
  like `class`.

## [0.2.0] - 2026-10-20

### Added

- Load an icon by a name known only at runtime, e.g. from an API response: the dump adds one module per icon and
  `var/icons/loaders.js`; `loadIcon(loaders, name)` downloads that icon alone, and the new React and Vue `UXLazyIcon`
  components render it by `name`, with a fallback while it loads.

## [0.1.2] - 2026-10-20

### Changed

- The test suite covers every line of the bundle. The code reached only on PHP < 8.4 or without `symfony/asset-mapper`
  is written as single expressions; no behavior change.

## [0.1.1] - 2026-10-20

### Changed

- Development dependency and CI updates only; no runtime changes.

## [0.1.0] - 2026-10-20

### Added

- Backport of [symfony/ux#4072](https://github.com/symfony/ux/pull/4072) on top of an unmodified `symfony/ux-icons`
  2.36.1+ or 3.5+, from PHP 8.2 and Symfony 6.4: dump local icons as a JavaScript module on cache warmup or with
  `ux-icons-js:dump`, with the same attributes and configuration as `ux_icon()`.
- `@silarhi/ux-icons-js`: `renderIcon()`, `createIconElement()` and `resolveIcon()`, plus React and Vue `UXIcon`
  components, without `innerHTML`.
- `ux:icons:lock` finds the icons imported in JavaScript files (`symfony/ux-icons` 3.x); `ux:icons:lock` and
  `ux:icons:import` dump the icons again and print the export name of each new icon.
- Documentation site: [ux-icons-js-bundle.silarhi.dev](https://ux-icons-js-bundle.silarhi.dev).

### Fixed

- Compared with symfony/ux#4072, `resolveIcon()` keeps the position of an attribute dumped as `false` or given as
  `null` when it is set again, so `renderIcon()` output is byte for byte identical to `ux_icon()`.

[1.1.0]: https://github.com/silarhi/ux-icons-js-bundle/compare/v1.0.1...v1.1.0
[1.0.1]: https://github.com/silarhi/ux-icons-js-bundle/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.5.0...v1.0.0
[0.5.0]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.4.0...v0.5.0
[0.4.0]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.3.2...v0.4.0
[0.3.2]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.3.1...v0.3.2
[0.3.1]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.3.0...v0.3.1
[0.3.0]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.1.2...v0.2.0
[0.1.2]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/silarhi/ux-icons-js-bundle/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/silarhi/ux-icons-js-bundle/releases/tag/v0.1.0
