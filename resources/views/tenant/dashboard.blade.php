<x-layouts.app>
    <!-- Page Header -->
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <x-page-header label="Visão Geral" title="Executive Dashboard" />
        <div class="hidden md:flex items-center gap-3">
            <button class="flex items-center gap-1.5 px-3.5 py-2 border border-slate-400 dark:border-white/10 rounded-xl text-slate-600 dark:text-slate-200 hover:bg-black/10 dark:hover:bg-white/10 bg-white/5 backdrop-blur-md transition-all font-mono text-xs font-semibold cursor-pointer">
                <i data-lucide="download" class="h-4 w-4 text-slate-600 dark:text-slate-300"></i>
                <span>Exportar Relatório</span>
            </button>
            <button class="flex items-center gap-1.5 px-4 py-2 bg-linear-to-tr from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-xl transition-all font-mono text-xs font-bold shadow-lg border border-white/15 cursor-pointer">
                <i data-lucide="plus" class="h-4 w-4 text-white"></i>
                <span>Nova Ordem de Serviço</span>
            </button>
        </div>
    </div>

    <!-- Bento Grid Layout -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-6">
        <livewire:components.kpi-card
            label="Total Active Projects"
            value="48"
            icon="compass"
            trend="+12%"
            trend-positive="true"
            style="default"
        />

        <livewire:components.kpi-card
            label="Monthly Revenue"
            value="$1.2M"
            icon="dollar-sign"
            trend="+4.2%"
            trend-positive="true"
            style="default"
        />

        <livewire:components.kpi-card
            label="Monthly Revenue"
            value="$1.2M"
            icon="dollar-sign"
            trend="+4.2%"
            trend-positive="true"
            style="default"
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Production Output Graphics Panel -->
        <div class="col-span-1 lg:col-span-8 glass rounded-2xl p-5 flex flex-col min-h-95">
            <div class="flex justify-between items-center mb-6 pb-2 border-b border-white/10">
                <h3 class="text-sm font-bold text-slate-700 dark:text-white tracking-tight">Volume de Produção</h3>
                <span class="font-mono text-[11px] text-slate-400 uppercase tracking-widest font-semibold">
                    Últimos 30 dias
                </span>
            </div>

            <!-- Graphical Bar Container -->
            <div class="flex-1 flex items-end justify-between gap-2.5 h-48 px-1">
                @foreach([
                    ['label' => 'S1', 'value' => 40, 'active' => false],
                    ['label' => 'S2', 'value' => 65, 'active' => true],
                    ['label' => 'S3', 'value' => 45, 'active' => false],
                    ['label' => 'S4', 'value' => 80, 'active' => true],
                    ['label' => 'S5', 'value' => 55, 'active' => false],
                    ['label' => 'S6', 'value' => 90, 'active' => true],
                    ['label' => 'S7', 'value' => 70, 'active' => false],
                ] as $idx => $week)
                <div class="grow flex flex-col items-center group relative cursor-pointer">
                    <!-- Tooltip -->
                    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 bg-slate-950/90 text-white font-mono text-[10px] px-2.5 py-1.5 rounded-xl opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity duration-150 border border-white/15 backdrop-blur-md shadow-2xl whitespace-nowrap z-10">
                        <span class="font-semibold text-cyan-300">Semana {{ $idx + 1 }}: </span>
                        <span>{{ $week['value'] }} unidades</span>
                    </div>

                    <!-- Bar -->
                    <div class="w-full bg-black/10 dark:bg-white/5 border border-black/10 dark:border-white/5 rounded-t-xl relative overflow-hidden h-40 flex items-end">
                        <div class="w-full {{ $week['active'] ? 'bg-linear-to-t from-indigo-500 to-cyan-400' : 'bg-black/20 dark:bg-white/10' }} rounded-t-lg hover:brightness-125 transition-all duration-300 origin-bottom bar-grow"
                             style="height: {{ $week['value'] }}%; animation-delay: {{ $idx * 100 }}ms">
                        </div>
                    </div>

                    <!-- Label -->
                    <span class="font-mono text-[10px] font-bold text-slate-400 mt-2">{{ $week['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        <livewire:components.kpi-card
            label="Alertas de Estoque Baixo"
            value="14"
            icon="alert-triangle"
            subtitle="Items"
            style="danger"
            :breakdown="[['label' => 'Materiais', 'value' => 9], ['label' => 'Sobras', 'value' => 5]]"
        />
        <!-- Recent Activity Log Feeds Panel -->
{{--        <div class="col-span-1 lg:col-span-4 glass rounded-2xl flex flex-col h-95">--}}
{{--            <div class="p-4 border-b border-white/10 flex justify-between items-center bg-white/5 rounded-t-2xl">--}}
{{--                <h3 class="text-sm font-bold text-white tracking-tight">Atividades Recentes</h3>--}}
{{--                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40 animate-pulse" title="System Live"></span>--}}
{{--            </div>--}}

{{--            <!-- Event Stream List -->--}}
{{--            <div class="flex-1 overflow-y-auto p-4 flex flex-col gap-4 custom-scrollbar">--}}
{{--                <!-- Activity Item 1 -->--}}
{{--                <div class="flex gap-3 relative">--}}
{{--                    <div class="absolute left-2.75 top-6 -bottom-5 w-px bg-white/10"></div>--}}
{{--                    <div class="relative z-10 shrink-0">--}}
{{--                        <div class="w-5.5 h-5.5 rounded-full bg-emerald-500/10 border border-emerald-500/40 flex items-center justify-center">--}}
{{--                            <i data-lucide="check" class="h-3 w-3 text-emerald-400"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="flex-1 text-left">--}}
{{--                        <p class="text-xs text-slate-200 leading-tight font-medium">--}}
{{--                            <span class="font-bold font-mono text-indigo-300">PRJ-8902</span> versão aprovada pelo Controle de Qualidade--}}
{{--                        </p>--}}
{{--                        <p class="font-mono text-[9px] text-slate-400 mt-1">10 min atrás • Sarah J.</p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- Activity Item 2 -->--}}
{{--                <div class="flex gap-3 relative">--}}
{{--                    <div class="absolute left-2.75 top-6 -bottom-5 w-px bg-white/10"></div>--}}
{{--                    <div class="relative z-10 shrink-0">--}}
{{--                        <div class="w-5.5 h-5.5 rounded-full bg-blue-500/10 border border-blue-500/40 flex items-center justify-center">--}}
{{--                            <i data-lucide="file-text" class="h-3 w-3 text-blue-400"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="flex-1 text-left">--}}
{{--                        <p class="text-xs text-slate-200 leading-tight font-medium">--}}
{{--                            BOM atualizado para <span class="font-bold font-mono text-indigo-300">PRJ-8850</span>--}}
{{--                        </p>--}}
{{--                        <p class="font-mono text-[9px] text-slate-400 mt-1">1 hora atrás • Mike T.</p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- Activity Item 3 -->--}}
{{--                <div class="flex gap-3 relative">--}}
{{--                    <div class="absolute left-2.75 top-6 -bottom-5 w-px bg-white/10"></div>--}}
{{--                    <div class="relative z-10 shrink-0">--}}
{{--                        <div class="w-5.5 h-5.5 rounded-full bg-rose-500/10 border border-rose-500/40 flex items-center justify-center">--}}
{{--                            <i data-lucide="alert-triangle" class="h-3 w-3 text-rose-400"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="flex-1 text-left">--}}
{{--                        <p class="text-xs text-slate-200 leading-tight font-medium">Falta de matéria-prima sinalizada na Máquina C</p>--}}
{{--                        <p class="font-mono text-[9px] text-slate-400 mt-1">3 horas atrás • Sistema</p>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- Activity Item 4 -->--}}
{{--                <div class="flex gap-3 relative">--}}
{{--                    <div class="relative z-10 shrink-0">--}}
{{--                        <div class="w-5.5 h-5.5 rounded-full bg-emerald-500/10 border border-emerald-500/40 flex items-center justify-center">--}}
{{--                            <i data-lucide="check" class="h-3 w-3 text-emerald-400"></i>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="flex-1 text-left">--}}
{{--                        <p class="text-xs text-slate-200 leading-tight font-medium">--}}
{{--                            <span class="font-bold font-mono text-indigo-300">PRJ-8711</span> versão aprovada pelo Cliente--}}
{{--                        </p>--}}
{{--                        <p class="font-mono text-[9px] text-slate-400 mt-1">Ontem • Alex W.</p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <!-- Quick interactive trigger -->--}}
{{--            <div class="p-3 border-t border-white/10 text-center bg-white/5 rounded-b-2xl">--}}
{{--                <button class="font-mono text-[10px] font-bold text-indigo-300 hover:text-indigo-200 transition-colors uppercase tracking-wider cursor-pointer">--}}
{{--                    Ver Todas as Atividades--}}
{{--                </button>--}}
{{--            </div>--}}
{{--        </div>--}}
    </div>

    <!-- Onboarding Tour Component -->
    <livewire:components.onboarding-tour />
</x-layouts.app>
