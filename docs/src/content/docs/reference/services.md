---
title: Services and commands
description: The services, console command, extension points and exceptions of the bundle, and its public classes for an application without the bundle.
sidebar:
    order: 2
---

## Services

The bundle registers these services. They are private: inject them with autowiring, or by ID in your service
configuration.

| Service ID                             | Class                                              | Autowiring alias                      |
| -------------------------------------- | -------------------------------------------------- | ------------------------------------- |
| `silarhi_ux_icons_js.dumper`           | `Silarhi\UxIconsJsBundle\IconsDumper`              | `Silarhi\UxIconsJsBundle\IconsDumper` |
| `silarhi_ux_icons_js.icon_resolver`    | `Silarhi\UxIconsJsBundle\IconResolver`             |                                       |
| `silarhi_ux_icons_js.command.dump`     | `Silarhi\UxIconsJsBundle\Command\DumpIconsCommand` |                                       |
| `silarhi_ux_icons_js.cache_warmer`     | Internal, tagged `kernel.cache_warmer`             |                                       |
| `silarhi_ux_icons_js.icon_finder`      | Internal, tagged `ux_icons.finder`                 |                                       |
| `silarhi_ux_icons_js.command_listener` | Internal, tagged `kernel.event_subscriber`         |                                       |

`silarhi_ux_icons_js.icon_finder` only exists with `symfony/ux-icons` 3, whose `ux:icons:lock` command has the
`ux_icons.finder` extension point: see [compatibility](/reference/compatibility/).

### `IconsDumper`

| Method                                  | Returns        | Description                                                           |
| --------------------------------------- | -------------- | --------------------------------------------------------------------- |
| `dump()`                                | `list<string>` | Dumps the icons, and returns their names                              |
| `iconNames()`                           | `list<string>` | The names of the icons a dump would export, without writing any file  |
| `IconsDumper::exportName(string $name)` | `string`       | The export name of an icon: `lucide:trash-2` gives `LucideTrash2Icon` |

Inject it to dump the icons again after your code writes an SVG file in the icon directory:

```php
// src/Icon/IconUploader.php
namespace App\Icon;

use Silarhi\UxIconsJsBundle\IconsDumper;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class IconUploader
{
    public function __construct(
        private readonly IconsDumper $iconsDumper,
        #[Autowire('%kernel.project_dir%/assets/icons')]
        private readonly string $iconDir,
    ) {
    }

    /**
     * @return string the export name of the new icon
     */
    public function upload(UploadedFile $file, string $name): string
    {
        $file->move($this->iconDir, $name . '.svg');
        $this->iconsDumper->dump();

        return IconsDumper::exportName($name);
    }
}
```

## Extension points

The bundle defines no extension interface nor tag of its own, and its classes are final. It plugs into
`symfony/ux-icons`:

- `silarhi_ux_icons_js.icon_finder` implements `Symfony\UX\Icons\IconFinderInterface`, tagged `ux_icons.finder`: it
  gives `ux:icons:lock` the icons imported in JavaScript and the names of the `<ux-icon>` elements.
- The attributes are read from the internal services `.ux_icons.icon_renderer` and `.ux_icons.local_svg_icon_registry`
  of `symfony/ux-icons`, when the container is compiled.

## Console command

### `ux-icons-js:dump`

Dumps the local icons as a JavaScript module, into the [`dump_directory`](/reference/configuration/). The command
takes no argument and no option of its own; with `-v`, it lists the dumped icon names.

```bash
php bin/console ux-icons-js:dump -v
```

```text
 * lucide:trash-2
 * user

 [OK] Dumped 2 icon(s).
```

## Events

The bundle dispatches no event. It listens to the `console.command` and `console.terminate` events of the
`ux:icons:import` and `ux:icons:lock` commands, to dump the icons again after them and print the export names of the
new icons: see [remote icons](/php/remote-icons/).

## Exceptions

:::note[Added in 1.1]
Every exception of the bundle implements `Silarhi\UxIconsJsBundle\Exception\UxIconsJsExceptionInterface`, and
extends the exception thrown at its place before: a `catch (LogicException)` or `catch (RuntimeException)` block still
catches it.
:::

The exceptions of the bundle are in the `Silarhi\UxIconsJsBundle\Exception` namespace. Catch
`UxIconsJsExceptionInterface` to handle any of them:

