<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <div>
            <p class="text-[10px] font-mono font-medium text-slate-400 uppercase tracking-wider mb-1">CRM</p>
            <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Clientes</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        {{-- Form --}}
        <div class="md:col-span-4 glass-heavy rounded-2xl p-6 h-fit sticky top-24">
            <h3 class="text-lg font-bold text-white mb-6">
                {{ $editingId ? 'Editar Cliente' : 'Novo Cliente' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-4">
                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Nome</label>
                    <input wire:model="name" type="text" placeholder="Nome Completo" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('name') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Telefone</label>
                        <input wire:model="phone" type="text" placeholder="(11) 99999-9999" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                        @error('phone') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">CPF ou CNPJ</label>
                        <input wire:model="cpf_cnpj" type="text" placeholder="000.000.000-00" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                        @error('cpf_cnpj') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">E-mail</label>
                    <input wire:model="email" type="email" placeholder="cliente@email.com" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('email') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="border-t border-white/10 pt-4 mt-2">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xs font-bold font-mono text-slate-200 tracking-wider uppercase">Endereços</h4>
                        <button type="button" wire:click="addAddress" class="flex items-center gap-1.5 px-3 py-1 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-[10px] font-mono font-bold text-indigo-400 transition-all cursor-pointer">
                            <i data-lucide="plus" class="w-3 h-3"></i>
                            Adicionar
                        </button>
                    </div>

                    <div class="flex flex-col gap-3">
                        @foreach($addresses as $index => $address)
                            <div class="p-4 glass rounded-xl relative border border-white/5 group">
                                @if(count($addresses) > 1)
                                    <button type="button" wire:click="removeAddress({{ $index }})" class="absolute top-2 right-2 p-1 hover:bg-rose-400/10 hover:text-rose-400 rounded transition-all text-slate-500 opacity-0 group-hover:opacity-100">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                @endif

                                <div class="grid grid-cols-12 gap-3 mb-3">
                                    <div class="col-span-8 flex flex-col gap-1">
                                        <label class="font-mono text-[9px] font-semibold text-slate-500 uppercase">Rua/Logradouro</label>
                                        <input wire:model="addresses.{{ $index }}.street" type="text" class="bg-white/5 border border-white/10 rounded-lg px-2 py-1.5 text-[10px] text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                                    </div>
                                    <div class="col-span-4 flex flex-col gap-1">
                                        <label class="font-mono text-[9px] font-semibold text-slate-500 uppercase">Nº</label>
                                        <input wire:model="addresses.{{ $index }}.number" type="text" class="bg-white/5 border border-white/10 rounded-lg px-2 py-1.5 text-[10px] text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div class="flex flex-col gap-1">
                                        <label class="font-mono text-[9px] font-semibold text-slate-500 uppercase">Bairro</label>
                                        <input wire:model="addresses.{{ $index }}.district" type="text" class="bg-white/5 border border-white/10 rounded-lg px-2 py-1.5 text-[10px] text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <label class="font-mono text-[9px] font-semibold text-slate-500 uppercase">Cidade</label>
                                        <input wire:model="addresses.{{ $index }}.city" type="text" class="bg-white/5 border border-white/10 rounded-lg px-2 py-1.5 text-[10px] text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="flex flex-col gap-1">
                                        <label class="font-mono text-[9px] font-semibold text-slate-500 uppercase">UF</label>
                                        <input wire:model="addresses.{{ $index }}.state" type="text" maxlength="2" class="bg-white/5 border border-white/10 rounded-lg px-2 py-1.5 text-[10px] text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none uppercase" />
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <label class="font-mono text-[9px] font-semibold text-slate-500 uppercase">CEP</label>
                                        <input wire:model="addresses.{{ $index }}.zip_code" type="text" class="bg-white/5 border border-white/10 rounded-lg px-2 py-1.5 text-[10px] text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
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
                <h3 class="text-xs font-bold font-mono text-slate-200 tracking-wider uppercase">Clientes Cadastrados</h3>
                <div class="flex gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-indigo-400 animate-pulse"></div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/5 border-b border-white/10 font-mono text-[9px] font-bold text-slate-300 uppercase tracking-widest">
                            <th class="px-5 py-3">Nome</th>
                            <th class="px-5 py-3">Contato</th>
                            <th class="px-5 py-3">Documento</th>
                            <th class="px-5 py-3">Endereços</th>
                            <th class="px-5 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="font-mono text-[10px] text-slate-300 divide-y divide-white/5">
                        @foreach ($clients as $client)
                            <tr class="hover:bg-white/5 transition-colors group">
                                <td class="px-5 py-3 font-bold text-white">{{ $client->name }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-col">
                                        <span>{{ $client->phone }}</span>
                                        <span class="text-slate-500 text-[9px]">{{ $client->email }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-slate-400">{{ $client->cpf_cnpj }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-white/5 border border-white/10 text-[9px] font-medium text-slate-400">
                                        {{ $client->addresses->count() }} endereço(s)
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button wire:click="edit({{ $client->id }})" class="p-1 hover:bg-white/10 hover:text-indigo-400 rounded transition-all text-slate-500">
                                            <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                                        </button>
                                        <button wire:click="delete({{ $client->id }})" wire:confirm="Deseja excluir este cliente?" class="p-1 hover:bg-white/10 hover:text-rose-400 rounded transition-all text-slate-500">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($clients->isEmpty())
                <div class="py-12 text-center text-slate-500 font-mono text-xs">
                    Nenhum cliente encontrado.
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
        Livewire.hook('message.processed', (message, component) => {
            lucide.createIcons();
        });
    </script>
</div>
