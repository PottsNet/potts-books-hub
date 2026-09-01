# Potts Books Hub 1.0.1

This maintenance release fixes a navigation regression that could hide unrelated webtrees menu items while viewing Family Books.

## Fixed

- Restricts Books Hub menu suppression to the actual companion book-module menu items.
- Prevents Charts, Lists, Calendar, Reports, Search, account controls and other unrelated navigation items from disappearing when a Family Books route is present in the current URL context.
- Adds direct Potts Modern menu-class recognition for the three companion book modules.
- Retains the 1.0.0 redirect handling for both pretty URLs and `index.php?route=...` webtrees installations.

## Compatibility

- webtrees 2.2.x
- PHP 8.3 or later

## Upgrade

Replace the existing `modules_v4/potts_books_hub/` folder with the release ZIP, then clear the webtrees cache and hard-refresh the browser.

No database or genealogy-data changes are required.
