# Project Blueprint — Source of Truth

This document tracks the implementation status and remaining work. It is the
canonical reference; keep it in sync with the actual code.

## Status legend

- ✅ Verified — implemented and checked (build or test run).
- 🟡 Implemented — written but not yet executed in a full WordPress runtime.
- ⬜ Not started.

## Summary

A lightweight Gutenberg plugin providing three blocks (Reading Time, Reading
Progress Bar, Reading Summary), a global settings page, and a dependency-free
frontend progress engine.

## Phase status

| Phase | Item | Status | Notes |
| --- | --- | --- | --- |
| 0 | Repository inspection | ✅ | Target dir was empty; prototype artifact lives in `../CWAA`. |
| 1 | Product spec & architecture docs | ✅ | See `docs/`. |
| 2 | Clickable prototype | ✅ (pre-existing) | `CWAA/Reading Time Progress Bar Prototype.html` (Claude artifact). |
| 3 | Gutenberg foundation | ✅ | `block.json` x3, bootstrap, registration, i18n, build. |
| 4 | Reading-time engine | ✅ | PHP + JS mirror; 12/12 standalone checks pass. |
| 5 | Progress engine | 🟡 | Vanilla JS written; needs in-browser verification. |
| 6 | Integration & polish | 🟡 | Editor preview + SSR wired; needs live WP smoke test. |
| 7 | Release prep | 🟡 | Build produces `build/`; zip + WP.org assets pending. |

## Verified in this session

- `npm install` (1453 packages) and `npm run build` — **webpack compiled successfully**; `build/blocks/{reading-time,reading-progress,reading-summary}` produced.
- `php -l` on every PHP file — **no syntax errors**.
- `php tests/verify-calculator.php` — **12 passed, 0 failed**.

## Not yet executed (requires a WordPress runtime)

- PHPUnit integration suite (`tests/*.php`) — needs the WP test library (see `bin/install-wp-tests.sh`).
- PHPCS (WordPress Coding Standards) — `composer` not available in this environment.
- `npm run lint:js` — blocked by a dependency incompatibility (`@typescript-eslint`/`ts-api-utils`) with Node 24 in `@wordpress/scripts@27`. The webpack **build** is unaffected.
- Live editor + frontend smoke test in a real WordPress install.

## Known limitations

- Reading-time accuracy for dynamically generated / embedded content is best-effort (counts the stored post content; see `BLOCK_SPECIFICATION.md`).
- Article-mode progress targets the first matching content container (`.entry-content, article, main, .wp-block-post-content`); unusual themes may need a different selector.
- Only one fixed bar per edge (top/bottom) is activated; duplicates are hidden.

## Next steps

1. Install into a local WordPress (6.4+) and smoke-test the editor + frontend.
2. Run PHPUnit against the WP test suite.
3. Resolve the eslint toolchain mismatch (pin Node 18/20 in CI, which is already configured).
4. Generate the `.pot` file (`npm run makepot`, requires wp-cli) and build the release zip (`npm run plugin-zip`).
5. Capture screenshots for `readme.txt`.
