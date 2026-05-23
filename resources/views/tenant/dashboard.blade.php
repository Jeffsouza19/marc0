<x-layouts.app>
    <!-- Page Header -->
    <div class="flex justify-between items-end pb-sm border-b border-surface-variant">
        <div>
            <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">Visão Geral</p>
            <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Executive Dashboard</h2>
        </div>
        <div class="hidden md:flex items-center gap-md">
            <button class="flex items-center gap-sm px-md py-sm border border-surface-variant rounded text-on-surface hover:bg-surface-container-low transition-colors font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Exportar Relatório
            </button>
            <button class="flex items-center gap-sm px-md py-sm bg-secondary text-on-secondary rounded hover:opacity-90 transition-opacity font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Nova Ordem de Serviço
            </button>
        </div>
    </div>

    <!-- Bento Grid Layout -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
        <!-- KPI 1: Active Projects -->
        <div class="col-span-1 md:col-span-4 bg-surface-container-lowest border border-surface-variant rounded-lg p-md flex flex-col justify-between hover:bg-surface-bright transition-colors group">
            <div class="flex justify-between items-start mb-lg">
                <div class="w-8 h-8 rounded bg-surface-container-low flex items-center justify-center border border-surface-variant">
                    <span class="material-symbols-outlined text-outline">architecture</span>
                </div>
                <span class="flex items-center gap-xs font-label-sm text-label-sm text-secondary bg-secondary-fixed/30 px-2 py-1 rounded">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span>
                    +12%
                </span>
            </div>
            <div>
                <h3 class="font-headline-lg text-headline-lg text-on-surface mb-xs">48</h3>
                <p class="font-label-md text-label-md text-outline">Total Active Projects</p>
            </div>
        </div>

        <!-- KPI 2: Monthly Revenue -->
        <div class="col-span-1 md:col-span-4 bg-surface-container-lowest border border-surface-variant rounded-lg p-md flex flex-col justify-between hover:bg-surface-bright transition-colors group">
            <div class="flex justify-between items-start mb-lg">
                <div class="w-8 h-8 rounded bg-surface-container-low flex items-center justify-center border border-surface-variant">
                    <span class="material-symbols-outlined text-outline">attach_money</span>
                </div>
                <span class="flex items-center gap-xs font-label-sm text-label-sm text-secondary bg-secondary-fixed/30 px-2 py-1 rounded">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span>
                    +4.2%
                </span>
            </div>
            <div>
                <h3 class="font-headline-lg text-headline-lg text-on-surface mb-xs">$1.2M</h3>
                <p class="font-label-md text-label-md text-outline">Monthly Revenue</p>
            </div>
        </div>

        <!-- KPI 3: Low Stock Alerts -->
        <div class="col-span-1 md:col-span-4 bg-surface-container-lowest border border-surface-variant rounded-lg p-md flex flex-col justify-between hover:bg-surface-bright transition-colors">
            <div class="flex justify-between items-start mb-lg">
                <div class="w-8 h-8 rounded bg-error-container flex items-center justify-center border border-error/20">
                    <span class="material-symbols-outlined text-error">warning</span>
                </div>
                <span class="font-label-sm text-label-sm text-error bg-error-container px-2 py-1 rounded">Ação Necessária</span>
            </div>
            <div>
                <div class="flex items-end gap-sm mb-xs">
                    <h3 class="font-headline-lg text-headline-lg text-error">14</h3>
                    <span class="font-body-sm text-body-sm text-outline pb-1">Items</span>
                </div>
                <p class="font-label-md text-label-md text-outline mb-sm">Alertas de Estoque Baixo</p>
                <!-- Micro-breakdown -->
                <div class="flex gap-sm border-t border-surface-variant pt-sm mt-sm">
                    <div class="flex-1">
                        <p class="font-label-sm text-label-sm text-outline">Materiais</p>
                        <p class="font-headline-sm text-headline-sm text-on-surface">9</p>
                    </div>
                    <div class="w-px bg-surface-variant"></div>
                    <div class="flex-1">
                        <p class="font-label-sm text-label-sm text-outline">Sobras</p>
                        <p class="font-headline-sm text-headline-sm text-on-surface">5</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section: Production Output -->
        <div class="col-span-1 md:col-span-8 bg-surface-container-lowest border border-surface-variant rounded-lg p-md flex flex-col">
            <div class="flex justify-between items-center mb-xl border-b border-surface-variant pb-sm">
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Volume de Produção</h3>
                <span class="font-label-md text-label-md text-outline">Últimos 30 dias</span>
            </div>
            <!-- CSS Grid Bar Chart -->
            <div class="flex-1 flex items-end gap-2 h-48 mt-auto pb-sm">
                <div class="flex-1 bg-surface-container-high rounded-t relative group h-[40%] bar-grow">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Semana 1: 40u</div>
                </div>
                <div class="flex-1 bg-secondary rounded-t relative group h-[65%] bar-grow" style="animation-delay: 0.1s">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Semana 2: 65u</div>
                </div>
                <div class="flex-1 bg-surface-container-high rounded-t relative group h-[45%] bar-grow" style="animation-delay: 0.2s">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Semana 3: 45u</div>
                </div>
                <div class="flex-1 bg-secondary rounded-t relative group h-[80%] bar-grow" style="animation-delay: 0.3s">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Semana 4: 80u</div>
                </div>
                <div class="flex-1 bg-surface-container-high rounded-t relative group h-[55%] bar-grow" style="animation-delay: 0.4s">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Semana 5: 55u</div>
                </div>
                <div class="flex-1 bg-secondary rounded-t relative group h-[90%] bar-grow" style="animation-delay: 0.5s">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Semana 6: 90u</div>
                </div>
                <div class="flex-1 bg-surface-container-high rounded-t relative group h-[70%] bar-grow" style="animation-delay: 0.6s">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-inverse-on-surface font-label-sm text-label-sm px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Semana 7: 70u</div>
                </div>
            </div>
            <!-- X-Axis Labels -->
            <div class="flex justify-between border-t border-surface-variant pt-sm">
                <span class="font-label-sm text-label-sm text-outline">S1</span>
                <span class="font-label-sm text-label-sm text-outline">S2</span>
                <span class="font-label-sm text-label-sm text-outline">S3</span>
                <span class="font-label-sm text-label-sm text-outline">S4</span>
                <span class="font-label-sm text-label-sm text-outline">S5</span>
                <span class="font-label-sm text-label-sm text-outline">S6</span>
                <span class="font-label-sm text-label-sm text-outline">S7</span>
            </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="col-span-1 md:col-span-4 bg-surface-container-lowest border border-surface-variant rounded-lg flex flex-col h-[340px]">
            <div class="p-md border-b border-surface-variant flex justify-between items-center">
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Atividades Recentes</h3>
                <button class="p-1 hover:bg-surface-container-low rounded transition-colors">
                    <span class="material-symbols-outlined text-outline text-[18px]">more_vert</span>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-md flex flex-col gap-md">
                <!-- Activity Item 1 -->
                <div class="flex gap-md relative">
                    <div class="absolute left-[11px] top-6 bottom-[-16px] w-px bg-surface-variant"></div>
                    <div class="w-6 h-6 rounded-full bg-secondary-fixed/30 border border-secondary flex items-center justify-center shrink-0 z-10 bg-surface-container-lowest">
                        <span class="material-symbols-outlined text-[12px] text-secondary">check</span>
                    </div>
                    <div>
                        <p class="font-body-sm text-body-sm text-on-surface"><span class="font-semibold">PRJ-8902</span> versão aprovada pelo Controle de Qualidade</p>
                        <p class="font-label-sm text-label-sm text-outline mt-1">10 min atrás • Sarah J.</p>
                    </div>
                </div>
                <!-- Activity Item 2 -->
                <div class="flex gap-md relative">
                    <div class="absolute left-[11px] top-6 bottom-[-16px] w-px bg-surface-variant"></div>
                    <div class="w-6 h-6 rounded-full border border-outline flex items-center justify-center shrink-0 z-10 bg-surface-container-lowest">
                        <span class="material-symbols-outlined text-[12px] text-outline">edit_document</span>
                    </div>
                    <div>
                        <p class="font-body-sm text-body-sm text-on-surface">BOM atualizado para <span class="font-semibold">PRJ-8850</span></p>
                        <p class="font-label-sm text-label-sm text-outline mt-1">1 hora atrás • Mike T.</p>
                    </div>
                </div>
                <!-- Activity Item 3 -->
                <div class="flex gap-md relative">
                    <div class="absolute left-[11px] top-6 bottom-[-16px] w-px bg-surface-variant"></div>
                    <div class="w-6 h-6 rounded-full bg-error-container border border-error/50 flex items-center justify-center shrink-0 z-10 bg-surface-container-lowest">
                        <span class="material-symbols-outlined text-[12px] text-error">priority_high</span>
                    </div>
                    <div>
                        <p class="font-body-sm text-body-sm text-on-surface">Falta de matéria-prima sinalizada na Máquina C</p>
                        <p class="font-label-sm text-label-sm text-outline mt-1">3 horas atrás • Sistema</p>
                    </div>
                </div>
                <!-- Activity Item 4 -->
                <div class="flex gap-md relative">
                    <div class="w-6 h-6 rounded-full bg-secondary-fixed/30 border border-secondary flex items-center justify-center shrink-0 z-10 bg-surface-container-lowest">
                        <span class="material-symbols-outlined text-[12px] text-secondary">check</span>
                    </div>
                    <div>
                        <p class="font-body-sm text-body-sm text-on-surface"><span class="font-semibold">PRJ-8711</span> versão aprovada pelo Cliente</p>
                        <p class="font-label-sm text-label-sm text-outline mt-1">Ontem • Alex W.</p>
                    </div>
                </div>
            </div>
            <div class="p-sm border-t border-surface-variant text-center">
                <button class="font-label-md text-label-md text-secondary hover:underline py-1">Ver Todas as Atividades</button>
            </div>
        </div>
    </div>

    <!-- Onboarding Tour Component -->
    <livewire:components.onboarding-tour />
</x-layouts.app>
