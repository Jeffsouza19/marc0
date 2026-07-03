<?php

declare(strict_types = 1);

namespace App\Livewire\Clients;

use App\Models\Address;
use App\Models\Client;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class ClientsManager extends Component
{
    use WithPagination;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $cpf_cnpj = '';

    /** @var array<int, array{street: string, number: string, complement: string, neighborhood: string, city: string, state: string, zip_code: string}> */
    public array $addresses = [];

    public ?int $editingId = null;

    public function mount(): void
    {
        $this->addAddress();
    }

    public function addAddress(): void
    {
        $this->addresses[] = [
            'street'       => '',
            'number'       => '',
            'complement'   => '',
            'neighborhood' => '',
            'city'         => '',
            'state'        => '',
            'zip_code'     => '',
        ];
    }

    public function removeAddress(int $index): void
    {
        unset($this->addresses[$index]);
        $this->addresses = array_values($this->addresses);
    }

    /**
     * Create or update a client.
     */
    public function save(): void
    {
        $this->validate([
            'name'                     => ['required', 'string', 'max:255'],
            'phone'                    => ['required', 'string', 'max:20'],
            'email'                    => ['nullable', 'email', 'max:255'],
            'cpf_cnpj'                 => ['required', 'string', 'max:20'],
            'addresses.*.street'       => ['nullable', 'string', 'max:255'],
            'addresses.*.number'       => ['nullable', 'string', 'max:20'],
            'addresses.*.neighborhood' => ['nullable', 'string', 'max:255'],
            'addresses.*.city'         => ['nullable', 'string', 'max:255'],
            'addresses.*.state'        => ['nullable', 'string', 'max:2'],
            'addresses.*.zip_code'     => ['nullable', 'string', 'max:10'],
        ]);

        if ($this->editingId) {
            $client = Client::findOrFail($this->editingId);
            $client->update([
                'name'     => $this->name,
                'phone'    => $this->phone,
                'email'    => $this->email,
                'cpf_cnpj' => $this->cpf_cnpj,
            ]);

            // Detach and potentially delete orphaned addresses
            $client->addresses()->detach();
        } else {
            $client = Client::create([
                'name'     => $this->name,
                'phone'    => $this->phone,
                'email'    => $this->email,
                'cpf_cnpj' => $this->cpf_cnpj,
            ]);
        }

        foreach ($this->addresses as $addressData) {
            $address = Address::create([
                'tenant_id'    => $client->tenant_id,
                'street'       => $addressData['street'],
                'neighborhood' => $addressData['neighborhood'],
                'city'         => $addressData['city'],
                'state'        => $addressData['state'],
                'zip_code'     => $addressData['zip_code'],
            ]);

            $client->addresses()->attach($address->id, [
                'number'     => $addressData['number'],
                'complement' => $addressData['complement'] !== '' ? $addressData['complement'] : null,
            ]);
        }

        $this->resetForm();
    }

    /**
     * Load a client for editing.
     */
    public function edit(int $id): void
    {
        $client          = Client::with('addresses')->findOrFail($id);
        $this->editingId = $id;
        $this->name      = $client->name;
        $this->phone     = $client->phone;
        $this->email     = $client->email ?? '';
        $this->cpf_cnpj  = $client->cpf_cnpj;

        /** @var array<int, array{street: string, number: string, complement: string, neighborhood: string, city: string, state: string, zip_code: string}> $addresses */
        $addresses = $client->addresses->map(function (Address $address): array {
            /** @var object{number: string, complement: ?string} $pivot */
            $pivot = $address->pivot;

            return [
                'street'       => $address->street,
                'number'       => $pivot->number,
                'complement'   => $pivot->complement ?? '',
                'neighborhood' => $address->neighborhood,
                'city'         => $address->city,
                'state'        => $address->state,
                'zip_code'     => $address->zip_code,
            ];
        })->toArray();

        $this->addresses = $addresses;

        if ($this->addresses === []) {
            $this->addAddress();
        }
    }

    /**
     * Soft-delete a client.
     */
    public function delete(int $id): void
    {
        Client::findOrFail($id)->delete();
        $this->resetForm();
    }

    /**
     * Reset the form fields.
     */
    public function resetForm(): void
    {
        $this->name      = '';
        $this->phone     = '';
        $this->email     = '';
        $this->cpf_cnpj  = '';
        $this->editingId = null;
        $this->addresses = [];
        $this->addAddress();
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.clients.clients-manager', [
            'clients' => Client::query()->paginate(10)->onEachSide(1),
        ]);
    }
}
