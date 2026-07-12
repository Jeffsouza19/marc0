@props(['project', 'stage', 'stages'])

@php
    $isApproved = $stage->name === 'Approved';
    $approvedVersion = $project->versions->firstWhere('status', 'approved');
    $version = ($isApproved && $approvedVersion) 
        ? $approvedVersion->version_number 
        : ($project->versions->max('version_number') ?? 1);
@endphp

<div
    data-id="{{ $project->id }}"
    wire:click="$dispatch('open-project-details', { projectId: {{ $project->id }} })"
    {{ $attributes->merge(['class' => 'glass glass-interactive text-left p-4 rounded-xl flex flex-col cursor-pointer transition-all relative group ' . ($isApproved ? 'opacity-70' : '')]) }}
>
    <!-- Card Top Row -->
    <div class="flex justify-between items-start mb-2.5">
        <span class="font-mono text-[9px] font-bold dark:text-slate-400 text-slate-600">
            PRJ-{{ $project->id }}
        </span>
        <div class="flex items-center gap-1.5">
            <span class="text-[9px] font-mono font-bold px-1.5 py-0.5 rounded leading-none {{ $isApproved ? 'bg-green-600/10 text-green-600 border border-green-700' : 'bg-indigo-500/20 dark:text-indigo-200 text-indigo-600 border border-indigo-500/30' }}">
                v{{ $version }}
            </span>

            <div x-on:click.stop>
                <flux:dropdown>
                    <button class="p-1 hover:bg-white/10 rounded text-slate-400 transition-colors">
                        <i data-lucide="more-vertical" class="h-3 w-3"></i>
                    </button>
                    <flux:menu>
                        @foreach ($stages as $targetStage)
                            @if ($targetStage->id !== $stage->id)
                                <flux:menu.item wire:click.stop="moveProject({{ $project->id }}, {{ $targetStage->id }})">
                                    Mover para {{ $targetStage->name }}
                                </flux:menu.item>
                            @endif
                        @endforeach
                    </flux:menu>
                </flux:dropdown>
            </div>
        </div>
    </div>

    <h4 class="text-xs font-bold dark:text-white text-slate-700 leading-snug tracking-tight truncate {{ $isApproved ? 'line-through dark:text-slate-300 text-slate-500' : '' }}">
        {{ $project->name }}
    </h4>
    <p class="text-[10px] dark:text-slate-400 text-slate-500 truncate mb-4">{{ $project->client_name }}</p>

    <!-- Progress bar (dummy logic for visual) -->
    <div class="w-full dark:bg-white/5 border dark:border-white/5 bg-black/5 border-black/5 h-1.5 rounded-full mb-3.5 relative overflow-hidden">
        <div class="bg-linear-to-r from-indigo-500 to-cyan-400 h-1.5 rounded-full"
             style="width: {{ $isApproved ? 100 : 35 }}%">
        </div>
    </div>

    <div class="flex justify-between items-center mt-auto">
        <div class="flex items-center gap-1 text-[10px] font-mono text-slate-400">
            @if($isApproved)
                <i data-lucide="check-circle" class="h-3 w-3 text-green-600"></i>
                <span class="text-green-600 font-bold">Concluído</span>
            @else
                <i data-lucide="clock" class="h-3 w-3 dark:text-slate-400 text-slate-600"></i>
                <span class="text-slate-600 dark:text-slate-400">Prazo: 5 dias</span>
            @endif
        </div>

        <div class="w-5.5 h-5.5 rounded-full bg-white/5 border border-white/15 flex items-center justify-center text-[8px] font-bold text-slate-300">
            {{ substr($project->name, 0, 1) }}
        </div>
    </div>
</div>
