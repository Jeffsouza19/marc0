<?php

declare(strict_types = 1);

namespace App\Livewire\Settings;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleManager extends Component
{
    public string $roleName = '';

    /** @var array<int, string> */
    public array $selectedPermissions = [];

    public ?int $editingRoleId = null;

    // Employee role mapping
    public ?int $selectedUserId = null;

    /** @var array<int, string> */
    public array $userRoles = [];

    /** @var array<string, string> */
    protected array $systemPermissions = [
        'view-crm'          => 'Visualizar CRM',
        'manage-crm'        => 'Gerenciar Leads/WhatsApp',
        'view-inventory'    => 'Visualizar Estoque',
        'manage-inventory'  => 'Gerenciar Entradas/Saídas de Estoque',
        'view-financials'   => 'Visualizar Contas e Caixa',
        'manage-financials' => 'Liquidar Contas/Comissões',
        'view-projects'     => 'Visualizar Projetos',
        'manage-projects'   => 'Criar/Aprovar Versões de Projetos',
    ];

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->ensureSystemPermissionsExist();
    }

    /**
     * Ensure default permissions are seeded in database.
     */
    protected function ensureSystemPermissionsExist(): void
    {
        foreach (array_keys($this->systemPermissions) as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }
    }

    /**
     * Create or update a role.
     */
    public function saveRole(): void
    {
        $this->validate([
            'roleName' => ['required', 'string', 'max:255'],
        ]);

        if ($this->editingRoleId) {
            $role = Role::findOrFail($this->editingRoleId);
            $role->update(['name' => $this->roleName]);
        } else {
            $role = Role::create([
                'name'       => $this->roleName,
                'guard_name' => 'web',
            ]);
        }

        $role->syncPermissions($this->selectedPermissions);

        $this->resetRoleForm();
    }

    /**
     * Edit an existing role.
     */
    public function editRole(int $roleId): void
    {
        $role                = Role::findOrFail($roleId);
        $this->editingRoleId = (int) $role->id;
        $this->roleName      = $role->name;
        /** @var array<int, string> $permissions */
        $permissions               = $role->permissions->pluck('name')->toArray();
        $this->selectedPermissions = $permissions;
    }

    /**
     * Delete a role.
     */
    public function deleteRole(int $roleId): void
    {
        $role = Role::findOrFail($roleId);
        $role->delete();
        $this->resetRoleForm();
    }

    /**
     * Reset the role form.
     */
    public function resetRoleForm(): void
    {
        $this->roleName            = '';
        $this->selectedPermissions = [];
        $this->editingRoleId       = null;
    }

    /**
     * Load roles for the selected user.
     */
    public function loadUserRoles(): void
    {
        if (! $this->selectedUserId) {
            $this->userRoles = [];

            return;
        }

        $user = User::findOrFail($this->selectedUserId);
        /** @var array<int, string> $roles */
        $roles           = $user->roles->pluck('name')->toArray();
        $this->userRoles = $roles;
    }

    /**
     * Save roles assigned to the user.
     */
    public function saveUserRoles(): void
    {
        if (! $this->selectedUserId) {
            return;
        }

        $user = User::findOrFail($this->selectedUserId);
        $user->syncRoles($this->userRoles);

        session()->flash('user_roles_saved', 'Papéis do usuário atualizados com sucesso.');
    }

    /**
     * Render the Livewire component view.
     */
    public function render(): \Illuminate\Contracts\View\Factory | \Illuminate\Contracts\View\View
    {
        $roles = Role::all(); // Automatically scoped to the current tenant team
        $users = User::all(); // Automatically scoped by TenantScope

        return view('livewire.settings.role-manager', [
            'roles'             => $roles,
            'users'             => $users,
            'systemPermissions' => $this->systemPermissions,
        ]);
    }
}
