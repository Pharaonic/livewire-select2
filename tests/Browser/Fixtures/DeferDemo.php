<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Select2\Tests\Browser\Fixtures;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class DeferDemo extends Component
{
    public mixed $draft = '';

    public mixed $saved = null;

    public mixed $topic = '';

    /** @var array<int, mixed> */
    public array $topics = [];

    public function save(): void
    {
        $this->saved = $this->draft;
    }

    public function topicChanged(): void
    {
        $this->topics[] = $this->topic;
    }

    public function render(): View
    {
        return view('fixtures::defer-demo');
    }
}
