<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeTenantMail;
use App\Models\MagicLoginToken;
use App\Models\Plan;
use App\Models\SubscriptionStatus;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\TenantSubscription;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Show the checkout page.
     */
    public function show(Request $request): View | RedirectResponse
    {
        $details = $request->session()->get('registration_details');

        if (! is_array($details)) {
            return redirect()->route('central.register');
        }

        /** @var array{name: string, email: string, phone: string, cnpj: string, slug: string} $details */
        return view('auth.checkout', ['details' => $details]);
    }

    /**
     * Process the checkout and provision the tenant.
     */
    public function process(Request $request): RedirectResponse
    {
        $details = $request->session()->get('registration_details');

        if (! is_array($details)) {
            return redirect()->route('central.register');
        }

        /** @var array{name: string, email: string, phone: string, cnpj: string, slug: string} $details */

        // 1. Resolve Active tenant status
        $tenantStatus = TenantStatus::where('name', 'Active')->firstOrFail();

        // 2. Create Tenant
        $tenant = Tenant::create([
            'name'      => $details['name'] . ' Operations',
            'slug'      => $details['slug'],
            'cnpj'      => $details['cnpj'],
            'email'     => $details['email'],
            'phone'     => $details['phone'],
            'status_id' => $tenantStatus->id,
        ]);

        // 3. Resolve default Plan and Subscription Status
        $plan      = Plan::where('name', 'Standard')->firstOrFail();
        $subStatus = SubscriptionStatus::where('name', 'Active')->firstOrFail();

        // 4. Create Subscription
        TenantSubscription::create([
            'tenant_id'              => $tenant->id,
            'plan_id'                => $plan->id,
            'subscription_status_id' => $subStatus->id,
            'starts_at'              => now(),
            'trial_ends_at'          => now()->addDays(14), // 14-day trial
        ]);

        // 5. Create Owner User
        $user = User::create([
            'tenant_id' => $tenant->id,
            'name'      => $details['name'],
            'email'     => $details['email'],
            'password'  => Hash::make(Str::random(32)), // Random password fallback
        ]);

        // 6. Generate Magic Login Token for first-access
        $tokenString = Str::random(64);
        MagicLoginToken::create([
            'user_id'    => $user->id,
            'token'      => hash('sha256', $tokenString),
            'expires_at' => now()->addMinutes(15),
        ]);

        // 7. Send Welcome Mail
        Mail::to($user->email)->send(new WelcomeTenantMail($tenant, $user, $tokenString));

        // Clear registration details from session
        $request->session()->forget('registration_details');

        // Save new tenant info for the success page
        $request->session()->put('new_tenant', [
            'name'  => $tenant->name,
            'slug'  => $tenant->slug,
            'email' => $user->email,
        ]);

        return redirect()->route('central.checkout.success');
    }

    /**
     * Show the success page.
     */
    public function success(Request $request): View | RedirectResponse
    {
        $newTenant = $request->session()->get('new_tenant');

        if (! $newTenant) {
            return redirect()->route('central.landing');
        }

        return view('auth.success', ['newTenant' => $newTenant]);
    }
}
