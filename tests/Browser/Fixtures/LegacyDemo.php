<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Select2\Tests\Browser\Fixtures;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * wire:model with data-component-id, the shorthand attributes, and the deprecated aliases.
 */
final class LegacyDemo extends Component
{
    public mixed $country = '2';

    /** @var array<int, string> */
    public array $labels = ['a', 'custom'];

    public mixed $city = null;

    public mixed $language = 'en';

    public mixed $extra = null;

    /**
     * @param  mixed  $value
     */
    public function setCountry($value): void
    {
        $this->country = $value;
    }

    public function render(): View
    {
        return view('fixtures::legacy-demo');
    }
}
