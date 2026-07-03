<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <x-page-header label="Gerenciamento de Clientes" title="Clientes"/>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        {{-- Form --}}
        <x-crud-form model-label="Cliente" :editing-id="$editingId">
            <form wire:submit="save" class="flex flex-col gap-4">
                <x-input label="Nome" name="slug" wire:model="name" :disabled="$editingId" placeholder="Nome"/>
                <x-input label="Telefone" name="phone" wire:model="phone" :disabled="$editingId" placeholder="Telefone"/>
                <x-input label="Email" name="email" wire:model="email" placeholder="Email" />
                <x-input label="Documento" name="cpf_cnpj" wire:model="cpf_cnpj" placeholder="Documento" />

                <div class="flex gap-2 pt-2 border-t border-white/10 mt-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-linear-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg">
                        {{ $editingId ? 'Atualizar' : 'Criar' }}
                    </button>
                    @if ($editingId)
                        <button type="button"
                                wire:click="resetForm"
                                class="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </x-crud-form>

        {{-- List --}}
        <div class="md:col-span-8">
            @php
                $headers = [
                    ['label' => 'Nome', 'class' => 'px-5 py-3 font-bold text-slate-700 dark:text-white', 'name' => 'name'],
                    ['label' => 'Contato', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'phone'],
                    ['label' => 'Email', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'email'],
                    ['label' => 'Documento', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'cpf_cnpj'],
                    ['label' => 'Ações', 'class' => 'text-right', 'name' => 'action']
                ]
            @endphp
            <x-crud-list title="Clientes Cadastrados" :is-empty="$clients->isEmpty()" empty-message="Nenhum ambiente encontrado." :items="$clients" :headers="$headers" />
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            lucide.createIcons();
        });
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', () => {
                lucide.createIcons();
            });
        });
    </script>
</div>
