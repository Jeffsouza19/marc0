<?php

declare(strict_types = 1);

use App\Livewire\Employees\EmployeesManager;
use App\Models\Employee;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->tenant = Tenant::factory()->create();
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);

    // Set tenant context
    app(TenantManager::class)->setTenant($this->tenant);
});

it('can list employees', function (): void {
    Employee::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(EmployeesManager::class)
        ->assertStatus(200)
        ->assertViewHas('employees', function ($employees): bool {
            return count($employees) === 3;
        });
});

it('can create an employee', function (): void {
    $this->actingAs($this->user);

    Livewire::test(EmployeesManager::class)
        ->set('name', 'John Doe')
        ->set('phone', '999999999')
        ->set('email', 'john@example.com')
        ->set('cpf_cnpj', '123.456.789-00')
        ->set('job_title', 'Carpenter')
        ->set('salary', 200000)
        ->set('admission_date', '2024-01-01')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('employees', [
        'name'      => 'John Doe',
        'tenant_id' => $this->tenant->id,
        'salary'    => 200000,
    ]);
});

it('can update an employee', function (): void {
    $employee = Employee::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(EmployeesManager::class)
        ->call('edit', $employee->id)
        ->set('name', 'Jane Doe')
        ->call('save')
        ->assertHasNoErrors();

    expect($employee->refresh()->name)->toBe('Jane Doe');
});

it('can delete an employee', function (): void {
    $employee = Employee::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(EmployeesManager::class)
        ->call('delete', $employee->id);

    $this->assertSoftDeleted('employees', ['id' => $employee->id]);
});

it('can link employee to a user', function (): void {
    $otherUser = User::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(EmployeesManager::class)
        ->set('name', 'Linked Employee')
        ->set('phone', '999999999')
        ->set('cpf_cnpj', '12345678900')
        ->set('job_title', 'Admin')
        ->set('salary', 300000)
        ->set('admission_date', '2024-01-01')
        ->set('user_id', $otherUser->id)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('employees', [
        'name'    => 'Linked Employee',
        'user_id' => $otherUser->id,
    ]);
});
