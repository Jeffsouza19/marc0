<div class="max-w-6xl mx-auto py-md px-md space-y-lg">
    <!-- Header -->
    <div class="pb-sm border-b border-surface-variant">
        <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">Controle de Acesso</p>
        <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Gerenciamento de Cargos e Permissões</h2>
        <p class="mt-1 font-body-sm text-body-sm text-outline">Defina papéis operacionais e limite o acesso a dados financeiros ou administrativos</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
        <!-- Role Creation Form -->
        <flux:card class="p-md border-surface-variant bg-surface-container-lowest text-on-surface">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-md">
                {{ $editingRoleId ? 'Editar Cargo' : 'Criar Novo Cargo' }}
            </h3>
            
            <form wire:submit="saveRole" class="space-y-md">
                <flux:field>
                    <flux:label class="text-on-surface">Nome do Cargo</flux:label>
                    <flux:input type="text" wire:model="roleName" placeholder="Ex: Designers, Instaladores" required class="border-surface-variant bg-surface-container-lowest text-on-surface" />
                    <flux:error name="roleName" />
                </flux:field>

                <div class="space-y-sm">
                    <flux:label class="text-on-surface">Permissões Associadas</flux:label>
                    <div class="space-y-sm max-h-64 overflow-y-auto border border-surface-variant rounded p-sm bg-surface-container-low custom-scrollbar">
                        @foreach ($systemPermissions as $slug => $label)
                            <label class="flex items-start gap-sm cursor-pointer text-sm">
                                <input type="checkbox" wire:model="selectedPermissions" value="{{ $slug }}" class="mt-0.5 rounded border-surface-variant text-secondary focus:ring-secondary" />
                                <span class="text-on-surface font-medium">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-sm pt-base">
                    <flux:button type="submit" variant="primary" class="flex-1 bg-secondary text-on-secondary hover:opacity-90">
                        {{ $editingRoleId ? 'Atualizar' : 'Salvar Cargo' }}
                    </flux:button>
                    @if ($editingRoleId)
                        <flux:button type="button" wire:click="resetRoleForm" variant="ghost" class="flex-1 border-surface-variant text-on-surface">Cancelar</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <!-- Roles List & User Assignments -->
        <div class="lg:col-span-2 space-y-lg">
            <!-- Existings Roles Card -->
            <flux:card class="p-md border-surface-variant bg-surface-container-lowest text-on-surface">
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-md">Cargos Existentes</h3>
                
                @if ($roles->isEmpty())
                    <p class="font-body-sm text-body-sm text-outline">Nenhum cargo personalizado criado ainda.</p>
                @else
                    <flux:table class="text-on-surface">
                        <flux:table.columns>
                            <flux:table.cell class="text-on-surface font-semibold">Cargo</flux:table.cell>
                            <flux:table.cell class="text-on-surface font-semibold">Permissões</flux:table.cell>
                            <flux:table.cell></flux:table.cell>
                        </flux:table.columns>

                        @foreach ($roles as $role)
                            <flux:table.row :key="$role->id" class="border-b border-surface-variant">
                                <flux:table.cell class="font-semibold text-on-surface">{{ $role->name }}</flux:table.cell>
                                <flux:table.cell class="max-w-xs truncate">
                                    <div class="flex flex-wrap gap-sm">
                                        @foreach ($role->permissions as $perm)
                                            <span class="inline-flex items-center rounded-md bg-secondary-fixed/30 px-1.5 py-0.5 text-xs font-medium text-secondary">
                                                {{ $systemPermissions[$perm->name] ?? $perm->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </flux:table.cell>
                                <flux:table.cell class="flex justify-end gap-sm">
                                    <flux:button type="button" wire:click="editRole({{ $role->id }})" variant="ghost" size="sm" icon="pencil-square" class="text-on-surface" />
                                    <flux:button type="button" wire:click="deleteRole({{ $role->id }})" variant="ghost" size="sm" icon="trash" class="text-error hover:text-red-600" />
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table>
                @endif
            </flux:card>

            <!-- Assign Roles to Users Card -->
            <flux:card class="p-md border-surface-variant bg-surface-container-lowest text-on-surface">
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-md">Vincular Funcionários a Cargos</h3>
                
                @if (session()->has('user_roles_saved'))
                    <div class="bg-secondary-fixed/30 text-secondary p-md rounded-lg text-sm mb-md border border-secondary/20">
                        {{ session('user_roles_saved') }}
                    </div>
                @endif

                <form wire:submit.prevent="saveUserRoles" class="space-y-md">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                        <flux:field>
                            <flux:label class="text-on-surface">Selecionar Funcionário</flux:label>
                            <select wire:model="selectedUserId" wire:change="loadUserRoles" class="w-full rounded-md border-surface-variant bg-surface-container-lowest text-on-surface shadow-sm focus:border-secondary focus:ring-secondary py-sm px-sm">
                                <option value="">-- Escolha um funcionário --</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </flux:field>

                        @if ($selectedUserId)
                            <div class="space-y-sm">
                                <flux:label class="text-on-surface">Cargos do Funcionário</flux:label>
                                <div class="space-y-sm border border-surface-variant rounded p-sm bg-surface-container-low">
                                    @if ($roles->isEmpty())
                                        <p class="font-body-sm text-body-sm text-outline">Crie cargos primeiro para poder vinculá-los.</p>
                                    @else
                                        @foreach ($roles as $role)
                                            <label class="flex items-center gap-sm cursor-pointer text-sm">
                                                <input type="checkbox" wire:model="userRoles" value="{{ $role->name }}" class="rounded border-surface-variant text-secondary focus:ring-secondary" />
                                                <span class="text-on-surface font-medium">{{ $role->name }}</span>
                                            </label>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($selectedUserId)
                        <div class="flex justify-end pt-sm">
                            <flux:button type="submit" variant="primary" class="bg-secondary text-on-secondary hover:opacity-90">Atualizar Cargos</flux:button>
                        </div>
                    @endif
                </form>
            </flux:card>
        </div>
    </div>
</div>
