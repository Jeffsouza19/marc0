<?php

declare(strict_types = 1);

namespace App\Livewire\Components;

use Livewire\Component;

class KpiCard extends Component
{
    public string $label;

    public string $value;

    public string $icon;

    public ?string $trend = null;

    public bool $trendPositive = true;

    public string $style = 'default';

    public ?string $subtitle = null;

    public ?array $breakdown = null;

    public string $colSpan = 'col-span-1 md:col-span-4';

    /**
     * Mount the component with KPI data.
     */
    public function mount(
        string $label,
        string $value,
        string $icon,
        ?string $trend = null,
        bool $trendPositive = true,
        string $style = 'default',
        ?string $subtitle = null,
        ?array $breakdown = null,
        string $colSpan = 'col-span-1 md:col-span-4',
    ): void {
        $this->label         = $label;
        $this->value         = $value;
        $this->icon          = $icon;
        $this->trend         = $trend;
        $this->trendPositive = $trendPositive;
        $this->style         = $style;
        $this->subtitle      = $subtitle;
        $this->breakdown     = $breakdown;
        $this->colSpan       = $colSpan;
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        return view('livewire.components.kpi-card');
    }
}
