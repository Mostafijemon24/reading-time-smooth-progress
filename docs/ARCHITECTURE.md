# Architecture

## Overview

The plugin is split into a **PHP server layer** (registration, settings,
rendering, calculation) and a **JavaScript editor/frontend layer** (Gutenberg
block UIs + a standalone vanilla-JS progress engine).

```
nexcode-reading-time-smooth-progress-bar.php   Bootstrap, constants, autoloader, activation
includes/
  class-plugin.php                 Singleton orchestrator; wires components
  class-settings.php               Global defaults + Settings API page
  class-block-registration.php     Registers blocks from build/blocks/*
  class-reading-time-calculator.php Pure word-count + minute math (testable)
  class-rendered-blocks.php        Server-side render callbacks for all blocks
  class-asset-manager.php          Registers/enqueues the frontend engine + JS i18n
src/
  blocks/<block>/                  block.json + index/edit + scss (compiled)
  shared/                          reading-time.js, format.js, defaults.js, clock-icon.js
assets/
  progress-view.js                 Dependency-free frontend progress engine
  progress-view.css                Frontend bar styles
build/blocks/<block>/              Compiled output (committed for release)
```

## Request lifecycles

### Editor

1. WordPress loads each block's compiled `index.js` (`editorScript` in `block.json`).
2. `registerBlockType` runs; `edit.js` renders Inspector Controls + preview.
3. The reading-time / summary previews read the live edited content via
   `core/editor` selectors and compute minutes with `src/shared/reading-time.js`
   (a mirror of the PHP calculator) for instant feedback.
4. `save` returns `null` — all three blocks are **dynamic**.

### Frontend

1. On render, WordPress calls the PHP `render_callback` for each block
   (`Rendered_Blocks::render_*`).
2. Reading-time is computed server-side from the post content (authoritative).
3. Progress/summary renders minimal markup with `data-rtsp-progress` and CSS
   custom properties, and enqueues `assets/progress-view.js` **only then**.
4. The vanilla-JS engine attaches passive scroll/resize listeners and updates
   the bar via `requestAnimationFrame`.

## Why dynamic blocks

Reading time depends on the whole post content, which can change after the block
is saved. Server-side rendering keeps the estimate correct without re-saving.
The progress bar is dynamic too so placement/colors can be adjusted globally and
so the frontend engine is enqueued conditionally.

## Shared calculation contract

`includes/class-reading-time-calculator.php` (PHP) and
`src/shared/reading-time.js` (JS) implement the same algorithm so the editor
preview matches the published output:

```
minutes = words == 0 ? 0 : max(1, ceil(words / clamp(wpm, 50, 1500)))
```

Divergence risk is limited to edge cases in HTML entity decoding; documented in
`BLOCK_SPECIFICATION.md`.

## Asset loading strategy

- Editor scripts/styles: auto-enqueued by WordPress from each `block.json`.
- Frontend engine: registered on `wp_enqueue_scripts` but **enqueued on demand**
  inside the progress/summary render callbacks, so it never loads on pages
  without a progress bar.
- With the "Always load" setting, it is also enqueued on every singular view.
- Site-wide defaults reach the editor as `window.rtspDefaults`
  (`Asset_Manager::add_editor_defaults()`).

## Security boundaries

- All frontend output is escaped at print time (`esc_html`, `esc_attr`).
- Colors are validated with `sanitize_hex_color`; numbers with `absint` + clamps.
- Settings writes go through the Settings API with a `sanitize_callback` and
  `manage_options` capability checks.
- No custom tables, no custom REST endpoints, no privileged AJAX for display.
