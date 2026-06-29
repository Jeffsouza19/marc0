<?php

declare(strict_types = 1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NavSection extends Component
{
    public function __construct(public string $label)
    {
    }

    public function render(): View
    {
        return view('components.nav-section');
    }
}
