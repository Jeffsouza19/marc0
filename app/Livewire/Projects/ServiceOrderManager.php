<?php

declare(strict_types = 1);

namespace App\Livewire\Projects;

use App\Models\OsStatus;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Component;

class ServiceOrderManager extends Component
{
    public ?int $editingId = null;

    public ?int $assignedTo = null;

    public string $scheduledAt = '';

    public ?int $statusId = null;

    /**
     * Load a service order for editing.
     */
    public function edit(int $id): void
    {
        $os               = ServiceOrder::findOrFail($id);
        $this->editingId  = $id;
        $this->assignedTo = $os->assigned_to;
        /** @var Carbon|null $scheduledAt */
        $scheduledAt       = $os->scheduled_at;
        $this->scheduledAt = $scheduledAt instanceof Carbon ? $scheduledAt->format('Y-m-d\TH:i') : '';

        $this->statusId = $os->status_id;
    }

    /**
     * Update the service order.
     */
    public function save(): void
    {
        $this->validate([
            'assignedTo'  => ['nullable', 'integer', 'exists:users,id'],
            'scheduledAt' => ['nullable', 'date'],
            'statusId'    => ['required', 'integer', 'exists:os_statuses,id'],
        ]);

        if ($this->editingId) {
            $os = ServiceOrder::findOrFail($this->editingId);
            $os->update([
                'assigned_to'  => $this->assignedTo,
                'scheduled_at' => $this->scheduledAt ?: null,
                'status_id'    => $this->statusId,
            ]);

            $this->editingId = null;
        }
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.projects.service-order-manager', [
            'serviceOrders' => ServiceOrder::with(['project', 'status', 'assignedUser'])->get(),
            'technicians'   => User::all(), // In a real app, maybe filter by role
            'statuses'      => OsStatus::all(),
        ]);
    }
}
