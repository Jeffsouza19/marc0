<?php

declare(strict_types = 1);

namespace App\Services;

use App\Mail\InvoiceMail;
use App\Models\Installment;
use App\Models\Invoice;
use App\Models\InvoiceStatus;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    public function issueForInstallment(Installment $installment): void
    {
        $tenant = $installment->sale->tenant ?? $installment->tenant;

        if (! $tenant) {
            return;
        }

        $statusPending = InvoiceStatus::firstOrCreate(
            ['tenant_id' => $tenant->id, 'name' => 'Issued'],
            ['color' => '#10B981']
        );

        // Mock XML and PDF paths
        $xmlPath = 'invoices/xml/' . $installment->id . '_' . time() . '.xml';
        $pdfPath = 'invoices/pdf/' . $installment->id . '_' . time() . '.pdf';

        Storage::disk('local')->put($xmlPath, '<xml>mock invoice</xml>');
        Storage::disk('local')->put($pdfPath, 'mock pdf content');

        $invoice = Invoice::create([
            'tenant_id'      => $tenant->id,
            'installment_id' => $installment->id,
            'status_id'      => $statusPending->id,
            'amount'         => $installment->amount,
            'xml_path'       => $xmlPath,
            'pdf_path'       => $pdfPath,
            'nfe_number'     => 'NFE-' . random_int(1000, 9999),
            'issued_at'      => now(),
        ]);

        $clientEmail = $installment->sale->project->client_email ?? null;

        if ($clientEmail) {
            Mail::to($clientEmail)->queue(new InvoiceMail($invoice));
        }
    }
}
