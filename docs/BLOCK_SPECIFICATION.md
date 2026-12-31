# Block Specification

Three dynamic blocks, all in the **Reading Experience** category, text domain
`nexcode-reading-time-smooth-progress-bar`.

Attributes marked *site default* have no default in `block.json`: when unset, the
value comes from **Settings → Reading Time & Progress** (initial value in
brackets).

## 1. Reading Time — `rtsp/reading-time`

Server-rendered estimated reading time.

### Attributes

| Attribute | Type | Default | Purpose |
| --- | --- | --- | --- |
| `wordsPerMinute` | number | *site default* (200) | Reading speed (clamped 50–1500). |
| `contentScope` | string | `post` | `post` (full content) or `excerpt`. |
| `displayFormat` | string | `short` | `short` (`5 min read`), `sentence`, `compact`. |
| `prefix` | string | `""` | Optional text before the value. |
| `suffix` | string | `""` | Optional text after the value. |
| `showIcon` | bool | `true` | Toggle the decorative clock icon. |
| `customText` | string | `""` | Overrides the format; `%d` = minutes. |

Supports: `anchor`, `align` (left/center/right), `spacing`, `typography`,
`color` (text/background), `__experimentalBorder`.

### Calculation scope

- Source = post content (or excerpt). HTML, `<script>`/`<style>`, and block
  delimiter comments (`<!-- wp:… -->`) are stripped before counting.
- Tokens without a letter/number are ignored; CJK characters count individually.
- `minutes = max(1, ceil(words / wpm))`; empty content → renders nothing on the
  frontend, and a placeholder notice in the editor.

### Edge cases & limitations

- **Shortcodes / reusable blocks / dynamic content:** counted as their stored
  source text, not their fully expanded output. A shortcode that expands to a
  long external document will be under-counted.
- **Reusable blocks** stored as references contribute their reference markup,
  not the referenced content.
- Perfect accuracy is not guaranteed for embeds or runtime-generated content.

## 2. Reading Progress Bar — `rtsp/reading-progress`

### Attributes

| Attribute | Type | Default | Purpose |
| --- | --- | --- | --- |
| `progressMode` | string | *site default* (`page`) | `page` or `article`. |
| `placement` | string | *site default* (`top`) | `inline`, `top`, `bottom`. |
| `height` | number | *site default* (4) | Bar height px (1–40). |
| `progressColor` | string | *site default* (`#3858e9`) | Fill color. |
| `trackColor` | string | *site default* (`#e8e8ec`) | Track color. |
| `borderRadius` | number | 0 | Corner radius px (0–40). |
| `gradient` | bool | false | Enable two-color gradient fill. |
| `gradientColor2` | string | `#00b894` | Gradient end color. |
| `animate` | bool | true | Smooth transition (off under reduced motion). |
| `showPercentage` | bool | false | Show a percentage label. |
| `showReadingTime` | bool | false | Show a reading-time label. |
| `wordsPerMinute` | number | *site default* (200) | Used only for the optional time label. |

Supports: `anchor`, `align` (wide/full), `spacing.margin`.

### Progress calculation

- **Page:** `clamp(scrollY / (scrollHeight − innerHeight), 0, 1) * 100`. If the
  page is not scrollable, progress is `0`.
- **Article:** based on the nearest `.entry-content, article, main,
  .wp-block-post-content`; `clamp((scrollY − containerTop) / (containerHeight −
  innerHeight), 0, 1) * 100`. If the article fits in the viewport, it reads
  `100` once fully scrolled past, otherwise `0`.

### Behavior

- `requestAnimationFrame`-coalesced updates; passive `scroll`/`resize`/
  `orientationchange` listeners; `ResizeObserver` on body + container; recompute
  on `load` (late images).
- Fixed bars: only the first per edge is activated; duplicates get `hidden`.
- Fill rendered with `transform: scaleX()` (no layout thrash).

## 3. Reading Summary — `rtsp/reading-summary`

Combines reading time and an inline progress bar. Inherits the relevant
attributes above plus `showReadingTime`, `showProgress`, `showPercentage`,
`showIcon`. Reuses the same calculator and progress markup — no duplicated logic.

## Accessibility

- Progress element uses `role="progressbar"` with `aria-valuemin/max` and a
  localized `aria-label`; `aria-valuenow` updates only when the integer percent
  changes, avoiding scroll-time screen-reader spam.
- Labels are `aria-hidden` (decorative, duplicated by the bar value).
- Reading time renders real text, never icon-only.