| Exception                       | Extends            | Thrown by                                         | When                                                                                                  |
| ------------------------------- | ------------------ | ------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `MissingUxIconsBundleException` | `LogicException`   | The container compilation                         | `UXIconsBundle` is not registered in `config/bundles.php`                                             |
| `ExportNameCollisionException`  | `LogicException`   | `IconsDumper::dump()`, `IconsDumper::iconNames()` | Two icons map to the same export name, e.g. `sub:check` and the alias `sub-check`: rename one of them |
| `InvalidSvgException`           | `RuntimeException` | `IconsDumper::dump()`, `IconsDumper::children()`  | The body of an SVG file cannot be parsed                                                              |

The bundle lets these exceptions of its dependencies through:

| Exception                                            | Thrown by                 | When                                                                                                          |
| ---------------------------------------------------- | ------------------------- | ------------------------------------------------------------------------------------------------------------- |
| `Symfony\Component\Filesystem\Exception\IOException` | `IconsDumper::dump()`     | A file of the dump directory cannot be written or removed                                                     |
| `Symfony\UX\Icons\Exception\IconNotFoundException`   | `IconResolver::resolve()` | No local icon has this name. `IconsDumper` skips these icons, e.g. an alias of a remote icon not imported yet |

The icons are dumped on cache warmup, so an export name collision also makes `cache:clear` fail, with both icon names
in the message.

## Without the bundle

:::note[Added in 0.5]
`IconResolver` and `DumpIconsCommand` are public API, and the package no longer requires `symfony/framework-bundle`.
:::

An application without a kernel builds the dumper by hand, with the values of its `ux_icons` configuration:

```php
// bin/dump-icons.php
<?php

use Silarhi\UxIconsJsBundle\IconResolver;
use Silarhi\UxIconsJsBundle\IconsDumper;
use Symfony\UX\Icons\IconFactory;
use Symfony\UX\Icons\Registry\LocalSvgIconRegistry;

require dirname(__DIR__) . '/vendor/autoload.php';

$projectDir = dirname(__DIR__);
$iconDir = $projectDir . '/assets/icons';                     // icon_dir
$iconSetPaths = ['flags' => $projectDir . '/assets/flags'];  // icon_sets.*.path
$aliases = ['delete' => 'lucide:trash-2'];                    // aliases

$resolver = new IconResolver(
    new LocalSvgIconRegistry(new IconFactory(), $iconDir, $iconSetPaths),
    ['fill' => 'currentColor'],       // default_icon_attributes
    $aliases,
    ['flags' => ['class' => 'flag']], // icon_sets.*.icon_attributes
);
$dumper = new IconsDumper($resolver, $iconDir, $iconSetPaths, $aliases, $projectDir . '/var/icons');

$names = $dumper->dump();
echo count($names) . " icon(s) dumped\n";
```

To run it as `ux-icons-js:dump` instead, add `new DumpIconsCommand($dumper)` to your console application with its
`addCommands()` method.

| Constructor argument | `IconResolver`                                                                     | `IconsDumper`                                                    |
| -------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------- |
| 1                    | `$registry`: a registry of local icons, never one that downloads                   | `$resolver`: the `IconResolver`                                  |
| 2                    | `$defaultIconAttributes`: `default_icon_attributes`                                | `$iconDir`: `icon_dir`                                           |
| 3                    | `$iconAliases`: `aliases`                                                          | `$iconSetPaths`: `icon_sets.*.path`, by icon set                 |
| 4                    | `$iconSetsAttributes`: `icon_sets.*.icon_attributes`, by icon set                  | `$aliases`: `aliases`                                            |
| 5                    | `$iconSuffixAttributes`: `icon_sets.*.suffixes`, by icon set, longest suffix first | `$dumpDir`: [`dump_directory`](/reference/configuration/)        |
| 6                    |                                                                                    | `$dumpTypeScript` (`true`): `dump_typescript`                    |
| 7                    |                                                                                    | `$patterns` (`[]`): [`icons`](/php/dumping/#filtering-the-icons) |
| 8                    |                                                                                    | `$dumpLoaders` (`true`): `dump_loaders`                          |

`LocalSvgIconRegistry` and `IconFactory` are internal to `symfony/ux-icons`, with the same constructor in every version
this bundle supports (2.36.1+ and 3.5+). Without the bundle, nothing dumps the icons on cache warmup nor after
`ux:icons:import`: run the script or the command.
