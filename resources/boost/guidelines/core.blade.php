## Livewire Select2 (pharaonic/livewire-select2)

Select2 for Livewire 4 components: a `<select>` with `data-pharaonic="select2"` and `wire:model` becomes a Select2 widget bound to the property in both directions. With Boost 2, the `select2-development` skill covers the full API.

### Conventions

- Load jQuery and Select2 yourself, then add `@livewireSelect2Scripts` once to the layout. No Node build or publishing is needed.
- Wrap each select in `<div wire:ignore>` so Livewire keeps the widget; keep labels and `@error` messages outside that block.
- Plain `wire:model` is deferred on Livewire 4; use `wire:model.live` when the server must react at once (dependent selects). `data-property` always sends right away.
- Values arrive as strings (arrays of strings for `multiple`); cast them in the component.
- In a Livewire 4 view a component id is `$this->getId()`; `$this->id` does not exist. `data-component-id` is optional: each select binds to the component around it.
- To change a select's options from the server, give its `wire:ignore` block a `wire:key` that changes with the data.
- Never build HTML strings from option text in templates; return DOM nodes built with `textContent`.

### Main features

@verbatim
<code-snippet name="A bound select" lang="blade">
<div wire:ignore>
    <select data-pharaonic="select2" wire:model.live="country" data-placeholder="Choose a country" data-clear>
        <option value=""></option>
        @foreach ($countries as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
        @endforeach
    </select>
</div>
@error('country') <span>{{ $message }}</span> @enderror
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Dependent select rebuilt per parent value" lang="blade">
<div wire:ignore wire:key="cities-{{ $country }}">
    <select data-pharaonic="select2" wire:model="city">
        @foreach ($cities as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
        @endforeach
    </select>
</div>
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Options, modals, tags and images" lang="blade">
<select data-pharaonic="select2" wire:model="labels" multiple data-tags data-parent
        data-options='{"closeOnSelect": false, "tokenSeparators": [","]}'>
    <option value="eg" data-image="{{ asset('flags/eg.svg') }}">Egypt</option>
</select>
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="A named template function" lang="js">
Pharaonic.select2.define('flag', (state) => {
    const span = document.createElement('span')
    span.textContent = state.element ? `${state.element.dataset.flag} ${state.text}` : state.text
    return span
})
// <select data-pharaonic="select2" wire:model="country" data-template="flag">
</code-snippet>
@endverbatim
