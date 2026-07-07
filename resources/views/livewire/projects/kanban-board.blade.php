<div class="flex flex-col gap-5 w-full h-full animate-fade-in">
    <div class="flex justify-between items-center pb-4 border-b border-white/10">
        <x-page-header title="Kanban de Projetos" label="Gerencie fluxos de trabalho em todos os estágios de fabricação e revisão." />
        <button wire:click="$set('showCreateModal', true)" class="bg-linear-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white px-4 py-2.5 rounded-xl font-mono text-xs font-bold flex items-center gap-1.5 transition-all shadow-lg border border-white/15 cursor-pointer">
            <i data-lucide="plus" class="h-4 w-4 text-white"></i>
            <span>Novo Projeto</span>
        </button>
    </div>

    <div class="flex-1 overflow-x-auto min-h-125 py-1 pb-4">
        <div class="flex gap-4 h-full min-w-300">
            @foreach ($stages as $stage)
                <div class="w-80 flex flex-col bg-slate-950/20 backdrop-blur-xl rounded-2xl border border-white/5 shrink-0">
                    <!-- Column Banner -->
                    <div class="p-3.5 bg-white/5 border-b border-white/10 rounded-t-2xl flex justify-between items-center shrink-0">
                        <span class="text-xs font-bold font-mono text-slate-200 tracking-wide uppercase">
                            {{ $stage->name }}
                        </span>
                        <span class="text-[10px] font-mono font-bold bg-white/10 text-slate-300 border border-white/5 px-2 py-0.5 rounded-full">
                            {{ $projects->where('kanban_stage_id', $stage->id)->count() }}
                        </span>
                    </div>

                    <!-- Column Stage Body Cards -->
                    <div class="grow p-2.5 flex flex-col gap-2.5 overflow-y-auto max-h-150 custom-scrollbar"
                         wire:key="stage-{{ $stage->id }}"
                         data-stage-id="{{ $stage->id }}"
                         x-data="{
                            initSortable() {
                                if (typeof Sortable === 'undefined') {
                                    setTimeout(() => this.initSortable(), 100);
                                    return;
                                }
                                new Sortable($el, {
                                    group: 'stages',
                                    animation: 150,
                                    onEnd: (evt) => {
                                        let projectId = evt.item.dataset.id;
                                        let toStageId = evt.to.dataset.stageId;
                                        let itemIds = Array.from(evt.to.children)
                                            .map(child => child.dataset.id)
                                            .filter(id => id !== undefined);

                                        $wire.updateProjectOrder(projectId, toStageId, itemIds);
                                    }
                                });
                            }
                         }"
                         x-init="initSortable()"
                    >
                        @foreach ($projects->where('kanban_stage_id', $stage->id) as $project)
                            @php
                                $isApproved = $stage->name === 'Aprovado';
                                $version = $project->versions->max('version_number') ?? 1;
                            @endphp
                            <div
                                data-id="{{ $project->id }}"
                                wire:key="project-{{ $project->id }}"
                                class="glass glass-interactive text-left p-4 rounded-xl flex flex-col cursor-pointer transition-all relative group {{ $isApproved ? 'opacity-70' : '' }}"
                            >
                                <!-- Card Top Row -->
                                <div class="flex justify-between items-start mb-2.5">
                                    <span class="font-mono text-[9px] font-bold text-slate-400">
                                        PRJ-{{ $project->id }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[9px] font-mono font-bold px-1.5 py-0.5 rounded leading-none {{ $isApproved ? 'bg-white/10 text-slate-400' : 'bg-indigo-500/20 text-indigo-200 border border-indigo-500/30' }}">
                                            v{{ $version }}
                                        </span>

                                        <flux:dropdown>
                                            <button class="p-1 hover:bg-white/10 rounded text-slate-400 transition-colors">
                                                <i data-lucide="more-vertical" class="h-3 w-3"></i>
                                            </button>
                                            <flux:menu>
                                                @foreach ($stages as $targetStage)
                                                    @if ($targetStage->id !== $stage->id)
                                                        <flux:menu.item wire:click="moveProject({{ $project->id }}, {{ $targetStage->id }})">
                                                            Mover para {{ $targetStage->name }}
                                                        </flux:menu.item>
                                                    @endif
                                                @endforeach
                                            </flux:menu>
                                        </flux:dropdown>
                                    </div>
                                </div>

                                <h4 class="text-xs font-bold text-white leading-snug tracking-tight truncate {{ $isApproved ? 'line-through text-slate-400' : '' }}">
                                    {{ $project->name }}
                                </h4>
                                <p class="text-[10px] text-slate-400 truncate mb-4">{{ $project->client_name }}</p>

                                <!-- Progress bar (dummy logic for visual) -->
                                <div class="w-full bg-white/5 border border-white/5 h-1.5 rounded-full mb-3.5 relative overflow-hidden">
                                    <div class="bg-gradient-to-r from-indigo-500 to-cyan-400 h-1.5 rounded-full"
                                         style="width: {{ $isApproved ? 100 : 35 }}%">
                                    </div>
                                </div>

                                <div class="flex justify-between items-center mt-auto">
                                    <div class="flex items-center gap-1 text-[10px] font-mono text-slate-400">
                                        @if($isApproved)
                                            <i data-lucide="check-circle" class="h-3 w-3 text-emerald-400"></i>
                                            <span class="text-emerald-400 font-bold">Concluído</span>
                                        @else
                                            <i data-lucide="clock" class="h-3 w-3 text-slate-400"></i>
                                            <span>Prazo: 5 dias</span>
                                        @endif
                                    </div>

                                    <div class="w-5.5 h-5.5 rounded-full bg-white/5 border border-white/15 flex items-center justify-center text-[8px] font-bold text-slate-300">
                                        {{ substr($project->name, 0, 1) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if($projects->where('kanban_stage_id', $stage->id)->isEmpty())
                            <div class="flex-grow py-12 flex flex-col items-center justify-center text-center opacity-30">
                                <i data-lucide="check-circle-2" class="h-6 w-6 text-slate-400 mb-1"></i>
                                <p class="text-[10px] font-mono">Coluna Vazia</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <flux:modal wire:model.self="showApprovalModal" name="approve-project" class="glass-heavy border border-white/12 rounded-2xl p-6 shadow-2xl animate-scale-up">
        <div class="space-y-6">
            <div>
                <h3 class="text-lg font-bold text-white">Confirmar Aprovação</h3>
                <p class="text-sm text-slate-400 mt-2">Deseja aprovar este projeto e gerar a venda?</p>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-white/10">
                <button x-on:click="$wire.showApprovalModal = false" class="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer">
                    Cancelar
                </button>
                <button wire:click="confirmApproval" class="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg">
                    Aprovar e Finalizar Venda
                </button>
            </div>
        </div>
    </flux:modal>

    <flux:modal wire:model.self="showCreateModal" name="create-project" class="glass-heavy border border-white/12 rounded-2xl p-6 shadow-2xl animate-scale-up w-full">
        <form wire:submit="createProject" class="space-y-6">
            <div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-1">Novo Projeto</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Preencha os dados para iniciar o projeto.</p>
            </div>

            <div class="space-y-4">
                <x-input wire:model="newProjectName" label="Nome do Projeto" placeholder="Ex: Cozinha Planejada" />
                <x-input wire:model="newProjectName" label="Nome do Projeto" placeholder="Ex: Cozinha Planejada" />
                <x-input wire:model="newProjectClientName" label="Nome do Cliente" placeholder="Ex: João Silva" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input wire:model="newProjectClientEmail" type="email" label="E-mail do Cliente (Opcional)" placeholder="joao@email.com" />
                    <x-input wire:model="newProjectClientPhone" label="Telefone do Cliente (Opcional)" placeholder="(11) 99999-9999" />
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-white/10">
                <button type="button" x-on:click="$wire.showCreateModal = false" class="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer">
                    Cancelar
                </button>
                <button type="submit" class="px-4 py-2 bg-linear-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg">
                    Criar Projeto
                </button>
            </div>
        </form>
    </flux:modal>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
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
