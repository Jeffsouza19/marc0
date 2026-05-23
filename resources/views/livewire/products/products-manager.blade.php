<div>
    <form wire:submit="save">
        <div>
            <input type="text" wire:model="slug" placeholder="Slug do produto" />
            @error('slug') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <input type="text" wire:model="brand" placeholder="Marca" />
            @error('brand') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <input type="number" wire:model="purchasePrice" placeholder="Preço de compra" step="0.01" />
            @error('purchasePrice') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <input type="number" wire:model="suggestedSalePrice" placeholder="Preço de venda sugerido" step="0.01" />
            @error('suggestedSalePrice') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <select wire:model="measurementUnitId">
                <option value="">Selecione a unidade</option>
                @foreach ($measurementUnits as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                @endforeach
            </select>
            @error('measurementUnitId') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <select wire:model="supplierId">
                <option value="">Selecione o fornecedor</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
            @error('supplierId') <span>{{ $message }}</span> @enderror
        </div>
        <div>
            <input type="number" wire:model="minStock" placeholder="Estoque mínimo" step="0.001" />
            @error('minStock') <span>{{ $message }}</span> @enderror
        </div>
        <button type="submit">
            {{ $editingId ? 'Atualizar' : 'Criar' }}
        </button>
        @if ($editingId)
            <button type="button" wire:click="resetForm">Cancelar</button>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Slug</th>
                <th>Marca</th>
                <th>Preço Compra</th>
                <th>Preço Venda</th>
                <th>Fornecedor</th>
                <th>Unidade</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->slug }}</td>
                    <td>{{ $product->brand }}</td>
                    <td>{{ $product->purchase_price }}</td>
                    <td>{{ $product->suggested_sale_price }}</td>
                    <td>{{ $product->supplier?->name }}</td>
                    <td>{{ $product->measurementUnit?->name }}</td>
                    <td>{{ $product->current_stock }}</td>
                    <td>
                        <button wire:click="edit({{ $product->id }})">Editar</button>
                        <button wire:click="delete({{ $product->id }})">Excluir</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
