<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Select2\Tests\Browser\Fixtures;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class NestedChild extends Component
{
    /** @var mixed */
    public $selected_routine = null;

    public function render(): View
    {
        return view('fixtures::nested-child');
    }
}
