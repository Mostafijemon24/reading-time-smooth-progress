# Testing

## What exists

| Layer | File(s) | Tool |
| --- | --- | --- |
| Reading-time math (standalone) | `tests/verify-calculator.php` | Plain PHP (no WP) |
| Reading-time (integration) | `tests/test-reading-time.php` | PHPUnit + WP |
| Block registration | `tests/test-block-registration.php` | PHPUnit + WP |
| Block rendering | `tests/test-block-rendering.php` | PHPUnit + WP |
| Settings | `tests/test-settings.php` | PHPUnit + WP |
| Frontend asset loading | `tests/test-frontend-assets.php` | PHPUnit + WP |
| Build output | CI `build` job | `@wordpress/scripts` |

## Running

### Fast standalone check (no setup)

```bash
php tests/verify-calculator.php
```

Verified in development: **12 passed, 0 failed**.

### PHPUnit integration suite

Requires the WordPress test library:

```bash
composer install
bin/install-wp-tests.sh wordpress_test root root 127.0.0.1 latest
composer run test
```

### Build validation

```bash
npm ci
npm run build   # must produce build/blocks/*/block.json
```

Verified in development: **webpack compiled successfully**; all three blocks
emitted to `build/blocks/`.

### Coding standards

```bash
composer run lint   # PHPCS, WordPress Coding Standards
```

## Coverage intent

- Reading time: empty, short, long, WPM variations, HTML stripping, CJK,
  entities, self-exclusion of block markup, pluralization.
- Progress: page vs article math, bounds, placement markup, label markup.
- Registration: all blocks registered, dynamic, correct category.
- Assets: engine registered-not-enqueued by default; enqueued only when a
  progress/summary block renders; not enqueued for reading-time-only pages.
- Settings: defaults, clamping, enum validation, non-array input.

## Not executed in the authoring environment (and why)

- **PHPUnit integration suite** — no WordPress test library / database available.
- **PHPCS** — `composer` not installed.
- **`npm run lint:js`** — `@typescript-eslint`/`ts-api-utils` incompatibility with
  Node 24 in `@wordpress/scripts@27`. CI pins Node 20, where this is expected to
  pass; the webpack build is unaffected.
- **In-browser progress behavior** — requires a running WordPress site.

Do not treat the unexecuted suites as passing until run in a proper environment.
