---
paths:
    - 'src/Exception/**'
    - 'tests/Exception/**'
    - 'docs/src/content/docs/reference/services.md'
---

# Domain Exceptions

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
