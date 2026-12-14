---
paths:
    - 'composer.json'
    - 'renovate.json'
---

# Dependency Constraints

- `require` holds only what `src/` uses at runtime. `symfony/framework-bundle`, `symfony/config` and
  `symfony/dependency-injection` stay in `require-dev`, in `conflict` below 6.4 and in `suggest`: only the bundle class
  and `DependencyInjection/` use them. `symfony/http-kernel` stays in `require` (the cache warmer).
- **Integration libraries** (`symfony/*`) keep **wide version ranges** (`^6.4 || ^7.0 || ^8.0`) so the CI matrix
  tests from the lowest to the latest supported versions. Never bump their floors to the installed version; Renovate
  widens them for new majors.
- **Hard floors**: `symfony/ux-icons` 2.36.1 and 3.5 are the first versions with every extension point the bundle needs
  (icon set paths, suffixes, the `IconFactory` / `LocalSvgIconRegistry` constructors); PHP 8.2.
- **QA tools** (composer-normalize, php-cs-fixer, phpstan/\*, phpunit, rector) are bumped with `composer bump:tools`.
  `config.bump-after-update` is left out on purpose: it would raise the Symfony dev dependencies the lowest jobs test.
