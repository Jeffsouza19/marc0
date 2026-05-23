<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MagicLoginToken;
use App\Support\TenantManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MagicLinkLoginController extends Controller
{
    /**
     * Handle the magic link login attempt.
     */
    public function login(Request $request, string $token): RedirectResponse
    {
        $tenant = app(TenantManager::class)->getTenant();

        if (! $tenant) {
            abort(404);
        }

        $tenantSlug  = $tenant->slug;
        $hashedToken = hash('sha256', $token);

        $magicToken = MagicLoginToken::where('token', $hashedToken)->first();

        if (! $magicToken || $magicToken->isExpired() || $magicToken->isUsed()) {
            return redirect()
                ->route('login', ['tenant' => $tenantSlug])
                ->with('error', 'O link de acesso é inválido, já foi utilizado ou expirou.');
        }

        // Mark token as used
        $magicToken->update(['used_at' => now()]);

        $user = $magicToken->user;

        if (! $user) {
            return redirect()
                ->route('login', ['tenant' => $tenantSlug])
                ->with('error', 'Usuário não encontrado.');
        }

        // Check if 2FA is active and confirmed for this user
        if ($user->two_factor_secret && $user->two_factor_confirmed_at) {
            // Store user ID in session for 2FA verification challenge
            session(['auth.2fa.user_id' => $user->id]);

            return redirect()->route('tenant.login.2fa', ['tenant' => $tenantSlug]);
        }

        // Login directly if 2FA is not enabled
        Auth::login($user);

        return redirect()->route('tenant.dashboard', ['tenant' => $tenantSlug]);
    }
}
