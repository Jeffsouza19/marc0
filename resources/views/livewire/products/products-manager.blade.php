<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <x-page-header label="Estoque" title="Produtos" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        <x-crud-form model-label="Produto" :editing-id="$editingId">
            <form wire:submit="save" class="flex flex-col gap-4">
                <x-input label="Nome" name="slug" wire:model="slug" :disabled="$editingId" placeholder="Nome"/>
                <x-input label="Marca" name="brand" wire:model="brand" :disabled="$editingId" placeholder="Marca"/>
                <x-input label="Preço de Compra" name="purchasePrice" wire:model="purchasePrice" :disabled="$editingId" placeholder="Preço de Compra"/>
                <x-input label="Preço de Venda" name="suggestedSalePrice" wire:model="suggestedSalePrice" :disabled="$editingId" placeholder="Preço de Venda"/>
                <x-input label="Estoque Mínimo" name="minStock" wire:model="minStock" :disabled="$editingId" placeholder="Estoque Mínimo"/>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Fornecedor</label>
                    <select wire:model="supplierId" class="dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 rounded-xl px-3 py-2 text-xs text-slate-700 dark:text-white placeholder-slate-400 focus:ring-1 focus:ring-indigo-400 focus:outline-none">
                        <option value="" class="bg-[#111424]">Nenhum</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" class="bg-[#111424]">{{ $supplier->name }} ({{ $supplier->email }})</option>
                        @endforeach
                    </select>
                    @error('supplierId') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Tipo de Unidade</label>
                    <select wire:model="measurementUnitId" class="dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 rounded-xl px-3 py-2 text-xs text-slate-700 dark:text-white placeholder-slate-400 focus:ring-1 focus:ring-indigo-400 focus:outline-none">
                        <option value="" class="bg-[#111424]">Nenhum</option>
                        @foreach($measurementUnits as $each)
                            <option value="{{ $each->id }}" class="bg-[#111424]">{{ $each->name }} ({{ $each->abbreviation }})</option>
                        @endforeach
                    </select>
                    @error('measurementUnitId') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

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
                    ['label' => 'Nome', 'class' => 'px-5 py-3 font-bold text-slate-700 dark:text-white', 'name' => 'slug'],
                    ['label' => 'Marca', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'brand'],
                    ['label' => 'Preço de Compra', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'purchase_price'],
                    ['label' => 'Preço sugerido', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'suggested_sale_price'],
                    ['label' => 'Tipo de Unidade', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'measurement_unit_name'],
                    ['label' => 'Fornecedor', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'supplier_name'],
                    ['label' => 'Estoque mínimo', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'min_stock'],
                    ['label' => 'Ações', 'class' => 'text-right', 'name' => 'action']
                ]
            @endphp
            <x-crud-list title="Produtos Cadastrados" :is-empty="$products->isEmpty()" empty-message="Nenhum ambiente encontrado." :items="$products" :headers="$headers" />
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
