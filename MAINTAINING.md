# Maintaining This Package

This file records package-specific maintainer facts that are safe to keep in the public repository.

## Purpose

Select2 for Livewire components. The package is the `select2` integration of `pharaonic/livewire-assistant`: the Assistant finds `data-pharaonic="select2"` elements, resolves their component, and runs the lifecycle; this package creates the widget, binds it to `wire:model` or `data-property` in both directions, and rebuilds it after Livewire morphs it.

## Supported lines

One line per Livewire major, each on the Assistant line of the same major. `develop` follows the newest line.

| Line | Livewire | Livewire Assistant | Laravel | PHP |
| --- | --- | --- | --- | --- |
| 1.x | `>=1.3.0 <1.3.7 \|\| >=1.3.8 <2.0` | `^1.0` | `^7.30 \|\| ^8.75` | `>=7.4 <8.0` |
| 2.x | `^2.12.7` | `^2.0` | `^7.30 \|\| ^8.75 \|\| ^9.0 \|\| ^10.0` | `>=8.0 <8.4` |
| 3.x | `^3.8.3` | `^3.0` | `^10.15 \|\| ^11.0 \|\| ^12.0 \|\| ^13.0` | `>=8.1 <8.7` |
| 4.x | `^4.3.4` | `^4.0` | `^10.16 \|\| ^11.0 \|\| ^12.0 \|\| ^13.0` | `>=8.1 <8.7` |

Versions are `N.minor.patch`, where `N` is the Livewire major. Releases 1.0.0 to 1.2.0 predate this scheme and were built for Livewire 2; the 1.x line continues at 1.3.0 for Livewire 1, and 2.x is their successor.

## Core library

`pharaonic/livewire-assistant`. Everything about discovery, component resolution, the bridge, cleanup, and diagnostics belongs there; fix it there, not here.

## Public API invariants

- Blade directive `@livewireSelect2Scripts` and its `nonce` option.
- Route `GET /pharaonic/livewire-select2/select2.js`, named `pharaonic.livewire-select2.script`.
- The `select2` integration name, `data-property`, and the `wire:model` modifiers each line documents.
- The shorthand attributes `data-tags`, `data-clear`, `data-search-off`, `data-parent` (on when present, off with `"false"`; `data-parent` without a value means the closest `.modal`, `<dialog>`, or `[role="dialog"]`), and `data-template`, plus `data-options`, which overrides them.
- `data-image` on `<option>` and the `pharaonic-select2-image` class, through the default templates.
- A select with `wire:change` gets a native `change` event after its value is written.
- The Laravel Boost guideline (`resources/boost/guidelines/core.blade.php`) and the `select2-development` skill. Write them from the line's own code and docs, keep their shared content aligned across lines, and never export-ignore `resources/boost`.
- The `select2` translation namespace, its `messages.*` keys in English and Arabic, and the `pharaonic`, `pharaonic-translations`, and `select2-translations` publish tags. The `livewire-select2` tag publishes only the deprecated script, so it never also publishes translations.
- The `select2` translation namespace, its `messages.*` keys in English and Arabic, and the `pharaonic`, `pharaonic-translations`, and `select2-translations` publish tags. The `livewire-select2` tag publishes only the deprecated script, so it never also publishes translations.
- `window.Pharaonic.select2.define()`, the ESM `define` export, the named-function option list, and the error codes `invalid-function`, `function-conflict`, and `select2-missing`.
- Deprecated, kept for the whole line: `<x-pharaonic-select2::scripts />`, the `livewire-select2` publish tag, `Pharaonic.Select2.init()`/`.load()`, and the `pharaonic.select2.init`/`pharaonic.select2.load` events.

## Package-specific constraints

