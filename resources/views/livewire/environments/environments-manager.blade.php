<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <x-page-header label="Cadastros" title="Ambientes"/>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        {{-- Form --}}
        <x-crud-form model-label="Ambiente" :editing-id="$editingId">
            <form wire:submit="save" class="flex flex-col gap-4">
                <x-input label="Slug" name="slug" :value="$slug" :disabled="$editingId" placeholder="Cozinha"/>
                <x-input label="description" name="description" :value="$description" placeholder="Cozinha" />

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
                    ['label' => 'Descrição', 'class' => ''],
                    ['label' => 'Slug', 'class' => ''],
                    ['label' => 'Ações', 'class' => 'text-right']
                ]
            @endphp
            <x-crud-list title="Ambientes Cadastrados" :is-empty="$environments->isEmpty()" empty-message="Nenhum ambiente encontrado." :environments="$environments" :headers="$headers">
            </x-crud-list>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            lucide.createIcons();
        });
        document.addEventListener('livewire:load', () => {
            lucide.createIcons();
        });
        Livewire.hook('message.processed', () => {
            lucide.createIcons();
        });
    </script>
</div>
