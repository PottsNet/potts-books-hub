# Potts Books Hub 1.0.0

Potts Books Hub 1.0.0 is the first stable public release of the navigation hub for the Potts webtrees book modules.

## Highlights

- One **Books** dropdown for supported Potts book modules.
- Automatic detection of enabled Potts Family Books, Potts Narrative Ancestor Book and Potts Descendant Story Book modules.
- Separate book menu entries are hidden only while the hub is enabled.
- Companion modules remain independent and continue to work normally without the hub.
- Redirect handling supports both pretty URLs and webtrees `index.php?route=...` URLs.
- Navigation cleanup is restricted to menu areas and does not hide ordinary links in page content.
- No genealogy data, book content or module settings are changed.

## Requirements

- webtrees 2.2.x
- PHP 8.3 or later

## Installation

Download the release asset `potts_books_hub-1.0.0.zip`, extract it and upload the `potts_books_hub` folder to `modules_v4/`. Enable **Potts Books Hub** in **Control panel → Modules → All modules**.

Keep the supported companion book modules enabled if you want them to appear in the dropdown.

## Upgrade from an alpha release

Replace the existing `potts_books_hub` folder with the 1.0.0 release folder, then clear the webtrees cache and hard-refresh the browser.

There is no data migration because the hub stores no genealogy data or book content.
