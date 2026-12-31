# Release Checklist

## Pre-release

- [ ] `npm ci && npm run build` succeeds; `build/blocks/*` present.
- [ ] `php tests/verify-calculator.php` passes.
- [ ] `composer run test` (PHPUnit against WP test suite) passes.
- [ ] `composer run lint` (PHPCS) clean or justified.
- [ ] `npm run lint:js` clean (CI on Node 20).
- [ ] Smoke test in WordPress 6.4+ / PHP 7.4+:
  - [ ] All three blocks appear in the inserter under "Reading Experience".
  - [ ] Editor previews update on control changes.
  - [ ] Frontend output matches editor configuration.
  - [ ] Fixed top bar clears the admin bar; no duplicate fixed bars.
  - [ ] Reduced-motion disables fill animation.
  - [ ] Reading-time-only page loads no plugin JS.
- [ ] `languages/*.pot` regenerated (`npm run makepot`, requires wp-cli).
- [ ] Version bumped in `nexcode-reading-time-smooth-progress-bar.php`, `package.json`,
      `readme.txt` (Stable tag), and `CHANGELOG.md`.
- [ ] Screenshots added for `readme.txt`.

## Packaging

- [ ] `npm run plugin-zip` (or build a zip containing the plugin PHP, `includes/`,
      `build/`, `assets/`, `languages/`, `readme.txt`, `README.md`, `LICENSE`,
      `uninstall.php`).
- [ ] Zip **excludes** `node_modules/`, `src/` (optional), `tests/`, `.github/`,
      dev config, and logs.
- [ ] Verify the zip installs and activates with no build step on the server.

## GitHub readiness

- [ ] README, LICENSE, CHANGELOG, `.gitignore`, `.editorconfig`, phpcs/phpunit
      config, CI workflow present.
- [ ] No secrets or debug artifacts committed.
- [ ] Tag `v1.0.0` and attach the release zip.

## WordPress.org readiness

- [ ] `readme.txt` validates (header fields, sections, tested-up-to).
- [ ] Assets (icon/banner/screenshots) prepared for the `/assets` SVN dir.
- [ ] Trunk contains the buildable source and compiled assets.
- [ ] Do not claim approval before it is granted.
