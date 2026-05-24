<div>
    <div class="flex justify-between items-end pb-sm border-b border-surface-variant">
        <div>
            <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">CRM</p>
            <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Clientes</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mt-lg">
        {{-- Form --}}
        <div class="lg:col-span-1 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">
                {{ $editingId ? 'Editar Cliente' : 'Novo Cliente' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-md">
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Nome</label>
                    <input wire:model="name" type="text" placeholder="Nome Completo" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface" />
                    @error('name') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-sm">
                    <div>
                        <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Telefone</label>
                        <input wire:model="phone" type="text" placeholder="(11) 99999-9999" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface" />
                        @error('phone') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">CPF ou CNPJ</label>
                        <input wire:model="cpf_cnpj" type="text" placeholder="000.000.000-00" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface" />
                        @error('cpf_cnpj') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">E-mail</label>
                    <input wire:model="email" type="email" placeholder="cliente@email.com" class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface" />
                    @error('email') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div class="border-t border-surface-variant pt-md mt-sm">
                    <div class="flex justify-between items-center mb-md">
                        <h4 class="font-title-sm text-title-sm text-on-surface">Endereços</h4>
                        <button type="button" wire:click="addAddress" class="text-xs bg-secondary text-on-secondary px-sm py-1 rounded">Adicionar</button>
                    </div>

                    @foreach($addresses as $index => $address)
                        <div class="p-sm border border-surface-variant rounded mb-md relative bg-surface-container-low">
                            @if(count($addresses) > 1)
                                <button type="button" wire:click="removeAddress({{ $index }})" class="absolute top-1 right-1 text-error text-xs hover:underline">Remover</button>
                            @endif

                            <div class="grid grid-cols-3 gap-sm mb-sm">
                                <div class="col-span-2">
                                    <label class="text-[10px] uppercase font-bold text-outline">Rua/Logradouro</label>
                                    <input wire:model="addresses.{{ $index }}.street" type="text" class="w-full text-xs border-surface-variant rounded px-1 py-1 bg-surface-container" />
                                </div>
                                <div>
                                    <label class="text-[10px] uppercase font-bold text-outline">Nº</label>
                                    <input wire:model="addresses.{{ $index }}.number" type="text" class="w-full text-xs border-surface-variant rounded px-1 py-1 bg-surface-container" />
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-sm mb-sm">
                                <div>
                                    <label class="text-[10px] uppercase font-bold text-outline">Bairro</label>
                                    <input wire:model="addresses.{{ $index }}.district" type="text" class="w-full text-xs border-surface-variant rounded px-1 py-1 bg-surface-container" />
                                </div>
                                <div>
                                    <label class="text-[10px] uppercase font-bold text-outline">Cidade</label>
                                    <input wire:model="addresses.{{ $index }}.city" type="text" class="w-full text-xs border-surface-variant rounded px-1 py-1 bg-surface-container" />
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-sm">
                                <div>
                                    <label class="text-[10px] uppercase font-bold text-outline">UF</label>
                                    <input wire:model="addresses.{{ $index }}.state" type="text" maxlength="2" class="w-full text-xs border-surface-variant rounded px-1 py-1 bg-surface-container" />
                                </div>
                                <div>
                                    <label class="text-[10px] uppercase font-bold text-outline">CEP</label>
                                    <input wire:model="addresses.{{ $index }}.zip_code" type="text" class="w-full text-xs border-surface-variant rounded px-1 py-1 bg-surface-container" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex gap-sm">
                    <button type="submit" class="flex-1 py-sm bg-primary text-on-primary rounded font-label-md text-label-md hover:opacity-90">
                        {{ $editingId ? 'Atualizar' : 'Criar' }}
                    </button>
                    @if($editingId)
                        <button type="button" wire:click="resetForm" class="py-sm px-md border border-surface-variant rounded font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- List --}}
        <div class="lg:col-span-2 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">Clientes Cadastrados</h3>

            @if($clients->isEmpty())
                <p class="text-outline font-body-md text-body-md">Nenhum cliente cadastrado.</p>
            @else
                <div class="flex flex-col gap-sm">
                    @foreach($clients as $client)
                        <div class="p-sm border border-surface-variant rounded hover:bg-surface-container-low transition-colors">
                            <div class="flex items-center justify-between mb-xs">
                                <p class="font-body-md text-body-md text-on-surface font-bold">{{ $client->name }}</p>
                                <div class="flex gap-sm">
                                    <button wire:click="edit({{ $client->id }})" class="text-primary text-xs hover:underline">Editar</button>
                                    <button wire:click="delete({{ $client->id }})" wire:confirm="Deseja excluir este cliente?" class="text-error text-xs hover:underline">Excluir</button>
                                </div>
                            </div>
                            <p class="text-xs text-outline">{{ $client->phone }} | {{ $client->email }}</p>
                            <p class="text-[10px] text-outline mt-1 italic">
                                {{ $client->addresses->count() }} endereço(s) cadastrado(s)
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
