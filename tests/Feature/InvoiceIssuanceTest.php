<?php

declare(strict_types = 1);

use App\Mail\InvoiceMail;
use App\Models\Installment;
use App\Models\InstallmentStatus;
use App\Models\Invoice;
use App\Models\Sale;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('triggers invoice issuance when payment settles', function (): void {
    Mail::fake();

    $tenant  = Tenant::factory()->create();
    $project = App\Models\Project::factory()->create(['tenant_id' => $tenant->id, 'client_email' => 'client@test.com']);
    $sale    = Sale::factory()->create(['tenant_id' => $tenant->id, 'project_id' => $project->id]);

    $statusPending = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Pending']);
    $statusPaid    = InstallmentStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Paid']);

    $installment = Installment::factory()->create([
        'tenant_id' => $tenant->id,
        'sale_id'   => $sale->id,
        'status_id' => $statusPending->id,
        'amount'    => 10000,
    ]);

    $installment->update(['status_id' => $statusPaid->id]);

    $invoice = Invoice::where('installment_id', $installment->id)->first();
    expect($invoice)->not->toBeNull()
        ->and($invoice->xml_path)->not->toBeNull()
        ->and($invoice->pdf_path)->not->toBeNull();

    Mail::assertQueued(InvoiceMail::class, function ($mail) {
        return $mail->hasTo('client@test.com');
    });
});
