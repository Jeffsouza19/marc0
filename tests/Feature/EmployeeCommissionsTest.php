<?php

declare(strict_types = 1);

use App\Models\Commission;
use App\Models\CommissionStatus;
use App\Models\Installment;
use App\Models\InstallmentStatus;
use App\Models\Project;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

it('registers pending commissions when a sale is created', function (): void {
    Http::fake(); // mock asaas if needed

    $tenant  = Tenant::factory()->create();
    $user    = User::factory()->create(['tenant_id' => $tenant->id]);
    $project = Project::factory()->create(['tenant_id' => $tenant->id]);

    $sale = Sale::factory()->create([
        'tenant_id'    => $tenant->id,
        'user_id'      => $user->id,
        'project_id'   => $project->id,
        'total_amount' => 1000.00, // 1000 reais
    ]);

    $pendingStatus = CommissionStatus::where('name', 'Pending')->first();
    expect($pendingStatus)->not->toBeNull();

    assertDatabaseHas('commissions', [
        'tenant_id'  => $tenant->id,
        'user_id'    => $user->id,
        'sale_id'    => $sale->id,
        'status_id'  => $pendingStatus->id,
        'amount'     => 5000, // 5% of 1000.00 = 50.00 reais = 5000 cents
        'percentage' => 500,
    ]);
});

it('updates commission status to Available for Pay when installment is Paid', function (): void {
    Http::fake();

    $tenant  = Tenant::factory()->create();
    $user    = User::factory()->create(['tenant_id' => $tenant->id]);
    $project = Project::factory()->create(['tenant_id' => $tenant->id]);

    $sale = Sale::factory()->create([
        'tenant_id'    => $tenant->id,
        'user_id'      => $user->id,
        'project_id'   => $project->id,
        'total_amount' => 1000.00,
    ]);

    $commission = Commission::where('sale_id', $sale->id)->first();

    $statusPending = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Pending']);
    $statusPaid    = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Paid']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'sale_id'   => $sale->id,
        'status_id' => $statusPending->id,
        'amount'    => 100000, // 1000 reais
    ]);

    // Mark paid
    $installment->update(['status_id' => $statusPaid->id]);

    $availableStatus = CommissionStatus::where('name', 'Available for Pay')->first();
    expect($availableStatus)->not->toBeNull();

    assertDatabaseHas('commissions', [
        'id'        => $commission->id,
        'status_id' => $availableStatus->id,
    ]);
});
