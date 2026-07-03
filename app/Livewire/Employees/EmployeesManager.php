<?php

declare(strict_types = 1);

namespace App\Livewire\Employees;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeesManager extends Component
{
    use WithPagination;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $cpf_cnpj = '';

    public string $job_title = '';

    public string $salary = '';

    // in cents
    public string $admission_date = '';

    public ?string $dismissal_date = null;

    public ?int $user_id = null;

    public ?int $editingId = null;

    /**
     * Create or update an employee.
     */
    public function save(): void
    {
        $this->validate([
            'name'           => ['required', 'string', 'max:255'],
            'phone'          => ['required', 'string', 'max:20'],
            'email'          => ['nullable', 'email', 'max:255'],
            'cpf_cnpj'       => ['required', 'string', 'max:20'],
            'job_title'      => ['required', 'string', 'max:255'],
            'salary'         => ['required', 'string', 'min:0'],
            'admission_date' => ['required', 'date'],
            'dismissal_date' => ['nullable', 'date'],
            'user_id'        => ['nullable', 'exists:users,id'],
        ]);

        $data = [
            'name'           => $this->name,
            'phone'          => $this->phone,
            'email'          => $this->email,
            'cpf_cnpj'       => $this->cpf_cnpj,
            'job_title'      => $this->job_title,
            'salary'         => (int) str_replace(',', '', $this->salary),
            'admission_date' => $this->admission_date,
            'dismissal_date' => $this->dismissal_date,
            'user_id'        => $this->user_id,
        ];

        if ($this->editingId) {
            $employee = Employee::findOrFail($this->editingId);
            $employee->update($data);
        } else {
            Employee::create($data);
        }

        $this->resetForm();
    }

    /**
     * Load an employee for editing.
     */
    public function edit(int $id): void
    {
        $employee             = Employee::findOrFail($id);
        $this->editingId      = $id;
        $this->name           = $employee->name;
        $this->phone          = $employee->phone;
        $this->email          = $employee->email ?? '';
        $this->cpf_cnpj       = $employee->cpf_cnpj;
        $this->job_title      = $employee->job_title;
        $this->salary         = (string) $employee->salary;
        $this->admission_date = $employee->admission_date->format('Y-m-d');
        $this->dismissal_date = $employee->dismissal_date?->format('Y-m-d');
        $this->user_id        = $employee->user_id;
    }

    /**
     * Soft-delete an employee.
     */
    public function delete(int $id): void
    {
        Employee::findOrFail($id)->delete();
        $this->resetForm();
    }

    /**
     * Reset the form fields.
     */
    public function resetForm(): void
    {
        $this->name           = '';
        $this->phone          = '';
        $this->email          = '';
        $this->cpf_cnpj       = '';
        $this->job_title      = '';
        $this->salary         = '0,00';
        $this->admission_date = '';
        $this->dismissal_date = null;
        $this->user_id        = null;
        $this->editingId      = null;
    }

    /**
     * Render the component.
     */
    public function render(): Factory | View
    {
        return view('livewire.employees.employees-manager', [
            'employees' => Employee::query()->paginate(10)->onEachSide(1),
            'users'     => User::all(), // to link employee to user
        ]);
    }
}
