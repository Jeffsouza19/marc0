<?php

declare(strict_types = 1);

namespace App\Livewire\Suppliers;

use App\Models\Address;
use App\Models\Supplier;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class SuppliersManager extends Component
{
    use WithPagination;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $cpf_cnpj = '';

    /** @var array{street: string, number: string, complement: string, neighborhood: string, city: string, state: string, zip_code: string} */
    public array $address = [
        'street'       => '',
        'number'       => '',
        'complement'   => '',
        'neighborhood' => '',
        'city'         => '',
        'state'        => '',
        'zip_code'     => '',
    ];

    public ?int $editingId = null;

    /**
     * Create or update a supplier.
     */
    public function save(): void
    {
        $this->validate([
            'name'                 => ['required', 'string', 'max:255'],
            'phone'                => ['required', 'string', 'max:20'],
            'email'                => ['nullable', 'email', 'max:255'],
            'cpf_cnpj'             => ['required', 'string', 'max:20'],
            'address.street'       => ['', 'string', 'max:255'],
            'address.number'       => ['', 'string', 'max:20'],
            'address.neighborhood' => ['', 'string', 'max:255'],
            'address.city'         => ['', 'string', 'max:255'],
            'address.state'        => ['', 'string', 'max:2'],
            'address.zip_code'     => ['', 'string', 'max:10'],
        ]);

        if ($this->editingId) {
            $supplier = Supplier::findOrFail($this->editingId);
            $supplier->update([
                'name'     => $this->name,
                'phone'    => $this->phone,
                'email'    => $this->email,
                'cpf_cnpj' => $this->cpf_cnpj,
            ]);

            $supplier->addresses()->detach();
        } else {
            $supplier = Supplier::create([
                'name'     => $this->name,
                'phone'    => $this->phone,
                'email'    => $this->email,
                'cpf_cnpj' => $this->cpf_cnpj,
            ]);
        }

        if (! empty($this->address['zip_code'])) {
            $address = Address::create([
                'tenant_id'    => $supplier->tenant_id,
                'street'       => $this->address['street'],
                'neighborhood' => $this->address['neighborhood'],
                'city'         => $this->address['city'],
                'state'        => $this->address['state'],
                'zip_code'     => $this->address['zip_code'],
            ]);

            $supplier->addresses()->attach($address->id, [
                'number'     => $this->address['number'],
                'complement' => $this->address['complement'] !== '' ? $this->address['complement'] : null,
            ]);
        }

        $this->resetForm();
    }

    /**
     * Load a supplier for editing.
     */
    public function edit(int $id): void
    {
        $supplier        = Supplier::with('addresses')->findOrFail($id);
        $this->editingId = $id;
        $this->name      = $supplier->name;
        $this->phone     = $supplier->phone;
        $this->email     = $supplier->email ?? '';
        $this->cpf_cnpj  = $supplier->cpf_cnpj;

        $address = $supplier->addresses->first();

        if ($address instanceof Address) {
            /** @var object{number: string, complement: ?string} $pivot */
            $pivot = $address->pivot;

            $this->address = [
                'street'       => $address->street,
                'number'       => $pivot->number,
                'complement'   => $pivot->complement ?? '',
                'neighborhood' => $address->neighborhood,
                'city'         => $address->city,
                'state'        => $address->state,
                'zip_code'     => $address->zip_code,
            ];
        }
    }

    /**
     * Soft-delete a supplier.
     */
    public function delete(int $id): void
    {
        Supplier::findOrFail($id)->delete();
        $this->resetForm();
    }

    /**
     * Reset the form fields.
     */
    public function resetForm(): void
    {
        $this->name     = '';
        $this->phone    = '';
        $this->email    = '';
        $this->cpf_cnpj = '';
        $this->address  = [
            'street'       => '',
            'number'       => '',
            'complement'   => '',
            'neighborhood' => '',
            'city'         => '',
            'state'        => '',
            'zip_code'     => '',
        ];
        $this->editingId = null;
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.suppliers.suppliers-manager', [
            'suppliers' => Supplier::query()->paginate(10)->onEachSide(1),
        ]);
    }
}
