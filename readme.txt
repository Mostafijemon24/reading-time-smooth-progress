=== Nexcode Reading Time & Smooth Progress Bar – Estimated Read Time & Scroll Indicator Blocks ===
Contributors: mostafijemon
Tags: reading time, progress bar, gutenberg, block, reading progress
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight native Gutenberg blocks for estimated reading time and a smooth, accessible reading progress bar. No jQuery, no frontend framework.

== Description ==

Nexcode Reading Time & Smooth Progress Bar adds three native Gutenberg blocks that improve the reading experience without bloating your frontend:

* **Reading Time** — an estimated reading duration calculated server-side from the real post content and a configurable words-per-minute value.
* **Reading Progress Bar** — a smooth, lightweight scroll-progress indicator (page or article mode), available inline or fixed to the top/bottom of the viewport.
* **Reading Summary** — an optional combined block that shows reading time and an inline progress bar together.

**Built the modern way**

* Registered from `block.json` with full Inspector Controls (color, height, placement, reading speed, labels, alignment, and more).
* Reading time is calculated from the correct content scope — never from the block's own label or unrelated page metadata.
* The frontend progress engine is ~3 KB of dependency-free vanilla JavaScript that loads only on pages that actually use a progress bar.
* Accessibility first: reduced-motion support, progressbar semantics, and no screen-reader spam during scrolling.
* No build step is required on your server; compiled assets ship with the plugin.

== Source code ==

The compiled editor scripts in `build/` are generated from the human-readable source in `src/`, which is included in this plugin. The full development repository, including tests, is at [github.com/Mostafijemon24/reading-time-smooth-progress](https://github.com/Mostafijemon24/reading-time-smooth-progress).

To rebuild: run `npm install` and then `npm run build` (uses `@wordpress/scripts`).

== Installation ==

1. Upload the plugin zip via Plugins → Add New → Upload Plugin, or extract it into `wp-content/plugins/`.
2. Activate the plugin.
3. Edit a post or page, open the inserter, and add a block from the **Reading Experience** category.
4. Optionally set site-wide defaults under Settings → Reading Time & Progress.

== Frequently Asked Questions ==

= Does this load React or jQuery on the frontend? =

No. The editor uses WordPress's React-based block APIs, but the public frontend uses only a small vanilla JavaScript file, enqueued only where a progress bar is present.

= How is reading time calculated? =

minutes = max(1, ceil(word_count / words_per_minute)). Word count is derived from the post content (or excerpt) after stripping HTML and block markup. A minimum of one minute is shown when there is readable text.

= Can I use just the progress bar, or just the reading time? =

Yes. The blocks are independent. The combined Reading Summary block is optional.

= Does the fixed progress bar overlap the admin bar? =

No. Fixed top bars automatically offset below the WordPress admin bar for logged-in users.

== Screenshots ==

1. Reading Time block with Inspector Controls.
2. Reading Progress Bar fixed to the top of the viewport.
3. Combined Reading Summary block.
4. Global defaults settings page.

== Changelog ==

= 1.0.2 =
* Changed: the plugin is now called Nexcode Reading Time & Smooth Progress Bar, and the text domain matches the new slug.

= 1.0.1 =
* Fixed: the site-wide defaults (reading speed, colors, height, mode, placement) now apply to blocks that do not set their own value.
* Fixed: the default reading-time label and the "always load" asset option now work.
* Fixed: the Reading Summary block no longer shows the reading time twice.
* Fixed: words in adjacent HTML elements are no longer counted as one word.
* Fixed: the fixed top bar no longer floats below the top edge on small screens for logged-in users.
* Fixed: in block themes, fixed bars now span the full viewport edge and the Reading Time block lines up with the content.
* Changed: text domain matches the WordPress.org plugin slug; tested with WordPress 7.2.

= 1.0.0 =
* Initial release: Reading Time, Reading Progress Bar, and Reading Summary blocks; global settings page; vanilla-JS progress engine; accessibility and reduced-motion support; automated tests.

== Upgrade Notice ==

= 1.0.2 =
New plugin name and text domain. Blocks and settings are unchanged.

= 1.0.1 =
Site-wide default settings now take effect, and several display fixes.

= 1.0.0 =
Initial release.
