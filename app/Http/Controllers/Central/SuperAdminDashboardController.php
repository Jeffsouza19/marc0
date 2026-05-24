<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionStatus;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\TenantSubscription;

class SuperAdminDashboardController extends Controller
{
    public function index(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        $activeStatus       = TenantStatus::where('name', 'Active')->first();
        $totalActiveTenants = Tenant::where('status_id', $activeStatus?->id)->count();

        $activeSubStatus = SubscriptionStatus::where('name', 'Active')->first();
        $mrr             = TenantSubscription::where('subscription_status_id', $activeSubStatus?->id)
            ->join('plans', 'tenant_subscriptions.plan_id', '=', 'plans.id')
            ->sum('plans.price');

        // Simple churn rate: cancelled in last 30 days / total active
        $cancelledStatus     = SubscriptionStatus::where('name', 'Cancelled')->first();
        $cancelledLast30Days = TenantSubscription::where('subscription_status_id', $cancelledStatus?->id)
            ->where('updated_at', '>=', now()->subDays(30))
            ->count();

        $churnRate = $totalActiveTenants > 0 ? ($cancelledLast30Days / ($totalActiveTenants + $cancelledLast30Days)) * 100 : 0;

        return view('central.admin.dashboard', [
            'totalActiveTenants' => $totalActiveTenants,
            'mrr'                => $mrr,
            'churnRate'          => round($churnRate, 2),
        ]);
    }

    public function suspendTenant(Tenant $tenant): \Illuminate\Http\RedirectResponse
    {
        $suspendedStatus = TenantStatus::firstOrCreate(['name' => 'Suspended']);
        $tenant->update(['status_id' => $suspendedStatus->id]);

        return back()->with('status', 'Tenant suspended.');
    }

    public function activateTenant(Tenant $tenant): \Illuminate\Http\RedirectResponse
    {
        $activeStatus = TenantStatus::firstOrCreate(['name' => 'Active']);
        $tenant->update(['status_id' => $activeStatus->id]);

        return back()->with('status', 'Tenant activated.');
    }
}
