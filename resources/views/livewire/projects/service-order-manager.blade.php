<div class="p-6">
    <flux:heading size="xl" class="mb-6">Ordens de Serviço</flux:heading>

    <flux:table>
        <flux:table.columns>
            <flux:table.cell>Projeto</flux:table.cell>
            <flux:table.cell>Status</flux:table.cell>
            <flux:table.cell>Técnico</flux:table.cell>
            <flux:table.cell>Agendado para</flux:table.cell>
            <flux:table.cell></flux:table.cell>
        </flux:table.columns>

        @foreach ($serviceOrders as $os)
            <flux:table.row :key="$os->id">
                <flux:table.cell>{{ $os->project->name }}</flux:table.cell>
                <flux:table.cell>
                    <flux:badge :color="$os->status->color ?? 'gray'">{{ $os->status->name }}</flux:badge>
                </flux:table.cell>
                <flux:table.cell>{{ $os->assignedUser->name ?? 'Não atribuído' }}</flux:table.cell>
                <flux:table.cell>{{ $os->scheduled_at ? $os->scheduled_at->format('d/m/Y H:i') : '-' }}</flux:table.cell>
                <flux:table.cell>
                    <flux:button icon="pencil-square" variant="ghost" wire:click="edit({{ $os->id }})" />
                </flux:table.cell>
            </flux:table.row>
        @endforeach
    </flux:table>

    <flux:modal wire:model.self="editingId" name="edit-os">
        <div class="space-y-6">
            <flux:heading size="lg">Editar Ordem de Serviço</flux:heading>

            <flux:field>
                <flux:label>Atribuir Técnico</flux:label>
                <flux:select wire:model="assignedTo" placeholder="Selecione um técnico">
                    <flux:select.option value="">Ninguém</flux:select.option>
                    @foreach ($technicians as $tech)
                        <flux:select.option :value="$tech->id">{{ $tech->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="assignedTo" />
            </flux:field>

            <flux:field>
                <flux:label>Data Agendada</flux:label>
                <flux:input type="datetime-local" wire:model="scheduledAt" />
                <flux:error name="scheduledAt" />
            </flux:field>

            <flux:field>
                <flux:label>Status</flux:label>
                <flux:select wire:model="statusId">
                    @foreach ($statuses as $status)
                        <flux:select.option :value="$status->id">{{ $status->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="statusId" />
            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:button x-on:click="$wire.editingId = null">Cancelar</flux:button>
                <flux:button variant="primary" wire:click="save">Salvar Alterações</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
