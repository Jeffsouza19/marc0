<?php

declare(strict_types = 1);

namespace App\Livewire\Projects;

use App\Models\KanbanStage;
use App\Models\Project;
use App\Models\ProjectVersion;
use App\Support\TenantManager;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class KanbanBoard extends Component
{
    public bool $showApprovalModal = false;

    public ?int $approvingProjectId = null;

    public ?int $approvingVersionId = null;

    /**
     * Move a project to a new stage.
     */
    public function moveProject(int $projectId, int $stageId): void
    {
        $project = Project::findOrFail($projectId);
        $stage   = KanbanStage::findOrFail($stageId);

        if ($stage->name === 'Approved') {
            $this->approvingProjectId = $projectId;
            // Get the first draft version or create one if none exists
            $version = $project->versions()->where('status', 'draft')->first();

            if ($version) {
                $this->approvingVersionId = $version->id;
                $this->showApprovalModal  = true;
            } else {
                // If no draft version, maybe check if there's already an approved one
                $approved = $project->versions()->where('status', 'approved')->first();

                if ($approved) {
                    $project->kanban_stage_id = $stageId;
                    $project->save();
                } else {
                    // This shouldn't happen with normal flow, but handle it
                    session()->flash('error', 'No project version found to approve.');
                }
            }

            return;
        }

        $project->kanban_stage_id = $stageId;
        $project->save();
    }

    /**
     * Confirm approval of a project version.
     */
    public function confirmApproval(): void
    {
        if ($this->approvingVersionId) {
            $version = ProjectVersion::findOrFail($this->approvingVersionId);
            $version->approve();

            if ($this->approvingProjectId) {
                $project       = Project::findOrFail($this->approvingProjectId);
                $approvedStage = KanbanStage::where('name', 'Approved')->first();

                if ($approvedStage) {
                    $project->kanban_stage_id = (int) $approvedStage->id;
                    $project->save();
                }

                $tenant = app(TenantManager::class)->getTenant();

                if ($tenant) {
                    // Redirect to finalize sale (US-5.3)
                    $this->redirect(route('tenant.projects.finalize', [
                        'tenant'  => $tenant->slug,
                        'project' => $project->id,
                    ]));
                }
            }
        }
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.projects.kanban-board', [
            'stages'   => KanbanStage::orderBy('order')->get(),
            'projects' => Project::with(['kanbanStage', 'versions'])->get(),
        ]);
    }
}
