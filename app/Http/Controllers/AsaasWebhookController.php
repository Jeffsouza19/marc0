<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\InstallmentStatus;
use App\Models\SubscriptionStatus;
use App\Models\TenantStatus;
use App\Models\TenantSubscription;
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
            /** @var string|null $subscriptionId */
            $subscriptionId = $payment['subscription'] ?? null;

            if ($subscriptionId) {
                $this->handleSubscriptionPayment($subscriptionId, true);
            } elseif ($externalReference) {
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
        } elseif ($event === 'PAYMENT_OVERDUE') {
            /** @var string|null $subscriptionId */
            $subscriptionId = $payment['subscription'] ?? null;

            if ($subscriptionId) {
                $this->handleSubscriptionPayment($subscriptionId, false);
            }
        }

        return response()->json(['status' => 'ok']);
    }

    private function handleSubscriptionPayment(string $asaasSubscriptionId, bool $isPaid): void
    {
        /** @var TenantSubscription|null $subscription */
        $subscription = TenantSubscription::where('asaas_subscription_id', $asaasSubscriptionId)->first();

        if ($subscription) {
            /** @var \App\Models\Tenant $tenant */
            $tenant = $subscription->tenant;

            if ($isPaid) {
                $activeSubStatus = SubscriptionStatus::firstOrCreate(['name' => 'Active'], ['color' => '#10B981']);
                $subscription->update(['subscription_status_id' => $activeSubStatus->id]);

                $activeTenantStatus = TenantStatus::firstOrCreate(['name' => 'Active'], ['color' => '#10B981']);
                $tenant->update(['status_id' => $activeTenantStatus->id]);
            } else {
                $overdueSubStatus = SubscriptionStatus::firstOrCreate(['name' => 'Overdue'], ['color' => '#EF4444']);
                $subscription->update(['subscription_status_id' => $overdueSubStatus->id]);

                $suspendedTenantStatus = TenantStatus::firstOrCreate(['name' => 'Suspended'], ['color' => '#EF4444']);
                $tenant->update(['status_id' => $suspendedTenantStatus->id]);
            }
        }
    }
}
