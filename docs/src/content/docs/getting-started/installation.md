---
title: Installation
description: Install the Symfony bundle and the @silarhi/ux-icons-js npm package, and register the bundle.
sidebar:
    order: 1
---

The repository ships two packages, released from the same git tag.

| Package                      | Registry                                                               | What it does                                                                                 |
| ---------------------------- | ---------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `silarhi/ux-icons-js-bundle` | [Packagist](https://packagist.org/packages/silarhi/ux-icons-js-bundle) | Dumps your local icons, with their configured attributes, as a JavaScript module.            |
| `@silarhi/ux-icons-js`       | [npm](https://www.npmjs.com/package/@silarhi/ux-icons-js)              | Renders the dumped icons in vanilla JavaScript, React, Preact or Vue, like `ux_icon()` does. |

## Requirements

| Dependency                                                                    | Version            |
| ----------------------------------------------------------------------------- | ------------------ |
| PHP                                                                           | 8.2+               |
| PHP extensions                                                                | ctype, dom, libxml |
| Symfony                                                                       | 6.4 / 7.x / 8.x    |
| [`symfony/ux-icons`](https://symfony.com/bundles/ux-icons/current/index.html) | 2.36.1+ / 3.5+     |
| React (optional peer dependency, for `@silarhi/ux-icons-js/react`)            | 18 / 19            |
| Preact (optional peer dependency, for `@silarhi/ux-icons-js/preact`)          | 10 / 11            |
| Vue (optional peer dependency, for `@silarhi/ux-icons-js/vue`)                | 3                  |

`symfony/ux-icons` 3 needs PHP 8.4. On `symfony/ux-icons` 2.x, `ux:icons:lock` does not find the icons imported in
JavaScript, and boolean attributes follow the 3.x rules: see [compatibility](/reference/compatibility/).

The package suggests two more:

| Package                    | For                                                                                                                             |
| -------------------------- | ------------------------------------------------------------------------------------------------------------------------------- |
| `symfony/asset-mapper`     | Maps the dumped icons as `var/icons` in the import map, see [AssetMapper](/php/asset-mapper/#assetmapper)                       |
| `symfony/framework-bundle` | Registering the bundle; without it, build the dumper by hand, see [without the bundle](/reference/services/#without-the-bundle) |

:::note[Changed in 0.5]
`symfony/framework-bundle`, `symfony/config` and `symfony/dependency-injection` are no longer required by the package:
only the bundle class uses them. `symfony/ux-icons` still requires the framework until
[symfony/ux#4378](https://github.com/symfony/ux/pull/4378) is released.
:::

## PHP

```bash
composer require silarhi/ux-icons-js-bundle
```

Register the bundle after `UXIconsBundle`, whose configuration it reuses:

```php
// config/bundles.php
return [
    // ...
    Symfony\UX\Icons\UXIconsBundle::class => ['all' => true],
    Silarhi\UxIconsJsBundle\SilarhiUxIconsJsBundle::class => ['all' => true],
];
```

No configuration is needed: the icons are dumped into `var/icons/` on the next cache warmup. See the
[configuration reference](/reference/configuration/) to change it.

## JavaScript

```bash
pnpm add @silarhi/ux-icons-js
```

With [AssetMapper](https://symfony.com/doc/current/frontend/asset_mapper.html), add it to the import map instead (with
the React, Preact or Vue entry point if you use it):

```bash
php bin/console importmap:require @silarhi/ux-icons-js @silarhi/ux-icons-js/react
```

The package is an ES module with its TypeScript declarations. Continue with the [quick start](/getting-started/quick-start/).
