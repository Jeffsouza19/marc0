<?php

declare(strict_types = 1);

use App\Models\Installment;
use App\Models\InstallmentStatus;
use App\Models\Sale;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(RefreshDatabase::class);

it('triggers asaas payment request on installment creation', function (): void {
    Http::fake([
        'sandbox.asaas.com/*' => Http::response([
            'id'         => 'pay_123456',
            'invoiceUrl' => 'https://sandbox.asaas.com/i/123456',
        ], 200),
    ]);

    $tenant        = Tenant::factory()->create(['asaas_api_key' => 'test_api_key', 'slug' => 'testtenant']);
    $statusPending = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Pending']);
    $sale          = Sale::factory()->create(['tenant_id' => $tenant->id]);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'sale_id'   => $sale->id,
        'status_id' => $statusPending->id,
        'amount'    => 10000,
    ]);

    assertDatabaseHas('installments', [
        'id'                 => $installment->id,
        'asaas_payment_id'   => 'pay_123456',
        'asaas_payment_link' => 'https://sandbox.asaas.com/i/123456',
    ]);
});

it('settles local installment when asaas webhook is received', function (): void {
    $tenant        = Tenant::factory()->create(['slug' => 'testtenant']);
    $statusPending = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Pending']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusPending->id,
        'amount'    => 10000,
    ]);

    $testResponse = postJson("http://testtenant.localhost/webhooks/asaas", [
        'event'   => 'PAYMENT_RECEIVED',
        'payment' => [
            'externalReference' => $installment->id,
        ],
    ]);

    $testResponse->assertSuccessful();

    $paidStatus = InstallmentStatus::where('name', 'Paid')->first();
    expect($paidStatus)->not->toBeNull();

    assertDatabaseHas('installments', [
        'id'        => $installment->id,
        'status_id' => $paidStatus->id,
    ]);
});
