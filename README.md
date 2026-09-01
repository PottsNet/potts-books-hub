# Potts Books Hub

Potts Books Hub is a lightweight navigation module for webtrees 2.2.x. It combines supported Potts book modules under one **Books** dropdown while leaving each book module independent.

Current version: **1.0.1**

## Supported book modules

When installed and enabled, the hub can detect these companion modules:

- Potts Family Books → **Family Books**
- Potts Narrative Ancestor Book → **Ancestor Story Book**
- Potts Descendant Story Book → **Descendant Story Book**

Only supported modules that webtrees currently considers enabled are shown.

## What the hub does

- adds one **Books** item to the main webtrees navigation
- places each enabled supported book module inside that dropdown
- hides the corresponding separate top-level book menu items while the hub is enabled
- restores normal standalone menu behaviour when the hub is disabled or removed
- does not alter genealogy data, generated books, book settings or stored content
- does not create a PHP dependency between the book modules

The hub uses its own small redirect route for each menu entry. Version 1.0.1 supports both pretty URLs and webtrees installations that use `index.php?route=...` URLs.

Version 1.0.1 also tightens menu suppression so only the actual companion book-module menu items are hidden. This prevents unrelated webtrees navigation items from disappearing when a Family Books route is present in the current URL context.

## Requirements

- webtrees 2.2.x
- PHP 8.3 or later, matching the requirements of webtrees 2.2.x
- at least one supported Potts book module for the menu to contain an entry

## Installation

1. Download `potts_books_hub-1.0.1.zip` from the GitHub release assets.
2. Extract the ZIP.
3. Upload the `potts_books_hub` folder to the webtrees `modules_v4` directory so the installed path is exactly:

   `modules_v4/potts_books_hub/`

4. Open **Control panel → Modules → All modules** and enable **Potts Books Hub**.
5. Keep the individual book modules that you want in the dropdown enabled.
6. Clear the webtrees cache and hard-refresh the browser if old menu entries remain visible.

Do not use GitHub's automatically generated source-code ZIP as the installation package. Use the release asset so the folder layout is predictable.

## Upgrade

Replace the existing `modules_v4/potts_books_hub` folder with the folder from the new release ZIP, then clear the webtrees cache and refresh the browser.

The module stores no genealogy data and has no module-specific database schema, so there is no data migration step.

## Compatibility and themes

Potts Books Hub is designed for webtrees 2.2.x and has been structured to work independently of the active theme.

It uses module-specific selectors first and a short-lived route-based navigation cleanup as a fallback. The fallback now verifies that a matching link belongs to one of the three companion book-module menu items before hiding it, avoiding accidental suppression of unrelated navigation links. Direct Potts Modern menu-class variants are also recognised.

Test the module with your active theme after installation, particularly if the theme substantially changes webtrees navigation markup.

## Behaviour when modules are disabled

- Disable one supported book module: its entry disappears from the Books dropdown.
- Re-enable it: the entry returns after reload or cache clearing if required.
- Disable Potts Books Hub: each enabled book module returns to its own normal menu entry.
- Remove Potts Books Hub: the companion modules continue to operate independently.

## Privacy and data

Potts Books Hub is a navigation-only module. It does not read, write, export or modify GEDCOM records, media, user data or book content.

Access to the linked book modules remains governed by webtrees and by each companion module's own behaviour.

## Support

Report bugs or request enhancements through the GitHub issue tracker:

`https://github.com/PottsNet/potts-books-hub/issues`

When reporting a problem, include:

- Potts Books Hub version
- webtrees version
- PHP version
- active theme
- which supported Potts book modules are installed and enabled
- whether pretty URLs are enabled
- browser and device
- a screenshot and browser-console error if relevant

## Licence

Copyright © 2026 Jason Potts.

Potts Books Hub is free software licensed under the GNU General Public License, version 3 or later. See `LICENSE`.
