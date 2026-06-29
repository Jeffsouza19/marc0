<?php

declare(strict_types = 1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NavItem extends Component
{
    public function __construct(
        public string $href,
        public string $icon,
        public string $label,
        public bool $active = false,
    ) {
    }

    public function render(): View
    {
        return view('components.nav-item');
    }
}
