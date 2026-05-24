<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <div>
            <p class="text-[10px] font-mono font-medium text-slate-400 uppercase tracking-wider mb-1">Operacional</p>
            <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Ordens de Serviço</h2>
        </div>
    </div>

    <div class="glass rounded-2xl overflow-hidden flex flex-col h-fit">
        <div class="px-5 py-4 border-b border-white/10 flex justify-between items-center bg-white/5">
            <h3 class="text-xs font-bold font-mono text-slate-200 tracking-wider uppercase">OS Pendentes e Em Execução</h3>
            <div class="flex gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-indigo-400 animate-pulse"></div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10 font-mono text-[9px] font-bold text-slate-300 uppercase tracking-widest">
                        <th class="px-5 py-3">Projeto</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Técnico</th>
                        <th class="px-5 py-3">Agendado para</th>
                        <th class="px-5 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="font-mono text-[10px] text-slate-300 divide-y divide-white/5">
                    @foreach ($serviceOrders as $os)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="px-5 py-3 font-bold text-white">{{ $os->project->name }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border border-white/10 text-[9px] font-bold uppercase tracking-wider bg-white/5" style="color: {{ $os->status->color ?? '#94a3b8' }}; border-color: {{ ($os->status->color ?? '#94a3b8') . '40' }}">
                                    {{ $os->status->name }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-slate-400">{{ $os->assignedUser->name ?? 'Não atribuído' }}</td>
                            <td class="px-5 py-3">{{ $os->scheduled_at ? $os->scheduled_at->format('d/m/Y H:i') : '-' }}</td>
                            <td class="px-5 py-3 text-right">
                                <button wire:click="edit({{ $os->id }})" class="p-1.5 hover:bg-white/10 hover:text-indigo-400 rounded-lg transition-all text-slate-500">
                                    <i data-lucide="edit-3" class="h-4 w-4"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($serviceOrders->isEmpty())
            <div class="py-12 text-center text-slate-500 font-mono text-xs">
                Nenhuma ordem de serviço encontrada.
            </div>
        @endif
    </div>

    {{-- Modal Customizado Estilo Glass --}}
    @if($editingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
            <div class="glass-heavy w-full max-w-md rounded-2xl overflow-hidden shadow-2xl animate-in fade-in zoom-in duration-200">
                <div class="px-6 py-4 border-b border-white/10 flex justify-between items-center bg-white/5">
                    <h3 class="text-lg font-bold text-white">Editar Ordem de Serviço</h3>
                    <button wire:click="$set('editingId', null)" class="text-slate-400 hover:text-white transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="p-6 flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Atribuir Técnico</label>
                        <select wire:model="assignedTo" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none">
                            <option value="" class="bg-[#111424]">Ninguém</option>
                            @foreach ($technicians as $tech)
                                <option value="{{ $tech->id }}" class="bg-[#111424]">{{ $tech->name }}</option>
                            @endforeach
                        </select>
                        @error('assignedTo') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Data Agendada</label>
                        <input type="datetime-local" wire:model="scheduledAt" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none [color-scheme:dark]" />
                        @error('scheduledAt') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Status</label>
                        <select wire:model="statusId" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}" class="bg-[#111424]">{{ $status->name }}</option>
                            @endforeach
                        </select>
                        @error('statusId') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="px-6 py-4 bg-white/5 border-t border-white/10 flex justify-end gap-3">
                    <button wire:click="$set('editingId', null)" class="px-4 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 transition-all">
                        Cancelar
                    </button>
                    <button wire:click="save" class="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all shadow-lg">
                        Salvar Alterações
                    </button>
                </div>
            </div>
        </div>
    @endif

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
