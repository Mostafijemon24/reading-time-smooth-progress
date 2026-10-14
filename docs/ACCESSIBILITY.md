# Accessibility

Target: WCAG 2.2 AA for the editor UI and frontend output where practical.

## Reading time

- Always renders real, translatable text (never icon-only).
- The clock icon is decorative: `aria-hidden="true"`, `focusable="false"`.
- Inherits theme typography and color; authors control contrast via block color
  supports.

## Progress bar

- Uses `role="progressbar"` with `aria-valuemin="0"`, `aria-valuemax="100"`, and
  a localized `aria-label` ("Reading progress").
- `aria-valuenow` is updated **only when the integer percentage changes**, not on
  every scroll frame — this prevents a flood of screen-reader announcements.
- Percentage / reading-time labels are `aria-hidden="true"` (decorative; the bar
  value already conveys state).
- The bar never traps focus and never interferes with scrolling.

## Motion

- `animate` can be disabled per block.
- Under `prefers-reduced-motion: reduce`, the fill transition is removed via CSS
  (`!important`) and the engine adds a `rtsp-progress--reduced-motion` class.

## Color & contrast

- Defaults (`#3858e9` on `#e8e8ec`) provide strong contrast; authors choosing
  custom colors are responsible for maintaining contrast.
- No information is conveyed by color alone (reading time is textual; the bar has
  a visible track/fill boundary).

## Editor UI

- Built from core `@wordpress/components`, inheriting keyboard operability,
  focus indicators, and labeling.
- Each control has an explicit label; grouped logically in `PanelBody` sections.

## Known considerations

- Fixed bars sit at a high `z-index` (9990) but below typical modal layers; verify
  they don't overlap skip-links in a given theme.
