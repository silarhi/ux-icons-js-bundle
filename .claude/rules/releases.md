---
paths:
    - 'CHANGELOG.md'
    - '.github/workflows/publish.yml'
    - 'assets/package.json'
---

# Releases

Follow the `silarhi-package-release` skill: add the version's section to `CHANGELOG.md` and merge it, then publish a
GitHub release whose tag (`v1.2.3`) is on `main` once CI is green. Packagist updates from the GitHub hook, and
`publish.yml` publishes `@silarhi/ux-icons-js` with the tag's version: never bump `assets/package.json` by hand.
