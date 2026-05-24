<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <div>
            <p class="text-[10px] font-mono font-medium text-slate-400 uppercase tracking-wider mb-1">Cadastros</p>
            <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Funcionários</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        {{-- Form --}}
        <div class="md:col-span-4 glass-heavy rounded-2xl p-6 h-fit sticky top-24">
            <h3 class="text-lg font-bold text-white mb-6">
                {{ $editingId ? 'Editar Funcionário' : 'Novo Funcionário' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-4">
                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Nome</label>
                    <input wire:model="name" type="text" placeholder="Nome do Funcionário" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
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
                    <input wire:model="email" type="email" placeholder="email@funcionario.com" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('email') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Cargo</label>
                    <input wire:model="job_title" type="text" placeholder="Ex: Marceneiro" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('job_title') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Salário (em centavos)</label>
                    <input wire:model="salary" type="number" placeholder="250000" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                    @error('salary') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Admissão</label>
                        <input wire:model="admission_date" type="date" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white [color-scheme:dark] focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                        @error('admission_date') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Demissão</label>
                        <input wire:model="dismissal_date" type="date" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white [color-scheme:dark] focus:ring-1 focus:ring-indigo-400 focus:outline-none" />
                        @error('dismissal_date') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Usuário Associado</label>
                    <select wire:model="user_id" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none">
                        <option value="" class="bg-[#111424]">Nenhum</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" class="bg-[#111424]">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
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
                <h3 class="text-xs font-bold font-mono text-slate-200 tracking-wider uppercase">Funcionários Cadastrados</h3>
                <div class="flex gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/5 border-b border-white/10 font-mono text-[9px] font-bold text-slate-300 uppercase tracking-widest">
                            <th class="px-5 py-3">Funcionário</th>
                            <th class="px-5 py-3">Cargo</th>
                            <th class="px-5 py-3">Contato</th>
                            <th class="px-5 py-3">Admissão</th>
                            <th class="px-5 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="font-mono text-[10px] text-slate-300 divide-y divide-white/5">
                        @foreach ($employees as $employee)
                            <tr class="hover:bg-white/5 transition-colors group">
                                <td class="px-5 py-3">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-white">{{ $employee->name }}</span>
                                        @if($employee->user)
                                            <span class="text-[9px] text-indigo-400">@ {{ $employee->user->name }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3">{{ $employee->job_title }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-col">
                                        <span>{{ $employee->phone }}</span>
                                        <span class="text-slate-500 text-[9px]">{{ $employee->email }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-slate-400">{{ $employee->admission_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button wire:click="edit({{ $employee->id }})" class="p-1 hover:bg-white/10 hover:text-indigo-400 rounded transition-all text-slate-500">
                                            <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                                        </button>
                                        <button wire:click="delete({{ $employee->id }})" wire:confirm="Deseja excluir este funcionário?" class="p-1 hover:bg-white/10 hover:text-rose-400 rounded transition-all text-slate-500">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($employees->isEmpty())
                <div class="py-12 text-center text-slate-500 font-mono text-xs">
                    Nenhum funcionário encontrado.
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
