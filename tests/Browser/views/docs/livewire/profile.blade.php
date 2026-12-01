<div>
    <div wire:ignore>
        <select data-pharaonic="select2" wire:model="country" data-placeholder="Choose a country" data-clear>
            <option value=""></option>
            <option value="1">Egypt</option>
            <option value="2">Jordan</option>
        </select>
    </div>

    <div wire:ignore>
        <select multiple data-pharaonic="select2" wire:model="languages">
            <option value="ar">Arabic</option>
            <option value="en">English</option>
        </select>
    </div>
</div>
