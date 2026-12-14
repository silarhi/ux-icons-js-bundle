---
paths:
    - 'src/IconsDumper.php'
    - 'src/IconResolver.php'
    - 'src/Command/**'
    - 'src/CacheWarmer/**'
    - 'tests/IconsDumperTest.php'
    - 'tests/IconResolverTest.php'
    - 'tests/Command/**'
    - 'tests/Fixtures/icons/**'
    - 'tests/Fixtures/images/**'
    - 'tests/Fixtures/suffixes/**'
    - 'assets/src/index.ts'
    - 'assets/test/parity.test.ts'
    - 'docs/scripts/render-examples.php'
    - 'docs/examples/**'
    - 'docs/src/content/docs/php/dumping.mdx'
    - 'docs/src/content/docs/php/remote-icons.md'
    - 'docs/src/content/docs/reference/differences.md'
---

# The dump: resolver and dumper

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

## Common Patterns

- **A change of the dumped format**: change `IconsDumper` and `assets/src/index.ts` together, regenerate the docs
  examples; the JavaScript side must keep rendering exactly what `ux_icon()` renders.
