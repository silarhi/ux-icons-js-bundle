---
paths:
    - '.github/**'
    - '.laminas-ci.json'
    - 'phpstan.neon'
    - 'phpunit.xml.dist'
---

# CI/CD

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
