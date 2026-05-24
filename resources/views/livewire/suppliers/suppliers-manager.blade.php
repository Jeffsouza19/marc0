<div>
    <div class="flex justify-between items-end pb-sm border-b border-surface-variant">
        <div>
            <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">Cadastros</p>
            <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Fornecedores</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mt-lg">
        {{-- Form --}}
        <div class="md:col-span-1 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">
                {{ $editingId ? 'Editar Fornecedor' : 'Novo Fornecedor' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-md">
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Nome</label>
                    <input
                        wire:model="name"
                        type="text"
                        placeholder="Nome do Fornecedor"
                        class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary"
                    />
                    @error('name') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Telefone</label>
                    <input
                        wire:model="phone"
                        type="text"
                        placeholder="(11) 99999-9999"
                        class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary"
                    />
                    @error('phone') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">E-mail</label>
                    <input
                        wire:model="email"
                        type="email"
                        placeholder="contato@fornecedor.com"
                        class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary"
                    />
                    @error('email') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">CPF ou CNPJ</label>
                    <input
                        wire:model="cpf_cnpj"
                        type="text"
                        placeholder="00.000.000/0001-00"
                        class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary"
                    />
                    @error('cpf_cnpj') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-sm">
                    <button type="submit" class="flex-1 py-sm bg-primary text-on-primary rounded font-label-md text-label-md hover:opacity-90 transition-opacity">
                        {{ $editingId ? 'Atualizar' : 'Criar' }}
                    </button>
                    @if($editingId)
                        <button type="button" wire:click="resetForm" class="py-sm px-md border border-surface-variant rounded font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- List --}}
        <div class="md:col-span-2 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">Fornecedores Cadastrados</h3>

            @if($suppliers->isEmpty())
                <p class="text-outline font-body-md text-body-md">Nenhum fornecedor cadastrado.</p>
            @else
                <div class="flex flex-col gap-sm">
                    @foreach($suppliers as $supplier)
                        <div class="flex items-center justify-between p-sm border border-surface-variant rounded hover:bg-surface-container-low transition-colors">
                            <div>
                                <p class="font-body-md text-body-md text-on-surface">{{ $supplier->name }}</p>
                                <p class="font-label-sm text-label-sm text-outline">{{ $supplier->phone }} | {{ $supplier->email }}</p>
                            </div>
                            <div class="flex gap-sm">
                                <button wire:click="edit({{ $supplier->id }})" class="text-primary font-label-md text-label-md hover:underline">Editar</button>
                                <button wire:click="delete({{ $supplier->id }})" wire:confirm="Deseja excluir este fornecedor?" class="text-error font-label-md text-label-md hover:underline">Excluir</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
