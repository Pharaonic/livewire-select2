## Upgrade Guide

### Within 1.x

Every 1.x release is compatible with the one before it, so `composer update` is enough. No markup, directive, or JavaScript change is needed.

Deprecated aliases keep working on every 1.x release. Move new code to their replacements whenever you like:

| Deprecated | Use instead |
| --- | --- |
| `<x-pharaonic-select2::scripts />` | `@livewireSelect2Scripts` |
| `php artisan vendor:publish --tag=livewire-select2` and your own `<script>` tag | `@livewireSelect2Scripts`, which serves the script from the package route |
| `Pharaonic.Select2.init()`, `Pharaonic.Select2.load()` | `Pharaonic.assistant.scan(element)` |
| The `pharaonic.select2.init` and `pharaonic.select2.load` events | `Pharaonic.assistant.scan(element)` |

If you published `vendor/pharaonic/pharaonic.select2.min.js`, switch to the directive and delete the published file: the file needs the Livewire Assistant runtime, which only the directive loads.

### From 1.0 to 1.2

Releases 1.0 to 1.2 were built for Livewire 2, not Livewire 1, and Composer never moves them to 1.3 or later. Their successor is the 2.x line; follow the upgrade guide in the 2.x documentation.

### To Livewire 2

Each Livewire major has its own line. When your application moves to Livewire 2, require the 2.x line:

```bash title="Terminal" no-line-numbers
composer require pharaonic/livewire-select2:^2.0
```

| | 1.x | 2.x |
| --- | --- | --- |
| PHP | 7.4 | 8.0 to 8.3 |
| Livewire | 1.3.0 to 1.3.9, except 1.3.7 | 2.12.7+ |
| Laravel | 7.30+, 8.75+ | 7.30+, 8.75+, 9, 10 |

Your markup, attributes, and the directive stay the same. One difference: on Livewire 1 every write is live, whatever the `wire:model` modifiers; on Livewire 2, `wire:model.defer` sends the value with the component's next request.
