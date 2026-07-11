<?php

declare(strict_types = 1);

namespace App\Livewire\Auth;

use App\Models\User;
use App\Support\TenantManager;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /**
     * Define the validation rules.
     *
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Process the login request.
     */
    public function authenticate(): void
    {
        $this->validate();

        $user = User::where('email', $this->email)->first();

        if ($user && \Illuminate\Support\Facades\Hash::check($this->password, $user->password)) {
            /** @var TenantManager $tenantManager */
            $tenantManager = app(TenantManager::class);
            $tenant        = $tenantManager->getTenant();
            $tenantSlug    = $tenant ? $tenant->slug : (string) request()->route('tenant');

            if ($user->two_factor_secret && $user->two_factor_confirmed_at) {
                session(['auth.2fa.user_id' => $user->id]);
                $this->redirect(route('tenant.login.2fa', ['tenant' => $tenantSlug]));

                return;
            }

            Auth::login($user, $this->remember);
            session()->regenerate();

            $this->redirectIntended(route('tenant.dashboard', ['tenant' => $tenantSlug]));

            return;
        }

        $this->addError('email', 'As credenciais fornecidas estão incorretas.');
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        return view('livewire.auth.login');
    }
}
