<?php

declare(strict_types = 1);

namespace App\Livewire\Settings;

use App\Services\TwoFactorService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UserProfile extends Component
{
    public string $name = '';

    public string $email = '';

    // 2FA Setup variables
    public bool $showing2faSetup = false;

    public string $twoFactorSecret = '';

    public string $qrCodeUrl = '';

    public string $twoFactorCode = '';

    /** @var array<int, string> */
    public array $recoveryCodes = [];

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();

        if ($user) {
            $this->name  = $user->name;
            $this->email = $user->email;
        }
    }

    /**
     * Start 2FA setup process.
     */
    public function initiate2fa(): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $twoFactorService      = app(TwoFactorService::class);
        $this->twoFactorSecret = $twoFactorService->generateSecret();

        $tenantName            = $user->tenant ? $user->tenant->name : 'Marc0 ERP';
        $this->qrCodeUrl       = $twoFactorService->getQrCodeUrl($tenantName, $user->email, $this->twoFactorSecret);
        $this->showing2faSetup = true;
    }

    /**
     * Cancel 2FA setup.
     */
    public function cancel2faSetup(): void
    {
        $this->showing2faSetup = false;
        $this->twoFactorSecret = '';
        $this->qrCodeUrl       = '';
        $this->twoFactorCode   = '';
    }

    /**
     * Confirm and enable 2FA.
     */
    public function confirm2fa(): void
    {
        $this->validate([
            'twoFactorCode' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        if (! $user) {
            return;
        }

        $twoFactorService = app(TwoFactorService::class);

        if ($twoFactorService->verifyCode($this->twoFactorSecret, $this->twoFactorCode)) {
            // Generate recovery codes
            /** @var array<int, string> $codes */
            $codes = collect(range(1, 8))->map(function (): string {
                return bin2hex(random_bytes(5)) . '-' . bin2hex(random_bytes(5));
            })->toArray();
            $this->recoveryCodes = $codes;

            $user->update([
                'two_factor_secret'         => $this->twoFactorSecret,
                'two_factor_confirmed_at'   => now(),
                'two_factor_recovery_codes' => encrypt(json_encode($this->recoveryCodes)),
            ]);

            $this->showing2faSetup = false;
            $this->twoFactorCode   = '';
        } else {
            $this->addError('twoFactorCode', 'Código de verificação inválido.');
        }
    }

    /**
     * Disable 2FA.
     */
    public function disable2fa(): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $user->update([
            'two_factor_secret'         => null,
            'two_factor_confirmed_at'   => null,
            'two_factor_recovery_codes' => null,
        ]);

        $this->recoveryCodes = [];
    }

    /**
     * Save user profile details.
     */
    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        if ($user) {
            $user->update([
                'name' => $this->name,
            ]);
        }
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        return view('livewire.settings.user-profile');
    }
}
