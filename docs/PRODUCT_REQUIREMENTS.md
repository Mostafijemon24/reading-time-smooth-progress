# Product Requirements

## Goal

Improve the reading experience on WordPress posts/pages with a lightweight,
native Gutenberg plugin: estimated reading time and a smooth scroll progress bar,
usable independently or combined.

## Target users

- Content creators who add reading time/progress via the block editor.
- Developers/agencies who want a performant, standards-compliant plugin.

## Functional requirements

1. Three blocks: Reading Time, Reading Progress Bar, Reading Summary.
2. Reading time computed from the correct content scope (post or excerpt).
3. Progress bar with page/article modes and inline/fixed placements.
4. Inspector Controls for all meaningful styling/behavior options.
5. Editor preview that reflects configured settings and content.
6. Global defaults page; block attributes override globals.
7. Frontend uses vanilla JS only; loads conditionally.

## Non-functional requirements

- Performance: no React/jQuery/external requests on the frontend; no layout shift.
- Accessibility: WCAG 2.2 AA targets; reduced-motion support; quiet SR behavior.
- i18n: all strings translatable with correct pluralization.
- Security: escaping, sanitization, capability checks, nonces via Settings API.
- Compatibility: WordPress 6.4+, PHP 7.4+.
- Maintainability: WordPress Coding Standards; automated tests.

## Out of scope (v1)

- Per-category/per-post-type automatic injection without a block.
- Analytics/telemetry.
- Multiple simultaneous article containers per bar.

## Acceptance criteria

See `RELEASE_CHECKLIST.md` and the Definition of Done in the project brief.
