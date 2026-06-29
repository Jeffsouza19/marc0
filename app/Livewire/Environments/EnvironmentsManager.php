<?php

declare(strict_types = 1);

namespace App\Livewire\Environments;

use App\Models\Environment;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class EnvironmentsManager extends Component
{
    use WithPagination;

    public string $slug = '';

    public string $description = '';

    public ?int $editingId = null;

    /**
     * Create or update an environment.
     */
    public function save(): void
    {
        $this->validate([
            'slug'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        if ($this->editingId) {
            $environment = Environment::findOrFail($this->editingId);
            $environment->update([
                'slug'        => $this->slug,
                'description' => $this->description,
            ]);
        } else {
            Environment::create([
                'slug'        => $this->slug,
                'description' => $this->description,
            ]);
        }

        $this->resetForm();
    }

    /**
     * Load an environment for editing.
     */
    public function edit(int $id): void
    {
        $environment       = Environment::findOrFail($id);
        $this->editingId   = $id;
        $this->slug        = $environment->slug;
        $this->description = $environment->description;
    }

    /**
     * Soft-delete an environment.
     */
    public function delete(int $id): void
    {
        Environment::findOrFail($id)->delete();
        $this->resetForm();
    }

    /**
     * Reset the form fields.
     */
    public function resetForm(): void
    {
        $this->slug        = '';
        $this->description = '';
        $this->editingId   = null;
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.environments.environments-manager', [
            'environments' => Environment::query()->paginate(10)->onEachSide(1),
        ]);
    }
}
