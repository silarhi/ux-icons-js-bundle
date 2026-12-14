---
paths:
    - 'docs/src/**'
    - 'docs/examples/**'
    - 'docs/scripts/**'
    - 'docs/astro.config.mjs'
    - 'README.md'
    - 'assets/README.md'
    - 'CHANGELOG.md'
---

# Documentation

Document a change in `docs/` (the site at ux-icons-js-bundle.silarhi.dev), never by growing the README: the README is
the landing page (features, requirements, installation, quick start, links). Update the Repository
Structure of `CLAUDE.md`, the architecture note or exception entry in its topic rule file (`.claude/rules/`, see the
Topic Rules table) and the PHPDoc of the public classes with it. After changing
`docs/examples/` or the rendering code, run `php docs/scripts/render-examples.php` and commit `docs/src/data/`.

`CHANGELOG.md`: an entry under the next version (`## [X.Y.Z] - Unreleased`, semver from the change), never a bare
`[Unreleased]` section, with its link (`[X.Y.Z]: …/compare/vA.B.C...HEAD` until tagged). Prefix breaking changes with
**BC break:**.
