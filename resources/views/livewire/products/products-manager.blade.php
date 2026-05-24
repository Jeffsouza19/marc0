<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <div>
            <p class="text-[10px] font-mono font-medium text-slate-400 uppercase tracking-wider mb-1">Estoque</p>
            <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Produtos</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        {{-- Form --}}
        <div class="md:col-span-4 glass-heavy rounded-2xl p-6 h-fit sticky top-24">
            <h3 class="text-lg font-bold text-white mb-6">
                {{ $editingId ? 'Editar Produto' : 'Novo Produto' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-4">
                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Slug</label>
                    <input wire:model="slug" type="text" placeholder="Slug do produto" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('slug') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Marca</label>
                    <input wire:model="brand" type="text" placeholder="Marca" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('brand') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">P. Compra</label>
                        <input wire:model="purchasePrice" type="number" step="0.01" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                        @error('purchasePrice') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">P. Venda</label>
                        <input wire:model="suggestedSalePrice" type="number" step="0.01" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                        @error('suggestedSalePrice') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Unidade</label>
                    <select wire:model="measurementUnitId" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none">
                        <option value="" class="bg-[#111424]">Selecione a unidade</option>
                        @foreach ($measurementUnits as $unit)
                            <option value="{{ $unit->id }}" class="bg-[#111424]">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('measurementUnitId') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Fornecedor</label>
                    <select wire:model="supplierId" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none">
                        <option value="" class="bg-[#111424]">Selecione o fornecedor</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" class="bg-[#111424]">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    @error('supplierId') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Estoque Mínimo</label>
                    <input wire:model="minStock" type="number" step="0.001" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('minStock') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-2 pt-2 border-t border-white/10 mt-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg">
                        {{ $editingId ? 'Atualizar' : 'Criar' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="resetForm" class="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer">Cancelar</button>
                    @endif
                </div>
            </form>
        </div>

        {{-- List --}}
        <div class="md:col-span-8 glass rounded-2xl overflow-hidden flex flex-col h-fit">
            <div class="px-5 py-4 border-b border-white/10 flex justify-between items-center bg-white/5">
                <h3 class="text-xs font-bold font-mono text-slate-200 tracking-wider uppercase">Produtos Cadastrados</h3>
                <div class="flex gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/5 border-b border-white/10 font-mono text-[9px] font-bold text-slate-300 uppercase tracking-widest">
                            <th class="px-5 py-3">Slug</th>
                            <th class="px-5 py-3">Marca</th>
                            <th class="px-5 py-3">P. Compra</th>
                            <th class="px-5 py-3">P. Venda</th>
                            <th class="px-5 py-3">Fornecedor</th>
                            <th class="px-5 py-3">Estoque</th>
                            <th class="px-5 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="font-mono text-[10px] text-slate-300 divide-y divide-white/5">
                        @foreach ($products as $product)
                            <tr class="hover:bg-white/5 transition-colors group">
                                <td class="px-5 py-3 font-bold text-white">{{ $product->slug }}</td>
                                <td class="px-5 py-3">{{ $product->brand }}</td>
                                <td class="px-5 py-3">${{ number_format($product->purchase_price, 2) }}</td>
                                <td class="px-5 py-3 text-emerald-400 font-bold">${{ number_format($product->suggested_sale_price, 2) }}</td>
                                <td class="px-5 py-3 text-slate-400">{{ $product->supplier?->name ?? 'N/A' }}</td>
                                <td class="px-5 py-3">
                                    <span class="{{ $product->current_stock <= $product->min_stock ? 'text-rose-400 font-bold' : 'text-slate-300' }}">
                                        {{ $product->current_stock }} {{ $product->measurementUnit?->name }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button wire:click="edit({{ $product->id }})" class="p-1 hover:bg-white/10 hover:text-indigo-400 rounded transition-all text-slate-500">
                                            <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                                        </button>
                                        <button wire:click="delete({{ $product->id }})" wire:confirm="Deseja excluir este produto?" class="p-1 hover:bg-white/10 hover:text-rose-400 rounded transition-all text-slate-500">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($products->isEmpty())
                <div class="py-12 text-center text-slate-500 font-mono text-xs">
                    Nenhum produto encontrado.
                </div>
            @endif
        </div>
    </div>
    
    <script>
        document.addEventListener('livewire:navigated', () => {
            lucide.createIcons();
        });
        document.addEventListener('livewire:load', () => {
            lucide.createIcons();
        });
        // Hook into Livewire message processing to re-initialize icons after DOM updates
        Livewire.hook('message.processed', (message, component) => {
            lucide.createIcons();
        });
    </script>
</div>
