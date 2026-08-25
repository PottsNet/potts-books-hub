# Testing guide — 1.0.0

## Core navigation

1. Install and enable Potts Books Hub while all three supported book modules are enabled.
2. Confirm the main navigation shows one **Books** item rather than separate top-level book items.
3. Open the dropdown and confirm these entries appear:
   - Family Books
   - Ancestor Story Book
   - Descendant Story Book
4. Open each entry and confirm it reaches the correct module page for the current tree.
5. Disable one book module and refresh. Confirm that item disappears from the Books dropdown.
6. Re-enable the book module and clear the webtrees cache if required. Confirm it returns.
7. Disable Potts Books Hub. Confirm each enabled book module returns to its ordinary separate menu entry.

## URL-mode regression

Repeat the link-opening checks in both supported webtrees URL configurations where available:

1. Pretty URLs enabled, for example `/tree/OurFamily/potts-books-hub/family-books`.
2. Pretty URLs disabled, where webtrees uses an `index.php?route=...` URL.
3. Confirm all three hub entries reach their intended companion-module routes in both modes.

## Theme and responsive checks

1. Test with Potts Modern Theme.
2. Test with at least one standard webtrees theme.
3. Check desktop navigation.
4. Check tablet navigation.
5. Check phone navigation.
6. Confirm the dropdown remains usable with keyboard navigation.

## Duplicate-menu regression

1. Enable Potts Family Books, Potts Narrative Ancestor Book, Potts Descendant Story Book and Potts Books Hub.
2. Reload a tree page.
3. Confirm only one top-level Books item remains.
4. Confirm its dropdown contains the three enabled supported books.
5. Confirm matching book links in ordinary page content are still visible.
6. Disable the hub and confirm the individual menu entries return after reload.

## Independence and data safety

1. Open each companion book module directly before enabling the hub and confirm it works.
2. Enable the hub and confirm book content and settings are unchanged.
3. Disable or remove the hub and confirm the companion modules still work.
4. Confirm no genealogy data, book content or module settings are changed by the hub.

The hub is a navigation layer only.
