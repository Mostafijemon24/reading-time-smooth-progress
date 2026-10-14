# Design System

A restrained, WordPress-native system. It intentionally reuses Gutenberg's own
components and tokens rather than inventing a parallel UI.

## Principles

- Native first: use `@wordpress/components` and `@wordpress/block-editor` controls.
- Restrained: minimal color, no decorative gradients in the admin UI, no oversized cards.
- Consistent spacing and clear, labeled controls.
- Accessible contrast and visible focus (inherited from core components).

## Color tokens

| Token | Value | Use |
| --- | --- | --- |
| Primary / admin accent | `#3858e9` | Default progress fill, focus accents. |
| Track neutral | `#e8e8ec` | Default progress track. |
| Gradient accent (opt-in) | `#00b894` | Optional gradient end color. |
| Editor text | `#1e1e1e` | Preview text. |
| Muted label | `#757575` | Control group labels. |
| Panel background | `#f0f0f1` | Editor badges. |

Frontend colors are fully user-configurable; the values above are defaults only.

## Typography

- Admin UI inherits the WordPress editor font stack and sizes.
- Frontend reading-time text inherits the theme's typography (block `typography`
  supports expose size/line-height/weight).

## Spacing

- Reading-time: `gap: 0.4em` between icon and text.
- Summary: `gap: 0.5em` vertical stack; `0.6em` between bar and percentage.
- Control group labels: `11px` uppercase, `8px` bottom margin.

## Iconography

- Single inline SVG clock (`currentColor`, `1em` square), marked `aria-hidden`.
- Block inserter icons use core Dashicons (`clock`, `chart-bar`, `book-alt`).

## Motion

- Fill transition: `transform 120ms linear` when `animate` is on.
- Disabled entirely under `prefers-reduced-motion: reduce`.
