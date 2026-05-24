<?php

declare(strict_types = 1);

use App\Models\Product;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\ProjectVersion;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->tenant = Tenant::factory()->create();
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->actingAs($this->user);
});

test('project version can be created and link products', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);
    $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

    $version = ProjectVersion::factory()->create([
        'project_id'     => $project->id,
        'version_number' => 1,
        'status'         => 'draft',
    ]);

    ProjectItem::factory()->create([
        'project_version_id' => $version->id,
        'product_id'         => $product->id,
        'quantity'           => 2,
        'unit_price'         => 100,
        'subtotal'           => 200,
    ]);

    expect($version->items)->toHaveCount(1)
        ->and($version->items->first()->product_id)->toBe($product->id);
});

test('cloning a version replicates all items but links to a new version increment', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);
    $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

    $version = ProjectVersion::factory()->create([
        'project_id'     => $project->id,
        'version_number' => 1,
        'status'         => 'draft',
    ]);

    ProjectItem::factory()->create([
        'project_version_id' => $version->id,
        'product_id'         => $product->id,
        'quantity'           => 2,
        'unit_price'         => 100,
        'subtotal'           => 200,
    ]);

    $projectVersion = $version->clone();

    expect($projectVersion->version_number)->toBe(2)
        ->and($projectVersion->project_id)->toBe($project->id)
        ->and($projectVersion->items)->toHaveCount(1)
        ->and($projectVersion->items->first()->product_id)->toBe($product->id)
        ->and($projectVersion->status)->toBe('draft');
});

test('approving a project version blocks other versions from being marked approved', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);

    $version1 = ProjectVersion::factory()->create([
        'project_id'     => $project->id,
        'version_number' => 1,
        'status'         => 'approved',
    ]);

    $version2 = ProjectVersion::factory()->create([
        'project_id'     => $project->id,
        'version_number' => 2,
        'status'         => 'draft',
    ]);

    $version2->approve();

    expect($version2->fresh()->status)->toBe('approved')
        ->and($version1->fresh()->status)->toBe('draft');
});
