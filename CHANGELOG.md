# Changelog

All notable changes to this project are documented here. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and this project adheres
to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.2] - 2026-12-31

### Changed
- Plugin renamed to "Nexcode Reading Time & Smooth Progress Bar", as requested by the WordPress.org review.
- Text domain and main plugin file renamed to `nexcode-reading-time-smooth-progress-bar`. Block names (`rtsp/*`) and the saved settings are unchanged.

## [1.0.1] - 2026-12-27

### Fixed
- Site-wide defaults were never used, because `block.json` declared its own default for every attribute. Blocks without an explicit value now follow the settings page, in the editor and on the frontend.
- The "Default reading-time label" and "Always load" settings had no effect.
- Reading Summary printed the reading time twice.
- Words in adjacent HTML elements (`<li>one</li><li>two</li>`) were counted as one.
- On screens up to 600px, the fixed top bar floated 46px down for logged-in users after scrolling.
- Fixed bars were capped to the content width and pushed off the screen edge in block themes; the Reading Time block sat outside the content column.
- `phpunit.xml.dist` loaded the standalone verify scripts, PHPUnit was unpinned (the suite needs 9.x), and CI checked the wrong build path.

### Changed
- Text domain and main plugin file renamed to `reading-time-smooth-progress-bar`, the slug WordPress.org derives from the plugin name.
- Editor controls offer a reset / "Site default" choice.

### Removed
- `load_plugin_textdomain()`, needless rewrite flushing, and the unused `RTSPConfig` script data.

## [1.0.0] - 2026-10-15

### Added
- **Reading Time** block (`rtsp/reading-time`): server-side reading-time estimate from post content with configurable words-per-minute, content scope, display formats, labels, clock icon, and full color/typography/spacing/border supports.
- **Reading Progress Bar** block (`rtsp/reading-progress`): page or article progress mode; inline, fixed-top, or fixed-bottom placement; configurable height, colors, gradient, corner radius; optional percentage and reading-time labels.
- **Reading Summary** block (`rtsp/reading-summary`): combined reading time + inline progress with independent element toggles.
- Dependency-free vanilla-JS frontend progress engine with `requestAnimationFrame` coalescing, passive listeners, `ResizeObserver`, fixed-bar de-duplication, and reduced-motion handling.
- Global defaults settings page (WordPress Settings API) with validation and sanitization; block-level attributes override global defaults.
- Internationalization throughout (PHP gettext + `@wordpress/i18n`), with pluralization.
- PHPUnit test suite, standalone calculator verification script, PHPCS (WordPress Coding Standards) config, and GitHub Actions CI.
- Documentation set under `docs/`.

[1.0.0]: https://github.com/Mostafijemon24/reading-time-smooth-progress/releases/tag/v1.0.0
