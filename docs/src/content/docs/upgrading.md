---
title: Upgrading
description: What to change in your application when you upgrade silarhi/ux-icons-js-bundle and @silarhi/ux-icons-js to a new major release.
---

Since 1.0, the packages follow [Semantic Versioning](https://semver.org/spec/v2.0.0.html): only a major release
(2.0) can break compatibility. Before it, each 0.x minor release could, as a major release would. Upgrade the Composer
and the npm package together: both are released from the same git tag. This page lists, for each release that breaks
something, what needs an action from you. The [CHANGELOG](https://github.com/silarhi/ux-icons-js-bundle/blob/main/CHANGELOG.md)
lists every change.

```bash
composer require silarhi/ux-icons-js-bundle:^1.0
pnpm add @silarhi/ux-icons-js@^1.0
```

## Upgrading to 1.0

1.0 has the same API as 0.5: change the constraints to `^1.0`, nothing else.

## Upgrading to 0.5

### New PHP extensions

The package requires `ext-ctype` and `ext-libxml`, next to `ext-dom`. Most PHP builds have them; if Composer refuses
the update, install them.

### `symfony/framework-bundle` no longer required

`symfony/framework-bundle`, `symfony/config` and `symfony/dependency-injection` are no longer required by the package,
and `symfony/http-kernel` and `symfony/event-dispatcher` are. Nothing changes for an application with a kernel:
`symfony/ux-icons` still requires the framework. If you build the dumper by hand, see
[without the bundle](/reference/services/#without-the-bundle).

## Upgrading to 0.4

### TypeScript 5.4

`loadIcon()`, `getLoadedIcon()`, `useIcon()` and `UXLazyIcon` type the icon names from the loaders, with `NoInfer`:
the types need TypeScript 5.4 or later. Upgrade TypeScript if your build checks the types with an older one.

### `scan_directories` default

The default of [`scan_directories`](/reference/configuration/) now holds `templates/` next to `assets/`, and
`ux:icons:lock` also scans the `.html` and `.twig` files, for the `<ux-icon>` elements. If you set
`scan_directories`, your list replaces the default: add `templates/` to it to find the `<ux-icon>` elements of your
templates.

Before:

```yaml
# config/packages/silarhi_ux_icons_js.yaml
silarhi_ux_icons_js:
    scan_directories: ['%kernel.project_dir%/assets', '%kernel.project_dir%/frontend']
```

After:

```yaml
# config/packages/silarhi_ux_icons_js.yaml
silarhi_ux_icons_js:
    scan_directories:
        - '%kernel.project_dir%/assets'
        - '%kernel.project_dir%/frontend'
        - '%kernel.project_dir%/templates'
```
