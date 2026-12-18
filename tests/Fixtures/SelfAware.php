<?php

declare(strict_types=1);

namespace RobertStanciu\Wireless\Tests\Fixtures;

use Livewire\Component;
use RobertStanciu\Wireless\Facades\Wireless;

class SelfAware extends Component
{
    public bool $drivenAtMount = false;

    public function mount(): void
    {
        $this->drivenAtMount = Wireless::drives($this);
    }

    public function driven(): bool
    {
        return Wireless::drives($this);
    }

    public function render(): string
    {
        return '<div></div>';
    }
}
