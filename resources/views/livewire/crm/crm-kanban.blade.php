<div>
    <div class="flex justify-between items-end pb-sm border-b border-surface-variant">
        <div>
            <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">CRM</p>
            <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Funil de Vendas</h2>
        </div>
    </div>

    <div class="flex gap-md mt-lg overflow-x-auto pb-md custom-scrollbar min-h-[70vh]">
        @foreach($stages as $stage)
            <div 
                class="flex-shrink-0 w-80 bg-surface-container-low rounded-lg p-sm border border-surface-variant flex flex-col"
                ondragover="event.preventDefault()"
                ondrop="window.livewire.find('{{ $this->getId() }}').updateLeadStage(event.dataTransfer.getData('leadId'), {{ $stage->id }})"
            >
                <div class="flex items-center justify-between mb-md px-xs">
                    <h3 class="font-title-sm text-title-sm text-on-surface flex items-center gap-xs">
                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $stage->color ?? '#6366f1' }}"></span>
                        {{ $stage->name }}
                    </h3>
                    <span class="bg-surface-container-high text-outline text-[10px] font-bold px-2 py-0.5 rounded-full">
                        {{ $stage->leads->count() }}
                    </span>
                </div>

                <div class="flex flex-col gap-sm flex-1">
                    @foreach($stage->leads as $lead)
                        <div 
                            class="bg-surface-container-lowest border border-surface-variant rounded p-sm shadow-sm hover:shadow-md transition-shadow cursor-grab active:cursor-grabbing"
                            draggable="true"
                            ondragstart="event.dataTransfer.setData('leadId', {{ $lead->id }})"
                        >
                            <p class="font-label-md text-label-md text-on-surface font-bold mb-xs">{{ $lead->title }}</p>
                            @if($lead->client)
                                <p class="text-[10px] text-outline flex items-center gap-xs mb-sm">
                                    <span class="material-symbols-outlined text-[14px]">person</span>
                                    {{ $lead->client->name }}
                                </p>
                            @endif
                            <div class="flex justify-between items-center mt-auto pt-sm border-t border-surface-variant/30">
                                <span class="text-[10px] font-bold text-primary">
                                    R$ {{ number_format($lead->value / 100, 2, ',', '.') }}
                                </span>
                                <span class="text-[8px] text-outline uppercase tracking-tighter">
                                    {{ $lead->updated_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @endforeach

                    @if($stage->leads->isEmpty())
                        <div class="flex-1 border-2 border-dashed border-surface-variant/50 rounded flex items-center justify-center p-md">
                            <p class="text-[10px] text-outline uppercase font-bold">Arraste aqui</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
