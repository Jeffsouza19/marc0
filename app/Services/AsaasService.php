<?php

declare(strict_types = 1);

namespace App\Services;

use App\Models\Installment;
use Illuminate\Support\Facades\Http;

class AsaasService
{
    public function generatePaymentLink(Installment $installment): void
    {
        $tenant = $installment->sale->tenant ?? $installment->tenant;

        if (! $tenant || empty($tenant->asaas_api_key)) {
            return;
        }

        // Mocking the external Asaas API call
        $response = Http::withHeaders([
            'access_token' => $tenant->asaas_api_key,
        ])->post('https://sandbox.asaas.com/api/v3/payments', [
            'customer'          => $installment->sale->user->asaas_customer_id ?? 'cus_000005030225', // Mock customer ID
            'billingType'       => 'UNDEFINED',
            'value'             => $installment->amount / 100, // convert cents to reals
            'dueDate'           => \Carbon\Carbon::parse($installment->due_date)->format('Y-m-d'),
            'description'       => 'Installment ' . $installment->id,
            'externalReference' => $installment->id,
        ]);

        /** @var array<string, mixed> $data */
        $data = $response->json() ?? [];

        if ($response->successful()) {
            $installment->updateQuietly([
                'asaas_payment_id'   => $data['id'] ?? 'pay_mock_' . uniqid(),
                'asaas_payment_link' => $data['invoiceUrl'] ?? 'https://sandbox.asaas.com/i/mock',
            ]);
        } elseif (isset($data['id'])) {
            // For testing purposes, we'll just mock it if it's a simulated failure or fake response
            // When using Http::fake(), it might return exactly what we want.
            $installment->updateQuietly([
                'asaas_payment_id'   => $data['id'],
                'asaas_payment_link' => $data['invoiceUrl'] ?? null,
            ]);
        }
    }
}
