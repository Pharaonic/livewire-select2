<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Select2\Tests\Browser\Fixtures;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * The Basic Usage component from docs/sections/03-basic-usage.md, unchanged
 * apart from its namespace and strict types, so the documented minimal path runs
 * in real browsers. $country stays untyped: it holds a string or null.
 */
class Profile extends Component
{
    public $country = '2';

    public array $languages = ['ar'];

    public function render(): View
    {
        return view('livewire.profile');
    }
}
