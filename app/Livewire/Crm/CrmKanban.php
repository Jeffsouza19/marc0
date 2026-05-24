<?php

declare(strict_types = 1);

namespace App\Livewire\Crm;

use App\Models\CrmLead;
use App\Models\CrmPipelineStage;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CrmKanban extends Component
{
    /**
     * Update the stage of a lead.
     */
    public function updateLeadStage(int $leadId, int $newStageId): void
    {
        $lead = CrmLead::findOrFail($leadId);
        $lead->update([
            'crm_pipeline_stage_id' => $newStageId,
        ]);
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        $stages = CrmPipelineStage::with(['leads' => function (\Illuminate\Database\Eloquent\Relations\HasMany $hasMany): void {
            $hasMany->with('client');
        }])->orderBy('order')->get();

        return view('livewire.crm.crm-kanban', [
            'stages' => $stages,
        ]);
    }
}
