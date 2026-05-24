<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\InstallmentStatus;
use Illuminate\Http\Request;

class AsaasWebhookController extends Controller
{
    public function handle(Request $request): \Illuminate\Http\JsonResponse
    {
        $event = $request->input('event');
        /** @var array<string, mixed>|null $payment */
        $payment = $request->input('payment');

        if ($event === 'PAYMENT_RECEIVED' || $event === 'PAYMENT_CONFIRMED') {
            $externalReference = $payment['externalReference'] ?? null;

            if ($externalReference) {
                /** @var Installment|null $installment */
                $installment = Installment::where('id', $externalReference)->first();

                if ($installment) {
                    $paidStatus = InstallmentStatus::firstOrCreate(
                        ['tenant_id' => $installment->tenant_id, 'name' => 'Paid'],
                        ['color' => '#10B981']
                    );

                    $installment->update([
                        'status_id' => $paidStatus->id,
                        'paid_at'   => now(),
                    ]);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
