<?php

declare(strict_types = 1);

namespace App\Livewire\Auth;

use Livewire\Component;

class TenantRegistration extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $cnpj = '';

    public string $email = '';

    public string $slug = '';

    /**
     * Define the validation rules.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'cnpj'  => ['required', 'string', function (string $attribute, mixed $value, \Closure $fail): void {
                $valueString = is_string($value) ? $value : '';

                if (! $this->validateCpfCnpj($valueString)) {
                    $fail('O CPF ou CNPJ informado é inválido.');
                }
            }],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'slug'  => ['required', 'string', 'alpha_dash', 'max:255', 'unique:tenants,slug'],
        ];
    }

    /**
     * Validate CPF or CNPJ.
     */
    protected function validateCpfCnpj(string $value): bool
    {
        $c = (string) preg_replace('/\D/', '', $value);

        if (strlen($c) === 11) {
            // Validate CPF
            if (preg_match('/(\d)\1{10}/', $c)) {
                return false;
            }

            for ($t = 9; $t < 11; $t++) {
                for ($d = 0, $m = 0; $m < $t; $m++) {
                    $d += ((int) $c[$m]) * (($t + 1) - $m);
                }

                $d = ((10 * $d) % 11) % 10;

                if (((int) $c[$m]) !== $d) {
                    return false;
                }
            }

            return true;
        }

        if (strlen($c) === 14) {
            // Validate CNPJ
            if (preg_match('/(\d)\1{13}/', $c)) {
                return false;
            }

            $b = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

            for ($i = 0, $n = 0; $i < 12; $i++) {
                $n += ((int) $c[$i]) * $b[$i];
            }

            if (((int) $c[12]) !== ((($n %= 11) < 2) ? 0 : 11 - $n)) {
                return false;
            }

            $b = array_merge([6], $b);

            for ($i = 0, $n = 0; $i < 13; $i++) {
                $n += ((int) $c[$i]) * $b[$i];
            }

            return ((int) $c[13]) === ((($n %= 11) < 2) ? 0 : 11 - $n);
        }

        return false;
    }

    /**
     * Handle the registration form submission.
     */
    public function register(): void
    {
        $this->validate();

        // Store registration details in session for checkout
        session([
            'registration_details' => [
                'name'  => $this->name,
                'phone' => $this->phone,
                'cnpj'  => $this->cnpj,
                'email' => $this->email,
                'slug'  => $this->slug,
            ],
        ]);

        $this->redirectRoute('central.checkout');
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        return view('livewire.auth.register');
    }
}
