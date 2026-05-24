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

it('prevents updating a paid installment', function (): void {
    $tenant     = Tenant::factory()->create();
    $statusPaid = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Paid']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusPaid->id,
        'amount'    => 10000,
    ]);

    expect(fn () => $installment->update(['amount' => 5000]))->toThrow(Exception::class, 'Cannot modify a paid installment.');
});

it('prevents deleting a paid installment', function (): void {
    $tenant     = Tenant::factory()->create();
    $statusPaid = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Paid']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusPaid->id,
        'amount'    => 10000,
    ]);

    expect(fn () => $installment->delete())->toThrow(Exception::class, 'Cannot delete a paid installment.');
});

it('allows creating a reversal transaction for installments', function (): void {
    $tenant         = Tenant::factory()->create();
    $statusPaid     = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Paid']);
    $statusReversed = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Reversed']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusPaid->id,
        'amount'    => 10000,
    ]);

    // Create a reversal
    $reversal = Installment::create([
        'tenant_id'               => $tenant->id,
        'sale_id'                 => $installment->sale_id,
        'status_id'               => $statusReversed->id,
        'amount'                  => -$installment->amount,
        'due_date'                => now(),
        'original_installment_id' => $installment->id,
    ]);

    assertDatabaseHas('installments', [
        'id'                      => $reversal->id,
        'amount'                  => -10000,
        'original_installment_id' => $installment->id,
    ]);
});

it('prevents updating a paid account payable', function (): void {
    $tenant     = Tenant::factory()->create();
    $statusPaid = PayableStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Paid']);

    $payable = AccountPayable::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusPaid->id,
        'amount'    => 10000,
    ]);

    expect(fn () => $payable->update(['amount' => 5000]))->toThrow(Exception::class, 'Cannot modify a paid account payable.');
});
