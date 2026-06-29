<?php

declare(strict_types = 1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PageHeader extends Component
{
    public function __construct(
        public string $label,
        public string $title,
    ) {
    }

    public function render(): View
    {
        return view('components.page-header');
    }
}
