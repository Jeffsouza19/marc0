<?php

declare(strict_types = 1);

namespace App\Livewire\Projects;

use App\Models\KanbanStage;
use App\Models\Project;
use App\Models\ProjectVersion;
use App\Support\TenantManager;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class KanbanBoard extends Component
{
    public bool $showApprovalModal = false;

    public bool $showCreateModal = false;

    #[Validate('required|string|max:255')]
    public string $newProjectName = '';

    #[Validate('required|string|max:255')]
    public string $newProjectClientName = '';

    #[Validate('nullable|string|email|max:255')]
    public ?string $newProjectClientEmail = null;

    #[Validate('nullable|string|max:255')]
    public ?string $newProjectClientPhone = null;

    public ?int $approvingProjectId = null;

    public ?int $approvingVersionId = null;

    public ?Project $projectToApprove = null;

    /**
     * Move a project to a new stage.
     */
    public function moveProject(int $projectId, int $stageId): void
    {
        $project = Project::findOrFail($projectId);
        $stage   = KanbanStage::findOrFail($stageId);

        if ($stage->name === 'Approved') {
            $this->approvingProjectId = $projectId;
            $this->projectToApprove   = $project; // We will need to define this property

            // Get the first draft version or latest version as default selection
            $version = $project->versions()->where('status', 'draft')->latest('version_number')->first()
                ?? $project->versions()->latest('version_number')->first();

            if ($version) {
                $this->approvingVersionId = $version->id;
                $this->showApprovalModal  = true;
            } else {
                session()->flash('error', 'No project version found to approve.');
            }

            return;
        }

        $project->kanban_stage_id = $stageId;
        $project->save();
    }

    /**
     * Update project order and stage when dragged.
     *
     * @param array<int, int|string> $orderedIds
     */
    public function updateProjectOrder(int $projectId, int $stageId, array $orderedIds): void
    {
        $project = Project::findOrFail($projectId);
        $stage   = KanbanStage::findOrFail($stageId);

        if ($project->kanban_stage_id !== $stageId) {
            if ($stage->name === 'Approved' || $stage->name === 'Aprovado') {
                $this->approvingProjectId = $projectId;
                $this->projectToApprove   = $project;

                $version = $project->versions()->where('status', 'draft')->latest('version_number')->first()
                    ?? $project->versions()->latest('version_number')->first();

                if ($version) {
                    $this->approvingVersionId = $version->id;
                    $this->showApprovalModal  = true;
                } else {
                    session()->flash('error', 'No project version found to approve.');
                }
            } else {
                $project->kanban_stage_id = $stageId;
                $project->save();
            }
        }

        // Update the order for all items in the target column
        foreach ($orderedIds as $index => $id) {
            Project::where('id', $id)->update(['order' => $index]);
        }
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
     * Create a new project.
     */
    public function createProject(): void
    {
        $this->validate();

        $firstStage = KanbanStage::orderBy('order')->first();

        Project::create([
            'name'            => $this->newProjectName,
            'client_name'     => $this->newProjectClientName,
            'client_email'    => $this->newProjectClientEmail,
            'client_phone'    => $this->newProjectClientPhone,
            'kanban_stage_id' => $firstStage?->id,
        ]);

        $this->reset(['newProjectName', 'newProjectClientName', 'newProjectClientEmail', 'newProjectClientPhone']);
        $this->showCreateModal = false;
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.projects.kanban-board', [
            'stages'   => KanbanStage::orderBy('order')->get(),
            'projects' => Project::with(['kanbanStage', 'versions'])
                ->orderBy('order')
                ->orderBy('id', 'desc')
                ->get(),
        ]);
    }
}
