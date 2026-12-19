# Changelog

All notable changes to this project are documented here. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and this project adheres
to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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
