# Reading Time & Smooth Progress Bar

Lightweight, native Gutenberg blocks for **estimated reading time** and a **smooth reading progress bar** — no frontend framework, no jQuery, no external dependencies.

![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-blue) ![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb3) ![License](https://img.shields.io/badge/license-GPL--2.0--or--later-green)

## Why this plugin

Most reading-time / progress plugins ship a shortcode and a blob of jQuery. This one is built the modern way:

- **Three native Gutenberg blocks**, registered from `block.json` with full Inspector Controls.
- **Server-side reading time** calculated from the real post content (never the block's own label).
- **A ~3 KB vanilla-JS progress engine** that only loads on pages that actually use a progress bar.
- **Accessibility first**: reduced-motion support, `progressbar` semantics, no scroll-spam announcements.
- **No build step required on your server** — compiled assets ship in `build/` and `assets/`.

## Blocks

| Block | Slug | Rendering | Purpose |
| --- | --- | --- | --- |
| Reading Time | `rtsp/reading-time` | Dynamic (PHP) | Estimated minutes from post content |
| Reading Progress Bar | `rtsp/reading-progress` | Dynamic (PHP) + vanilla JS | Scroll progress (page or article) |
| Reading Summary | `rtsp/reading-summary` | Dynamic (PHP) + vanilla JS | Combined time + inline progress |

All three appear in the inserter under the **Reading Experience** category.

## Installation

### From a release zip (recommended for site owners)

1. Download the plugin zip (contains the compiled `build/` and `assets/` folders).
2. In WordPress: **Plugins → Add New → Upload Plugin**.
3. Activate. No Node.js or build step needed on the server.

### From source (for developers)

```bash
npm install      # install dev tooling (@wordpress/scripts)
npm run build    # compile src/ -> build/
```

Then symlink or copy the folder into `wp-content/plugins/`.

## Usage

1. Edit a post or page.
2. Open the inserter and search for **Reading Time**, **Reading Progress Bar**, or **Reading Summary**.
3. Insert a block and adjust the **Inspector Controls** on the right.
4. Save and preview the frontend.

Global defaults live under **Settings → Reading Time & Progress**. Any block-level setting overrides the global default.

## How reading time is calculated

```
minutes = max(1, ceil(word_count / words_per_minute))
```

- Word count is taken from the **post content** (or **excerpt**, if you pick that scope), after stripping HTML, scripts, styles, and block-delimiter comments.
- Stray punctuation (a lone `&`, etc.) is not counted; CJK characters are counted individually.
- Empty content renders nothing on the frontend and a helpful placeholder in the editor.
- See [`docs/BLOCK_SPECIFICATION.md`](docs/BLOCK_SPECIFICATION.md) for how shortcodes, reusable blocks and dynamic content affect the estimate.

## How progress is calculated

- **Page mode:** `scrollY / (scrollHeight − viewportHeight)`, clamped to 0–100%.
- **Article mode:** progress of the nearest content container (`.entry-content`, `article`, `main`, `.wp-block-post-content`) through the viewport.
- Updates are coalesced with `requestAnimationFrame`, listeners are passive, and `ResizeObserver` handles late layout changes (e.g. images loading).

## Performance

- Frontend JS is plain ES5-compatible vanilla JS (`assets/progress-view.js`), enqueued **only** when a progress/summary block renders.
- No React, jQuery, or external requests on the frontend.
- The fill animates via `transform: scaleX()` to avoid layout thrash; transitions are disabled under `prefers-reduced-motion`.

## Development commands

| Command | What it does |
| --- | --- |
| `npm run build` | Compile blocks to `build/` |
| `npm run start` | Watch mode |
| `npm run plugin-zip` | Produce a distributable zip |
| `php tests/verify-calculator.php` | Fast standalone check of the reading-time math |
| `composer run lint` | PHPCS (WordPress Coding Standards) |
| `composer run test` | PHPUnit (requires the WP test suite) |

## Documentation

See the [`docs/`](docs/) folder: project blueprint, architecture, block spec, UX/UI spec, design system, frontend performance, accessibility, testing, and the release checklist.

## License

GPL-2.0-or-later. See [`LICENSE`](LICENSE).
