<?php

declare(strict_types = 1);

namespace App\Livewire\Auth;

use App\Mail\MagicLinkMail;
use App\Models\MagicLoginToken;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;

class MagicLinkRequest extends Component
{
    public string $email = '';

    public bool $sent = false;

    /**
     * Define the validation rules.
     *
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    /**
     * Process the magic link request.
     */
    public function send(): void
    {
        $this->validate();

        // Since the User model has TenantScope, this will only find users in the current tenant
        $user = User::where('email', $this->email)->first();

        if ($user) {
            // 1. Invalidate previous tokens
            MagicLoginToken::where('user_id', $user->id)
                ->whereNull('used_at')
                ->update(['expires_at' => now()]);

            // 2. Generate new token
            $tokenString = Str::random(64);
            MagicLoginToken::create([
                'user_id'    => $user->id,
                'token'      => hash('sha256', $tokenString),
                'expires_at' => now()->addMinutes(15),
            ]);

            // 3. Send the email
            $tenant = $user->tenant;

            if ($tenant) {
                Mail::to($user->email)->send(new MagicLinkMail($tenant, $user, $tokenString));
            }
        }

        // Set sent to true to show success message (always show it to prevent email enumeration)
        $this->sent = true;
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        return view('livewire.auth.magic-link-request');
    }
}
