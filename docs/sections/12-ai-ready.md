## AI Ready

Livewire Select2 is AI ready. It ships [Laravel Boost](https://laravel.com/docs/boost) resources, so the coding agent in your application (Claude Code, Cursor, Codex, Copilot, Gemini CLI, Junie…) knows how to build Select2 fields in Livewire 2 components.

### Install

With Laravel Boost in your application, run:

```bash title="Terminal" no-line-numbers
php artisan boost:install
```

Choose `pharaonic/livewire-select2` when Boost lists the third-party packages it found. Boost reads the package's resources from `vendor/` and adds them for the agents you choose. After updating the package, refresh them with:

```bash title="Terminal" no-line-numbers
php artisan boost:update
```

### What the Agent Learns

| Resource | Loaded | Covers |
| --- | --- | --- |
| Guideline (`resources/boost/guidelines/core.blade.php`) | In every session | The directive, `wire:ignore`, Livewire 2 `wire:model` timing, string values, component ids, dependent selects, options, tags, images and named templates |
| Skill `select2-development` (Boost 2) | When the agent works on a Select2 field | Setup and bundlers, every attribute and modifier, `data-options`, `define()`, dynamic and dependent selects, errors and translations, pitfalls and testing |

### Supported Versions

On this line, Laravel Boost 1 runs on Laravel 10.49+ with PHP 8.1+ and installs the guideline. The skill needs Boost 2, which starts at Laravel 11, so it is not used on this line. On Laravel 7, 8, and 9, and on older Laravel 10 releases, the package works as usual, without Boost.

:::tip Keep Them Current
Add `@php artisan boost:update --ansi` to your Composer `post-update-cmd` scripts so the agent always matches the installed release.
:::
