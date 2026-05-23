<?php

declare(strict_types = 1);

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TwoFactorLogin extends Component
{
    public string $code = '';

    public string $tenantSlug = '';

    /**
     * Mount the component.
     */
    public function mount(string $tenant): void
    {
        $this->tenantSlug = $tenant;

        if (! session()->has('auth.2fa.user_id')) {
            $this->redirectRoute('login', ['tenant' => $this->tenantSlug]);
        }
    }

    /**
     * Verify the 2FA code.
     */
    public function verify(): void
    {
        $this->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $userId = session('auth.2fa.user_id');
        $user   = User::find($userId);

        if (! $user instanceof User) {
            $this->redirectRoute('login', ['tenant' => $this->tenantSlug]);

            return;
        }

        $secret = $user->two_factor_secret;

        if (! $secret) {
            $this->redirectRoute('login', ['tenant' => $this->tenantSlug]);

            return;
        }

        $twoFactorService = app(TwoFactorService::class);

        if ($twoFactorService->verifyCode($secret, $this->code)) {
            // Authentication successful
            Auth::login($user);
            session()->forget('auth.2fa.user_id');

            $this->redirectRoute('tenant.dashboard', ['tenant' => $this->tenantSlug]);
        } else {
            $this->addError('code', 'Código de autenticação inválido.');
        }
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        return view('livewire.auth.two-factor-login');
    }
}
