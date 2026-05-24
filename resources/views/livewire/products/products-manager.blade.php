<div>
    <div class="flex justify-between items-end pb-sm border-b border-surface-variant">
        <div>
            <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">Estoque</p>
            <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Produtos</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mt-lg">
        {{-- Form --}}
        <div class="md:col-span-1 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">
                {{ $editingId ? 'Editar Produto' : 'Novo Produto' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-md">
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Slug</label>
                    <input wire:model="slug" type="text" placeholder="Slug do produto" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary" />
                    @error('slug') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Marca</label>
                    <input wire:model="brand" type="text" placeholder="Marca" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary" />
                    @error('brand') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Preço de compra</label>
                    <input wire:model="purchasePrice" type="number" placeholder="Preço de compra" step="0.01" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary" />
                    @error('purchasePrice') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Preço de venda sugerido</label>
                    <input wire:model="suggestedSalePrice" type="number" placeholder="Preço de venda sugerido" step="0.01" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary" />
                    @error('suggestedSalePrice') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Unidade</label>
                    <select wire:model="measurementUnitId" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary">
                        <option value="">Selecione a unidade</option>
                        @foreach ($measurementUnits as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('measurementUnitId') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Fornecedor</label>
                    <select wire:model="supplierId" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary">
                        <option value="">Selecione o fornecedor</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    @error('supplierId') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Estoque mínimo</label>
                    <input wire:model="minStock" type="number" placeholder="Estoque mínimo" step="0.001" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary" />
                    @error('minStock') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex gap-sm">
                    <button type="submit" class="flex-1 py-sm bg-primary text-on-primary rounded font-label-md text-label-md hover:opacity-90 transition-opacity">
                        {{ $editingId ? 'Atualizar' : 'Criar' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="resetForm" class="py-sm px-md border border-surface-variant rounded font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">Cancelar</button>
                    @endif
                </div>
            </form>
        </div>

        {{-- List --}}
        <div class="md:col-span-2 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">Produtos Cadastrados</h3>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b border-surface-variant">
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Slug</th>
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Marca</th>
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Preço Compra</th>
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Preço Venda</th>
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Fornecedor</th>
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Unidade</th>
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Estoque</th>
                            <th class="text-left py-sm px-xs font-label-md text-label-md text-outline">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="border-b border-surface-variant/50 hover:bg-surface-container-low transition-colors">
                                <td class="py-sm px-xs font-body-md text-body-md text-on-surface">{{ $product->slug }}</td>
                                <td class="py-sm px-xs font-body-md text-body-md text-on-surface">{{ $product->brand }}</td>
                                <td class="py-sm px-xs font-body-md text-body-md text-on-surface">{{ $product->purchase_price }}</td>
                                <td class="py-sm px-xs font-body-md text-body-md text-on-surface">{{ $product->suggested_sale_price }}</td>
                                <td class="py-sm px-xs font-body-md text-body-md text-on-surface">{{ $product->supplier?->name }}</td>
                                <td class="py-sm px-xs font-body-md text-body-md text-on-surface">{{ $product->measurementUnit?->name }}</td>
                                <td class="py-sm px-xs font-body-md text-body-md text-on-surface">{{ $product->current_stock }}</td>
                                <td class="py-sm px-xs">
                                    <div class="flex gap-sm">
                                        <button wire:click="edit({{ $product->id }})" class="text-primary font-label-md text-label-md hover:underline">Editar</button>
                                        <button wire:click="delete({{ $product->id }})" wire:confirm="Deseja excluir este produto?" class="text-error font-label-md text-label-md hover:underline">Excluir</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
