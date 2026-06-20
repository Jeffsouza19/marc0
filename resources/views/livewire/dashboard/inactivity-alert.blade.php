<div
    x-data="{ expanded: false }"
    class="col-span-1 md:col-span-4 rounded-2xl border transition-all duration-200"
    :class="{
        'bg-amber-500/10 border-amber-500/30': {{ $inactiveCount }} > 0,
        'bg-white/5 border-white/10': {{ $inactiveCount }} === 0,
    }"
>
    {{-- Header --}}
    <div class="flex items-start justify-between p-4 pb-3">
        <div class="flex items-center gap-3">
            <div
                class="w-8 h-8 rounded-xl flex items-center justify-center border"
                :class="{
                    'bg-amber-500/10 border-amber-500/30': {{ $inactiveCount }} > 0,
                    'bg-white/5 border-white/10': {{ $inactiveCount }} === 0,
                }"
            >
                @if ($inactiveCount > 0)
                    <i data-lucide="message-square-warning" class="h-4 w-4 text-amber-400"></i>
                @else
                    <i data-lucide="check-circle" class="h-4 w-4 text-emerald-400"></i>
                @endif
            </div>
            <div>
                <p class="font-mono text-[10px] font-bold uppercase tracking-widest"
                   :class="{{ $inactiveCount }} > 0 ? 'text-amber-300' : 'text-slate-400'">
                    Mensagens Pendentes
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Sem resposta há &gt; 2h
                </p>
            </div>
        </div>

        @if ($inactiveCount > 0)
            <span class="flex items-center gap-1 font-mono text-[10px] bg-amber-500/15 border border-amber-500/30 text-amber-300 px-2 py-0.5 rounded-lg font-bold animate-pulse">
                <i data-lucide="alert-circle" class="h-3 w-3"></i>
                {{ $inactiveCount }}
            </span>
        @endif
    </div>

    {{-- Body --}}
    <div class="px-4 pb-3">
        @if ($inactiveCount === 0)
            <div class="flex flex-col items-center py-3">
                <div class="w-10 h-10 rounded-full bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center mb-2">
                    <i data-lucide="inbox" class="h-5 w-5 text-emerald-400"></i>
                </div>
                <p class="font-mono text-[11px] text-slate-400 text-center">
                    Nenhuma mensagem pendente
                </p>
            </div>
        @else
            {{-- Conversation list --}}
            <div class="space-y-2">
                @foreach ($inactiveConversations as $conversation)
                    <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-black/20 border border-white/5 hover:border-amber-500/20 transition-all group">
                        {{-- Contact info --}}
                        <div class="flex-1 min-w-0">
                            <p class="font-mono text-xs font-semibold text-slate-200 truncate">
                                {{ $conversation->contact_name ?? 'Sem nome' }}
                            </p>
                            <p class="font-mono text-[10px] text-slate-400 truncate">
                                {{ $conversation->contact_phone ?? '' }}
                            </p>
                        </div>

                        {{-- Wait badge --}}
                        <div class="shrink-0 text-right">
                            <span class="font-mono text-[10px] font-bold text-amber-400 bg-amber-500/10 border border-amber-500/30 px-1.5 py-0.5 rounded">
                                {{ $this->waitTime($conversation) }}
                            </span>
                        </div>

                        {{-- Action --}}
                        <button
                            wire:click="markAnswered({{ $conversation->id }})"
                            class="shrink-0 w-7 h-7 rounded-lg bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center hover:bg-emerald-500/20 transition-all cursor-pointer"
                            title="Marcar como respondida"
                        >
                            <i data-lucide="check" class="h-3.5 w-3.5 text-emerald-400"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- Show more --}}
            @if ($inactiveCount > $maxVisible)
                <div class="mt-2 pt-2 border-t border-white/10">
                    <button
                        @click="expanded = !expanded"
                        class="w-full font-mono text-[10px] font-bold text-indigo-300 hover:text-indigo-200 transition-colors uppercase tracking-wider py-1 cursor-pointer"
                    >
                        <span x-show="!expanded">
                            + {{ $inactiveCount - $maxVisible }} mais
                        </span>
                        <span x-show="expanded">
                            Mostrar menos
                        </span>
                    </button>
                </div>
            @endif
        @endif
    </div>

    {{-- Footer --}}
    <div class="px-4 py-2 border-t border-white/10 bg-white/5 rounded-b-2xl">
        <a
{{--            href="{{ route('tenant.crm.conversations', ['tenant' => auth()->user()->tenant()]) }}"--}}
            class="flex items-center justify-center gap-1.5 font-mono text-[10px] font-bold text-indigo-300 hover:text-indigo-200 transition-colors uppercase tracking-wider cursor-pointer"
        >
            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
            Ver no CRM
        </a>
    </div>
</div>
