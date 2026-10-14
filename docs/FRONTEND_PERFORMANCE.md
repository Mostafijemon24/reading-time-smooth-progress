# Frontend Performance

Performance is a core requirement. The frontend ships no framework.

## Asset budget

- `assets/progress-view.js` — single dependency-free IIFE (~3 KB unminified).
- `assets/progress-view.css` — scoped bar styles.
- Loaded **only** when a progress/summary block renders (enqueued inside the
  render callback). Reading-time-only pages load no plugin JS.

## Techniques

| Concern | Technique |
| --- | --- |
| Scroll cost | `requestAnimationFrame` coalescing; one measurement per frame. |
| Listener cost | Passive `scroll`/`resize`/`orientationchange` listeners. |
| Layout changes | `ResizeObserver` on body + article container; recompute on `load`. |
| Paint cost | Fill uses `transform: scaleX()` (compositor-friendly), not width. |
| Duplicate work | One tracker per element; fixed bars de-duplicated per edge. |
| Layout shift | Fixed bars are `position: fixed` (out of flow); inline bars reserve their own height only. |
| No-JS | Markup degrades gracefully; the bar simply stays at 0 and never blocks scrolling. |

## Measurement guidance

- Verify no long tasks on scroll via DevTools Performance (updates should be a
  few microtasks per frame).
- Confirm `assets/progress-view.js` is absent on pages without a progress block.
- Confirm no CLS introduced by fixed bars (they overlay, not push content).

## CSS scroll-driven animation (future)

Where supported, a progress bar can be implemented with CSS
`animation-timeline: scroll()`. This is documented as a potential enhancement but
**not** required for v1 because browser support is still uneven; the JS engine is
the reliable baseline.
