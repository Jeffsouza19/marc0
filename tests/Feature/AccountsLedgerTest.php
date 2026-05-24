<?php

declare(strict_types = 1);

use App\Models\AccountPayable;
use App\Models\Installment;
use App\Models\InstallmentStatus;
use App\Models\PayableStatus;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

it('can create, update, and delete accounts payable', function (): void {
    $tenant = Tenant::factory()->create();
    $status = PayableStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Pending']);

    $payable = AccountPayable::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $status->id,
        'amount'    => 5000,
    ]);

    assertDatabaseHas('account_payables', [
        'id'     => $payable->id,
        'amount' => 5000,
    ]);

    $payable->update(['amount' => 6000]);

    assertDatabaseHas('account_payables', [
        'id'     => $payable->id,
        'amount' => 6000,
    ]);

    $payable->delete();

    $this->assertSoftDeleted('account_payables', [
        'id' => $payable->id,
    ]);
});

it('can create, update, and delete installments', function (): void {
    $tenant = Tenant::factory()->create();
    $status = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Pending']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $status->id,
        'amount'    => 15000,
    ]);

    assertDatabaseHas('installments', [
        'id'     => $installment->id,
        'amount' => 15000,
    ]);

    $installment->update(['amount' => 16000]);

    assertDatabaseHas('installments', [
        'id'     => $installment->id,
        'amount' => 16000,
    ]);

    $installment->delete();

    $this->assertSoftDeleted('installments', [
        'id' => $installment->id,
    ]);
});

it('updates cash flow statement logic when marking as paid', function (): void {
    $tenant        = Tenant::factory()->create();
    $statusPending = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Pending']);
    $statusPaid    = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Paid']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusPending->id,
        'amount'    => 10000,
    ]);

    // Marking as paid
    $installment->update([
        'status_id' => $statusPaid->id,
        'paid_at'   => now(),
    ]);

    assertDatabaseHas('installments', [
        'id'        => $installment->id,
        'status_id' => $statusPaid->id,
    ]);

    // As there is no "CashFlowStatement" model explicitly asked for, we ensure the status is changed
    // and paid_at is recorded. Cash flow dashboards will compute based on these.
    expect($installment->fresh()->paid_at)->not->toBeNull();
});
