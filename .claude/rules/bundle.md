---
paths:
    - 'src/SilarhiUxIconsJsBundle.php'
    - 'src/DependencyInjection/**'
    - 'tests/SilarhiUxIconsJsBundleTest.php'
    - 'tests/DependencyInjection/**'
    - 'tests/Functional/**'
    - 'tests/Fixtures/TestKernel.php'
    - 'tests/Command/StandaloneDumpTest.php'
    - 'docs/src/content/docs/reference/configuration.mdx'
    - 'docs/src/content/docs/php/asset-mapper.md'
---

# Bundle wiring

- **Wiring through a compiler pass.** `loadExtension()` registers the services with `AbstractArgument`s;
  `UxIconsConfigurationPass` fills them from the `.ux_icons.icon_renderer` and local registry definitions (a
  `MissingUxIconsBundleException` when UXIconsBundle is missing) and tracks the icon directories with `fileExists()`,
  so adding, changing or removing an SVG rebuilds the container in `dev`, which dumps again.
- **AssetMapper**: `prependExtension()` processes the bundle configuration early to map `dump_directory` as
  `var/icons` (`ASSET_MAPPER_NAMESPACE`), only when AssetMapper is available (FrameworkBundle's config before
  Symfony 8.2, `AssetMapperBundle` after).
- **Without the bundle**: `IconResolver`, `IconsDumper` and `DumpIconsCommand` are `new`-able by hand (README
  "Without the bundle", `tests/Command/StandaloneDumpTest.php`). Runtime code never reads the bundle class (loading it
  needs DI): `IconsDumper::PACKAGE` / `LAZY_DIRECTORY` hold the shared names.

## Common Patterns

- **A new configuration option**: add it to `SilarhiUxIconsJsBundle::configure()`, pass it in `loadExtension()`, cover
  it in `tests/Functional/BundleTest.php`, document it in `docs/src/content/docs/reference/configuration.mdx`.
- **A value from the `ux_icons` configuration**: read it from the renderer or local registry definition in
  `UxIconsConfigurationPass`, not from the ux-icons configuration tree (its services are internal but their arguments
  are what `ux_icon()` uses).
