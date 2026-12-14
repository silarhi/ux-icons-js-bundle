---
paths:
    - 'src/EventListener/**'
    - 'src/Finder/**'
    - 'tests/EventListener/**'
    - 'tests/Finder/**'
    - 'tests/Fixtures/assets/**'
    - 'rector.php'
---

# ux:icons:lock / ux:icons:import integration

- **ux:icons:lock / ux:icons:import**: `IconsCommandListener` records the icon names before those commands and dumps
  after them, printing the export names of the new icons; a collision never blocks an import. On ux-icons 3.x,
  `JavaScriptIconFinder` (tagged `ux_icons.finder` only when `IconFinderInterface` exists) returns every candidate name
  of the imported export names (they are not reversible) and the `<ux-icon name>` values.
- The listener is registered as a `kernel.event_subscriber` without autoconfiguration: Rector's
  `EventSubscriberToAttributeRector` is skipped.
