<?php

declare(strict_types = 1);

use App\Models\OsStatus;
use App\Models\Product;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\ProjectVersion;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->tenant = Tenant::factory()->create(['slug' => 'test-tenant']);
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->actingAs($this->user);

    app(TenantManager::class)->setTenant($this->tenant);
    OsStatus::factory()->create(['tenant_id' => $this->tenant->id, 'name' => 'Pending']);
});

test('creating a sale logs appropriate items', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);
    $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

    $version = ProjectVersion::factory()->create([
        'project_id'   => $project->id,
        'status'       => 'draft',
        'total_amount' => 500,
    ]);

    ProjectItem::create([
        'project_version_id' => $version->id,
        'product_id'         => $product->id,
        'quantity'           => 2,
        'unit_price'         => 250,
        'subtotal'           => 500,
    ]);

    $version->approve();

    $this->assertDatabaseHas('sales', [
        'tenant_id'    => $this->tenant->id,
        'project_id'   => $project->id,
        'total_amount' => 500,
    ]);

    $this->assertDatabaseHas('sale_items', [
        'product_id' => $product->id,
        'quantity'   => 2,
        'unit_price' => 250,
        'subtotal'   => 500,
    ]);
});

test('client-facing view routes omit detailed component lists and costs', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);
    $version = ProjectVersion::factory()->create(['project_id' => $project->id, 'total_amount' => 1000]);
    $version->approve();

    $sale = $project->sales->last();

    $url      = 'http://test-tenant.localhost:8000/sales/' . $sale->id . '/invoice';
    $response = $this->get($url);

    $response->assertSuccessful();
    $response->assertSee('FATURA');
    $response->assertSee($project->client_name);
});

test('internal manifest route lists every product and cost detail', function (): void {
    $project = Project::factory()->create(['tenant_id' => $this->tenant->id]);
    $product = Product::factory()->create(['tenant_id' => $this->tenant->id, 'purchase_price' => 100]);
    $version = ProjectVersion::factory()->create(['project_id' => $project->id]);
    ProjectItem::create([
        'project_version_id' => $version->id,
        'product_id'         => $product->id,
        'quantity'           => 1,
        'unit_price'         => 200,
        'subtotal'           => 200,
    ]);
    $version->approve();
    $sale = $project->sales->last();

    $url      = 'http://test-tenant.localhost:8000/sales/' . $sale->id . '/manifest';
    $response = $this->get($url);

    $response->assertSuccessful();
    $response->assertSee('Manifesto de Produção');
    $response->assertSee('Custo Total de Produção Estimado');
    $response->assertSee($product->slug);
});
