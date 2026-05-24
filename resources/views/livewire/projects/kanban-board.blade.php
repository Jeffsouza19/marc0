<div class="p-6">
    <div class="flex gap-4 overflow-x-auto pb-4">
        @foreach ($stages as $stage)
            <div class="flex-shrink-0 w-80 bg-zinc-100 dark:bg-zinc-800 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-zinc-900 dark:text-zinc-100">{{ $stage->name }}</h3>
                    <span class="bg-zinc-200 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 px-2 py-1 rounded text-xs">
                        {{ $projects->where('kanban_stage_id', $stage->id)->count() }}
                    </span>
                </div>

                <div class="space-y-4" wire:key="stage-{{ $stage->id }}">
                    @foreach ($projects->where('kanban_stage_id', $stage->id) as $project)
                        <div
                            draggable="true"
                            wire:key="project-{{ $project->id }}"
                            class="bg-white dark:bg-zinc-700 p-4 rounded shadow-sm border border-zinc-200 dark:border-zinc-600 cursor-move"
                        >
                            <h4 class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $project->name }}</h4>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $project->client_name }}</p>

                            <div class="mt-4 flex justify-between items-center">
                                <span class="text-xs text-zinc-400">
                                    v{{ $project->versions->max('version_number') ?? 0 }}
                                </span>

                                <flux:dropdown>
                                    <flux:button icon="ellipsis-vertical" variant="ghost" size="sm" />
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
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <flux:modal wire:model.self="showApprovalModal" name="approve-project">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Confirmar Aprovação</flux:heading>
                <flux:text class="mt-2">Deseja aprovar este projeto e gerar a venda?</flux:text>
            </div>

            <div class="flex justify-end gap-2">
                <flux:button x-on:click="$wire.showApprovalModal = false">Cancelar</flux:button>
                <flux:button variant="primary" wire:click="confirmApproval">Aprovar e Finalizar Venda</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
