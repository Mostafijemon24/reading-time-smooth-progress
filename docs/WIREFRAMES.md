# Wireframes

Text wireframes of the key screens. The interactive version is the Claude
artifact prototype in `../CWAA/Reading Time Progress Bar Prototype.html`.

## Reading Time block (editor)

```
┌─ Post canvas ───────────────────────────┐   ┌─ Inspector ───────────────┐
│                                          │   │ ▸ Reading time            │
│   🕑 5 min read        ◄ selected block  │   │   Words per minute  [200] │
│                                          │   │   Content scope   [Post▾] │
│                                          │   │   Display format [Short▾] │
│                                          │   │   [x] Show clock icon     │
│                                          │   │ ▸ Labels                  │
└──────────────────────────────────────────┘   └───────────────────────────┘
```

## Reading Progress Bar — fixed top (editor)

```
┌─ Post canvas ───────────────────────────┐   ┌─ Inspector ───────────────┐
│ ┌──────────────────────────────────────┐│   │ ▸ Behavior                │
│ │██████████████░░░░░░░░░░░░░░░░░░░░░░░░ ││   │   Mode      [Page ▾]      │
│ └──────────────────────────────────────┘│   │   Placement [Fixed top ▾] │
│  (dashed outline) [Fixed · top of screen]│   │   [x] Animate fill        │
│                                          │   │ ▸ Dimensions / Colors     │
└──────────────────────────────────────────┘   └───────────────────────────┘
```

## Reading Summary (editor)

```
┌─ Post canvas ───────────────────────────┐
│ 🕑 5 min read                            │
│ ██████████░░░░░░░░░░░░░░  45%            │
└──────────────────────────────────────────┘
```

## Frontend — article page with fixed top bar

```
████████████████░░░░░░░░░░░░░░░░  ← fixed progress bar (below admin bar)
Site header / nav
Article title
Article body …………………………………………………
```

## Global settings page

```
Nexcode Reading Time & Smooth Progress Bar
  Default words per minute   [200]
  Default reading-time label [        ]
  Default progress color     [#3858e9]
  Default track color        [#e8e8ec]
  Default bar height (px)    [4]
  Default progress mode      [Whole page scroll ▾]
  Default placement          [Fixed top ▾]
  Frontend asset loading     [Only on pages that use a block ▾]
  [ Save Changes ]
```
