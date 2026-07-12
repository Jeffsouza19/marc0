<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\TenantManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        /** @var TenantManager $tenantManager */
        $tenantManager = app(TenantManager::class);
        $tenant        = $tenantManager->getTenant();
        $tenantSlug    = $tenant ? $tenant->slug : (string) request()->route('tenant');

        return redirect()->route('login', ['tenant' => $tenantSlug]);
    }
}
