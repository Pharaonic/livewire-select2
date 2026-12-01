<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Select2\Tests\Browser\Fixtures;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class TemplatesDemo extends Component
{
    public mixed $country = 'eg';

    public mixed $other = 'jo';

    public mixed $pick = 'red';

    public function render(): View
    {
        return view('fixtures::templates-demo');
    }
}
