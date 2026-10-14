# UX / UI Specification

The primary interface is Gutenberg's native block editor. There is no custom
dashboard beyond a small global-defaults page.

## User flow

1. Open the inserter → search "Reading" → see three blocks under **Reading Experience**.
2. Insert a block → immediate, meaningful preview.
3. Configure in Inspector Controls (right sidebar).
4. Save → Preview → frontend matches configuration.

## Reading Time — editor states

| State | Display |
| --- | --- |
| Default (has content) | `🕑 5 min read` (format-dependent). |
| Configured | Updates live as WPM/format/labels/colors change. |
| Empty content | Info `Notice`: "Reading time will appear once this post has readable content." |
| Custom text | Shows the custom string with `%d` replaced. |

## Reading Progress — editor states

- Inline: a static 45% preview bar inside content flow.
- Fixed top/bottom: preview bar with a dashed outline + a badge ("Fixed · top of
  screen") so the chosen placement is explicit in the editor.
- Optional labels (percentage / reading time) appear in a meta row.
- Simulated note: the editor preview shows a representative fill; real progress
  only runs on the frontend.

## Reading Summary — editor states

- Vertical stack: reading-time line (with optional icon) + inline progress bar +
  optional percentage.
- Element toggles hide/show each part immediately.

## Inspector Control grouping

- Reading Time: **Reading time**, **Labels**.
- Progress: **Behavior**, **Dimensions**, **Colors**, **Labels**.
- Summary: **Elements**, **Reading time**, **Progress bar**.

## Global settings page

`Settings → Reading Time & Progress`: default WPM, default label, progress/track
colors, bar height, progress mode, placement, asset-loading behavior. Standard
WordPress form with "Save Changes" feedback.

## Prototype

A high-fidelity clickable prototype exists as a Claude artifact at
`../CWAA/Reading Time Progress Bar Prototype.html`. It demonstrates the editing
workflow and clearly labels simulated behavior; it does not modify a real site.
