<?php

declare(strict_types = 1);

use App\Livewire\Projects\KanbanBoard;
use App\Models\KanbanStage;
use App\Models\Project;
use App\Models\ProjectVersion;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->tenant = Tenant::factory()->create();
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->actingAs($this->user);

    app(TenantManager::class)->setTenant($this->tenant);

    $this->stages = [
        KanbanStage::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Measurement', 'order' => 1]),
        KanbanStage::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Approved', 'order' => 5]),
    ];
});

test('moving a project card updates the database kanban_stage_id', function (): void {
    $project = Project::factory()->create([
        'tenant_id'       => $this->tenant->id,
        'kanban_stage_id' => $this->stages[0]->id,
    ]);

    Livewire::test(KanbanBoard::class)
        ->call('moveProject', $project->id, $this->stages[1]->id);

    // If moved to Approved, it might trigger modal or redirect depending on version status
    // Let's test with a non-Approved stage first
    $otherStage = KanbanStage::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Drawing']);

    Livewire::test(KanbanBoard::class)
        ->call('moveProject', $project->id, $otherStage->id);

    expect($project->fresh()->kanban_stage_id)->toBe($otherStage->id);
});

test('moving to Approved triggers the transition to finalize the sale', function (): void {
    $project = Project::factory()->create([
        'tenant_id'       => $this->tenant->id,
        'kanban_stage_id' => $this->stages[0]->id,
    ]);

    $version = ProjectVersion::factory()->create([
        'project_id' => $project->id,
        'status'     => 'draft',
    ]);

    Livewire::test(KanbanBoard::class)
        ->call('moveProject', $project->id, $this->stages[1]->id)
        ->assertSet('showApprovalModal', true)
        ->call('confirmApproval')
        ->assertRedirect(route('tenant.projects.finalize', [
            'tenant'  => $this->tenant->slug,
            'project' => $project->id,
        ]));

    expect($project->fresh()->kanban_stage_id)->toBe($this->stages[1]->id)
        ->and($version->fresh()->status)->toBe('approved');
});