- Only `resources/js/livewire.js` differs between lines: it maps `wire:model` modifiers to live or deferred writes with the line's Livewire semantics. Everything else talks to Livewire through the Assistant bridge, so fixes port between lines unchanged.
- `dist/` is committed so Composer users need no Node build. Run `npm run build` after any change under `resources/js/` and commit the result; CI fails when `dist/` is out of date.
- Shorthands exist only where Select2's own `data-*` attributes fall short: Select2 reads them as raw strings (`""` is false, `"false"` is true) and cannot take a selector for `dropdownParent`. Options Select2 reads correctly from `data-*` get no shorthand. Select2 also lets its `data-*` attributes override constructor options, so `data-tags`, which is a Select2 key too, is hidden while Select2 reads its options.
- 1.x: every genuine Livewire 1 release requires PHP 7, so the line runs on PHP 7.4. Pint lives in `tools/pint` and runs on PHP 8.1. `livewire/livewire` 1.3.7 contains Livewire 2 code and is excluded. The advisory ignore list adds Livewire 1 (CVE-2024-47823 has no Livewire 1 fix) and `zbateson/mail-mime-parser`.
- Outside `wire:ignore`, Select2's own `MutationObserver` is disconnected: on Livewire 2 it reacts to the half-done morph and throws, and `update()` rebuilds the widget after the morph anyway.
- 2.x: Livewire 2 supports Laravel 7 to 10, so one line covers four Laravel majors, each on the PHP minors it supports (8.0 to 8.3). `^2.12.7` keeps every Livewire release with CVE-2024-47823 out. `.defer` writes are deferred through the bridge; they settle only with the next request, so `wire:change` is fired right away instead of after the write. `composer check`, including Pint, runs on PHP 8.0 with the highest dependencies, which resolve Laravel 9.
- 3.x: Livewire 3 supports Laravel 10 to 13 on PHP 8.1 to 8.6, with the Laravel floor at 10.15 (Livewire 3.8.3 calls `Stringable::isUrl()`) and `^3.8.3` keeping every known Livewire advisory out. Plain `wire:model` is deferred; `.live`, `.change`, `.lazy`, and `.blur` are live. `$this->id` throws on Livewire 3 components, so fixtures use `$this->getId()`. The script tags carry `data-navigate-once` for `wire:navigate`. One `composer.json` spans Pest 1 to Pest 5 like the Assistant's 3.x. `composer check` runs on PHP 8.1 with the highest dependencies.
- 4.x: Livewire 4 supports Laravel 10 to 13 on PHP 8.1 to 8.6, with the 3.x tooling. The Laravel floor is 10.16 (Livewire 4 calls `BladeCompiler::prepareStringsForCompilationUsing()`), and `^4.3.4` keeps every known Livewire advisory out. Only `.live`, and `.lazy` without `.live`, send a request; `.change` and `.blur` alone only change when the browser-side value updates, so they are deferred. Livewire 4 posts to `/livewire-<hash>/update`, which the browser specs match by pattern.
- The advisory ignore list covers the Laravel framework tree of the line, which no longer receives security fixes, following the Laravel DNA. It also lists Pint, a development tool with no fixed release on PHP 8.1.

## Verification

```bash
php8.1 composer check     # 3.x and 4.x
php8.0 composer check     # 2.x
php7.4 composer check     # 1.x, then: php8.1 tools/pint/vendor/bin/pint --test
npm ci
npm run check            # lint, unit tests, dist check, browser tests
```

Browser tests start `php -S` on the fixture app in `tests/Browser` with real Livewire components, the real Assistant runtime from `vendor/`, and jQuery and Select2 from `node_modules/`. They use the lowest PHP of the line (`php7.4` on 1.x, `php8.0` on 2.x, `php8.1` on 3.x and 4.x) unless `FIXTURE_PHP` names another PHP of the line. Set `BROWSERS=chromium,firefox,webkit` to choose browsers. Each open issue the line fixes has a browser test named after it. Run them for every Laravel major with lowest and highest dependencies, for example:

```bash
php7.4 composer update --with laravel/framework:^7.30 --with orchestra/testbench:^5.20 --prefer-lowest
```

## Branch notes

`main` holds the 1.0 to 1.2 releases, which were built for Livewire 2, and is not developed further. The 1.x line was started from it for Livewire 1, 2.x from 1.x for Livewire 2, 3.x from 2.x for Livewire 3, and 4.x from 3.x for Livewire 4. `develop` follows the newest line.

## Documentation

https://pharaonic.dev/packages/livewire/select2

Keep this file factual and package-specific. General Pharaonic engineering policy belongs in the private engineering repository, not here.
