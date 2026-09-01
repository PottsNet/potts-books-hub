# Changelog

## 1.0.1 — 2 September 2026

- Fixed the Books Hub menu-suppression script hiding unrelated webtrees navigation items while viewing the Family Books route.
- Restricted JavaScript suppression to menu items whose CSS class identifies one of the three companion book modules.
- Added direct Potts Modern menu-class selectors so the individual book-module entries can be hidden without relying on broad route matching.
- Preserved the single Books dropdown while leaving Charts, Lists, Calendar, Reports, Search, account controls and other navigation untouched.
- Retained the 1.0.0 redirect handling for both pretty URLs and `index.php?route=...` installations.

## 1.0.0 — 25 August 2026

First stable release.

- Promoted Potts Books Hub from alpha testing to stable release status.
- Added reliable redirects for both pretty URLs and `index.php?route=...` webtrees installations.
- Retained independent detection of Potts Family Books, Potts Narrative Ancestor Book and Potts Descendant Story Book.
- Shows only supported book modules that webtrees currently considers enabled.
- Keeps one Books dropdown while suppressing the corresponding separate top-level book menu entries.
- Keeps route-based menu cleanup limited to navigation areas so ordinary content links remain visible.
- Confirmed PHP 8.3+ and webtrees 2.2.x release requirements.
- Corrected package licence identification and refreshed installation, upgrade, support and testing documentation.

## 0.1.0-alpha.2 — 19 July 2026

- Added route-based menu suppression for the individual Family Books, Your Book and Descendant Book entries.
- Used a short-lived MutationObserver so menus inserted or rearranged by the active theme are also cleaned up.
- Restricted suppression to header and navigation areas and left ordinary links inside pages untouched.
- Kept the single Books dropdown and its three detected module links.

## 0.1.0-alpha.1 — 19 July 2026

Initial testing release.

- Added one **Books** menu with a dropdown.
- Detected Potts Family Books, Potts Narrative Ancestor Book and Potts Descendant Story Book independently.
- Supported hyphen and underscore module-folder naming variants.
- Showed only supported book modules that webtrees currently considered enabled, with a safe file-system fallback if the module service was unavailable.
- Hid the original separate top-level book entries while the hub was enabled.
- Preserved standalone operation when the hub was disabled or not installed.
- Used redirect routes rather than creating PHP dependencies between the book modules.
