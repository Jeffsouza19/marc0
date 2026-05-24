<?php

declare(strict_types = 1);

use App\Livewire\Crm\CrmKanban;
use App\Models\Client;
use App\Models\CrmLead;
use App\Models\CrmPipelineStage;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('creates a client and lead when receiving a whatsapp webhook', function (): void {
    $tenant = Tenant::factory()->create(['slug' => 'webhook-tenant']);

    $response = $this->postJson("http://webhook-tenant.localhost/webhooks/whatsapp", [
        'phone'   => '5511999999999',
        'name'    => 'New Lead Name',
        'message' => 'Hello, I want a quote.',
    ]);

    $response->assertOk();

    $this->assertDatabaseHas('clients', [
        'phone'     => '5511999999999',
        'tenant_id' => $tenant->id,
    ]);

    $client = Client::where('phone', '5511999999999')->first();

    $this->assertDatabaseHas('crm_leads', [
        'client_id' => $client->id,
        'tenant_id' => $tenant->id,
    ]);

    $this->assertDatabaseHas('conversations', [
        'contact_phone' => '5511999999999',
        'is_answered'   => false,
    ]);
});

it('can move a lead on the kanban board', function (): void {
    $tenant = Tenant::factory()->create();
    $user   = User::factory()->create(['tenant_id' => $tenant->id]);

    $stage1 = CrmPipelineStage::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Stage 1']);
    $stage2 = CrmPipelineStage::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Stage 2']);

    $lead = CrmLead::factory()->create([
        'tenant_id'             => $tenant->id,
        'crm_pipeline_stage_id' => $stage1->id,
    ]);

    // Set tenant context
    app(TenantManager::class)->setTenant($tenant);
    $this->actingAs($user);

    Livewire::test(CrmKanban::class)
        ->call('updateLeadStage', $lead->id, $stage2->id);

    expect($lead->refresh()->crm_pipeline_stage_id)->toBe($stage2->id);
});
