<div class="max-w-6xl mx-auto py-10 px-4 sm:px-6 lg:px-8 space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Gerenciamento de Cargos e Permissões</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Defina papéis operacionais e limite o acesso a dados financeiros ou administrativos</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Role Creation Form -->
        <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-6">
                {{ $editingRoleId ? 'Editar Cargo' : 'Criar Novo Cargo' }}
            </h3>
            
            <form wire:submit="saveRole" class="space-y-6">
                <flux:field>
                    <flux:label>Nome do Cargo</flux:label>
                    <flux:input type="text" wire:model="roleName" placeholder="Ex: Designers, Instaladores" required />
                    <flux:error name="roleName" />
                </flux:field>

                <div class="space-y-3">
                    <flux:label>Permissões Associadas</flux:label>
                    <div class="space-y-2 max-h-64 overflow-y-auto border border-zinc-100 dark:border-zinc-800 rounded p-3">
                        @foreach ($systemPermissions as $slug => $label)
                            <label class="flex items-start gap-3 cursor-pointer text-sm">
                                <input type="checkbox" wire:model="selectedPermissions" value="{{ $slug }}" class="mt-0.5 rounded border-zinc-300 text-indigo-600 focus:ring-indigo-500" />
                                <span class="text-zinc-700 dark:text-zinc-300 font-medium">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <flux:button type="submit" variant="primary" class="flex-1">
                        {{ $editingRoleId ? 'Atualizar' : 'Salvar Cargo' }}
                    </flux:button>
                    @if ($editingRoleId)
                        <flux:button type="button" wire:click="resetRoleForm" variant="ghost" class="flex-1">Cancelar</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <!-- Roles List -->
        <div class="lg:col-span-2 space-y-8">
            <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-6">Cargos Existentes</h3>
                
                @if ($roles->isEmpty())
                    <p class="text-sm text-zinc-500">Nenhum cargo personalizado criado ainda.</p>
                @else
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.cell>Cargo</flux:table.cell>
                            <flux:table.cell>Permissões</flux:table.cell>
                            <flux:table.cell></flux:table.cell>
                        </flux:table.columns>

                        @foreach ($roles as $role)
                            <flux:table.row :key="$role->id">
                                <flux:table.cell class="font-semibold">{{ $role->name }}</flux:table.cell>
                                <flux:table.cell class="max-w-xs truncate">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($role->permissions as $perm)
                                            <span class="inline-flex items-center rounded-md bg-indigo-50 px-1.5 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-950/30 dark:text-indigo-400">
                                                {{ $systemPermissions[$perm->name] ?? $perm->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </flux:table.cell>
                                <flux:table.cell class="flex justify-end gap-2">
                                    <flux:button type="button" wire:click="editRole({{ $role->id }})" variant="ghost" size="sm" icon="pencil-square" />
                                    <flux:button type="button" wire:click="deleteRole({{ $role->id }})" variant="ghost" size="sm" icon="trash" class="text-red-500 hover:text-red-600" />
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table>
                @endif
            </flux:card>

            <!-- Assign Roles to Users -->
            <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Vincular Funcionários a Cargos</h3>
                
                @if (session()->has('user_roles_saved'))
                    <div class="bg-green-50 dark:bg-green-950/20 text-green-800 dark:text-green-300 p-4 rounded-lg text-sm mb-6">
                        {{ session('user_roles_saved') }}
                    </div>
                @endif

                <form wire:submit.prevent="saveUserRoles" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <flux:field>
                            <flux:label>Selecionar Funcionário</flux:label>
                            <select wire:model="selectedUserId" wire:change="loadUserRoles" class="w-full rounded-md border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-850 text-zinc-900 dark:text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Escolha um funcionário --</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </flux:field>

                        @if ($selectedUserId)
                            <div class="space-y-3">
                                <flux:label>Cargos do Funcionário</flux:label>
                                <div class="space-y-2 border border-zinc-100 dark:border-zinc-800 rounded p-3">
                                    @if ($roles->isEmpty())
                                        <p class="text-xs text-zinc-500">Crie cargos primeiro para poder vinculá-los.</p>
                                    @else
                                        @foreach ($roles as $role)
                                            <label class="flex items-center gap-3 cursor-pointer text-sm">
                                                <input type="checkbox" wire:model="userRoles" value="{{ $role->name }}" class="rounded border-zinc-300 text-indigo-600 focus:ring-indigo-500" />
                                                <span class="text-zinc-700 dark:text-zinc-300 font-medium">{{ $role->name }}</span>
                                            </label>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($selectedUserId)
                        <div class="flex justify-end">
                            <flux:button type="submit" variant="primary">Atualizar Cargos</flux:button>
                        </div>
                    @endif
                </form>
            </flux:card>
        </div>
    </div>
</div>
