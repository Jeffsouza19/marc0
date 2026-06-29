<?php

declare(strict_types = 1);

namespace App\Livewire\MeasurementUnits;

use App\Models\MeasurementUnit;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class MeasurementUnitsManager extends Component
{
    use WithPagination;

    public string $name = '';

    public string $abbreviation = '';

    public ?int $editingId = null;

    /**
     * Create or update a measurement unit.
     */
    public function save(): void
    {
        $this->validate([
            'name'         => ['required', 'string', 'max:255'],
            'abbreviation' => ['nullable', 'string', 'max:20'],
        ]);

        if ($this->editingId) {
            $unit = MeasurementUnit::findOrFail($this->editingId);
            $unit->update([
                'name'         => $this->name,
                'abbreviation' => $this->abbreviation ?: null,
            ]);
        } else {
            MeasurementUnit::create([
                'name'         => $this->name,
                'abbreviation' => $this->abbreviation ?: null,
            ]);
        }

        $this->resetForm();
    }

    /**
     * Load a measurement unit for editing.
     */
    public function edit(int $id): void
    {
        $unit               = MeasurementUnit::findOrFail($id);
        $this->editingId    = $id;
        $this->name         = $unit->name;
        $this->abbreviation = $unit->abbreviation ?? '';
    }

    /**
     * Soft-delete a measurement unit.
     */
    public function delete(int $id): void
    {
        MeasurementUnit::findOrFail($id)->delete();
        $this->resetForm();
    }

    /**
     * Reset the form fields.
     */
    public function resetForm(): void
    {
        $this->name         = '';
        $this->abbreviation = '';
        $this->editingId    = null;
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.measurement-units.measurement-units-manager', [
            'units' => MeasurementUnit::query()->paginate(10)->onEachSide(1),
        ]);
    }
}
