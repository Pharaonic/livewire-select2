---
name: select2-development
description: Building Select2 fields in Livewire 4 components with pharaonic/livewire-select2 (wire:model binding and its modifiers, data-property, shorthand attributes, data-options, data-template and define(), data-image, dependent and dynamic selects, modals, bundlers, CSP, errors and translations). Use when adding, changing or debugging a Select2 select in a Livewire 4 component.
---

# Livewire Select2 Development

## When to use this skill

Use this skill when you add a Select2 field to a Livewire 4 component, bind it to a property, build dependent or repeated selects, configure Select2 options or templates, or debug a select that does not mount, does not update, or loses its value.

## Setup

```bash
composer require pharaonic/livewire-select2
```

Composer also installs `pharaonic/livewire-assistant`; both service providers are auto-discovered. There is no configuration file. Load jQuery and Select2 (4.x) the usual way, then add the directive once to the layout, before or after Livewire's scripts:

```blade
{{-- resources/views/layouts/app.blade.php --}}
@livewireSelect2Scripts
{{-- with a CSP nonce: @livewireSelect2Scripts(['nonce' => $cspNonce]) --}}
```

`nonce` is the only option; an unknown option or a non-string nonce throws an `InvalidArgumentException` when the view renders. The directive renders the Livewire Assistant runtime and this integration once per page, served by the route `GET /pharaonic/livewire-select2/select2.js` (`pharaonic.livewire-select2.script`). Nothing needs publishing, and `route:cache` works.

With Vite or another bundler, expose jQuery and attach Select2 to it; the package never uses `$`:

```js
import jQuery from 'jquery'
import select2 from 'select2'
window.jQuery = jQuery
select2()
```

Or import the ES modules instead of the directive (import the Assistant too):

```js
import '../../vendor/pharaonic/livewire-assistant/dist/livewire-assistant.esm.js'
import { define } from '../../vendor/pharaonic/livewire-select2/dist/livewire-select2.esm.js'
```

## Features

### Binding

```blade
<div wire:ignore>
    <select data-pharaonic="select2" wire:model="country" data-placeholder="Choose a country" data-clear>
        <option value=""></option>
        <option value="1">Egypt</option>
        <option value="2">Jordan</option>
    </select>
</div>
```

- The property comes from `wire:model` or `data-property` (which wins). Both accept a dot path (`address.city`, `rows.2.product`).
- On Livewire 4: plain `wire:model`, `wire:model.change`, `wire:model.blur` and `wire:model.debounce.*` send with the next request; `wire:model.live`, `wire:model.live.blur`, `wire:model.live.change` and `wire:model.lazy` send right away. `data-property` always sends right away.
- Server changes to the property update the widget; values the server sets are never sent back.
- Values are strings, or arrays of strings for `multiple`. `null` and `''` show the empty option; `0` selects the option with value `0`.
- `wire:change` on the select runs after the new value is written. An `updatedCountry()` hook needs no event.

### Shorthand attributes

| Attribute | Select2 option |
| --- | --- |
| `data-tags` | `tags: true`; saved values without an `<option>` get one |
| `data-clear` | `allowClear: true`, with an empty placeholder when none is set |
| `data-search-off` | `minimumResultsForSearch: -1` |
| `data-parent` | `dropdownParent`: the closest `.modal`, `<dialog>` or `[role="dialog"]`, or a CSS selector as its value |
| `data-template="name"` | `templateResult` and `templateSelection` from a function named with `define()` |

A shorthand is on when present and off with `"false"`: `data-clear="{{ $nullable ? 'true' : 'false' }}"`.

Select2's own `data-*` attributes work too (`data-placeholder`, `data-width`, `data-language`, `data-dir`, `data-theme`, `data-minimum-input-length`, `data-ajax--url`), but Select2 reads them as strings: any non-empty value is true. Put booleans without a shorthand in `data-options`.

### data-options

```blade
<select data-pharaonic="select2" wire:model="labels" multiple
        data-options='{"closeOnSelect": false, "tokenSeparators": [","]}'>
<select data-pharaonic="select2" wire:model="country"
        data-options='@json(["placeholder" => __("Choose a country"), "allowClear" => true])'>
```

`data-options` overrides the shorthands; Select2's own `data-*` attributes override both. Invalid JSON is reported as `invalid-options` and the select does not mount.

### Functions: define(name, callback)

```js
Pharaonic.select2.define('countries', (data) => ({
    results: data.map((country) => ({ id: country.id, text: country.name })),
}))
```

```blade
<select data-pharaonic="select2" wire:model="country_id"
        data-options='{"ajax": {"url": "/api/countries", "dataType": "json", "processResults": "countries"}}'>
    @if ($country)
        <option value="{{ $country->id }}" selected>{{ $country->name }}</option>
    @endif
</select>
```

Names work in `templateResult`, `templateSelection`, `matcher`, `sorter`, `escapeMarkup`, `createTag`, `insertTag`, `tokenizer`, `ajax.data`, `ajax.processResults` and `ajax.transport`. A name starts with a letter or digit and continues with letters, digits, `.`, `:`, `_` or `-`; otherwise `define()` throws `invalid-function`. A different function under a taken name throws `function-conflict`; the same function again does nothing. A select that uses an undefined name waits until `define()` is called.

### Images

`data-image` on an `<option>` shows the image before its text, with the `pharaonic-select2-image` class, without JavaScript.

### Dynamic and dependent selects

- Selects Livewire adds (a new row) mount after the update; removed ones are cleaned up. Key repeated rows by a stable id: `wire:key="row-{{ $row['id'] }}"`.
- Dependent options: give the child's `wire:ignore` block a key per parent value (`wire:key="cities-{{ $country }}"`), or leave the child without `wire:ignore` so the package rebuilds it after each update. The parent needs `wire:model.live`. Reset the child in `updatedCountry()`.
- Each select binds to the closest component; `data-component-id="{{ $this->getId() }}"` targets another one.
- Selects added by your own JavaScript: `Pharaonic.assistant.scan(container)` and `Pharaonic.assistant.destroy(container)`.
- `wire:navigate` is supported; scripts that call `define()` belong in `<head>`, in the bundle, or carry `data-navigate-once`.

### Errors and translations

Browser failures are dispatched as `pharaonic:assistant:error` on `window` (`select2-missing` when jQuery or Select2 is not on `window.jQuery`). The directive's PHP errors are translatable (`select2::messages.*`, English and Arabic); publish them with `php artisan vendor:publish --tag=select2-translations`.

## Pitfalls

- A select without `wire:ignore` is rebuilt after every component update, which closes an open dropdown.
- `@error` messages and labels inside `wire:ignore` never update; keep them outside.
- `$this->id` fails on Livewire 4; use `$this->getId()`.
- Plain `wire:model` does not reach the server until the next request; dependent options need `wire:model.live`.
- jQuery `change` handlers run twice on selects that also have `wire:change`.
- Never return HTML strings built from user data from a template; return DOM nodes or jQuery objects built with `textContent`/`text()`.
- Deprecated, still working: `<x-pharaonic-select2::scripts />`, the `livewire-select2` publish tag, `Pharaonic.Select2.init()`/`.load()`. Use the directive and `Pharaonic.assistant.scan()` instead.

## Testing

Test the component, not the widget: `Livewire::test(Profile::class)->set('country', '1')->assertSet('country', '1')`, and assert that `updatedCountry()` resets dependent properties. Assert that the rendered view contains `data-pharaonic="select2"` and the expected `wire:model`. Browser tests (Dusk or Playwright) can pick an option through `.select2-selection` and `.select2-results__option`, then wait for the Livewire request.
