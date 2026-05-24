<?php

declare(strict_types = 1);

use App\Models\OsStatus;
use App\Models\Project;
use App\Models\ProjectVersion;
use App\Models\ServiceOrder;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->tenant = Tenant::factory()->create();
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->actingAs($this->user);

    OsStatus::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Pending']);
});

test('project approval automatically generates a new Service Order', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);
    $version = ProjectVersion::factory()->create([
        'project_id' => $project->id,
        'status'     => 'draft',
    ]);

    $version->approve();

    $this->assertDatabaseHas('service_orders', [
        'tenant_id'          => $this->tenant->id,
        'project_id'         => $project->id,
        'project_version_id' => $version->id,
    ]);
});

test('assigning employees and updating scheduled date details on the OS', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);
    $version = ProjectVersion::factory()->create(['project_id' => $project->id]);
    $status  = OsStatus::where('name', 'Pending')->first();

    $os = ServiceOrder::create([
        'tenant_id'          => $this->tenant->id,
        'project_id'         => $project->id,
        'project_version_id' => $version->id,
        'status_id'          => $status->id,
    ]);

    $technician  = User::factory()->create(['tenant_id' => $this->tenant->id]);
    $scheduledAt = now()->addDays(2)->startOfHour();

    $os->update([
        'assigned_to'  => $technician->id,
        'scheduled_at' => $scheduledAt,
    ]);

    expect($os->fresh()->assigned_to)->toBe($technician->id)
        ->and($os->fresh()->scheduled_at->toDateTimeString())->toBe($scheduledAt->toDateTimeString());
});
