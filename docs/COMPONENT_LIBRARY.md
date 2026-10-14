# Component Library

The editor UI is composed from WordPress core components. This catalog maps each
control to its purpose so the prototype and implementation stay aligned.

## Shared helpers (`src/shared/`)

| Module | Export | Purpose |
| --- | --- | --- |
| `reading-time.js` | `countWords`, `calculateMinutes`, `normalizeWpm` | Editor-side mirror of the PHP calculator. |
| `format.js` | `formatReadingTime` | Localized label formatting (mirrors PHP). |
| `clock-icon.js` | `ClockIcon` | Decorative SVG clock for previews. |

## Reading Time controls (`edit.js`)

| Control | Component | Attribute |
| --- | --- | --- |
| Words per minute | `RangeControl` | `wordsPerMinute` |
| Content scope | `SelectControl` | `contentScope` |
| Display format | `SelectControl` | `displayFormat` |
| Show clock icon | `ToggleControl` | `showIcon` |
| Prefix / Suffix | `TextControl` | `prefix`, `suffix` |
| Custom text | `TextControl` | `customText` |
| Empty state | `Notice` (info) | — |

## Reading Progress controls

| Control | Component | Attribute |
| --- | --- | --- |
| Progress mode | `SelectControl` | `progressMode` |
| Placement | `SelectControl` | `placement` |
| Animate fill | `ToggleControl` | `animate` |
| Bar height / radius | `RangeControl` | `height`, `borderRadius` |
| Progress / track color | `ColorPalette` | `progressColor`, `trackColor` |
| Gradient + end color | `ToggleControl` + `ColorPalette` | `gradient`, `gradientColor2` |
| Percentage / reading-time labels | `ToggleControl` | `showPercentage`, `showReadingTime` |

## Reading Summary controls

Combines the above, grouped under **Elements**, **Reading time**, and
**Progress bar** `PanelBody` sections, with independent element toggles.

## Frontend DOM components

| Element | Class | Notes |
| --- | --- | --- |
| Progress root | `.rtsp-progress` + modifiers | `role="progressbar"`, data attributes. |
| Track | `.rtsp-progress__track` | CSS var height/radius/track color. |
| Fill | `.rtsp-progress__fill` | `transform: scaleX()`. |
| Labels | `.rtsp-progress__labels` | `aria-hidden`; percentage/time. |
| Reading time | `.rtsp-reading-time` + `__icon`/`__text` | inline-flex. |
