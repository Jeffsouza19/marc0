<div class="{{ $colSpan }} @if($style === 'danger') bg-rose-500/10 border border-rose-500/20 rounded-2xl @else glass glass-interactive @endif rounded-2xl p-5 flex flex-col justify-between cursor-pointer group">
    <div class="flex justify-between items-start mb-6">
        <div class="w-8 h-8 rounded-xl dark:bg-white/5 flex items-center justify-center border @if($style === 'danger') border-red-700 dark:border-rose-500/20 @elseif($style === 'default') border-indigo-500 dark:border-white/10 @endif">
            <i data-lucide="{{ $icon }}" class="h-4.5 w-4.5 @if($style === 'danger') text-red-700 dark:text-rose-400 @else text-indigo-500 dark:text-indigo-300 @endif"></i>
        </div>
        @if($trend)
            <span class="flex items-center gap-1 font-mono text-[10px] @if($style === 'danger') text-rose-300 bg-rose-500/10 border border-rose-500/20 @else text-indigo-500 dark:text-indigo-300 bg-indigo-500/10 border border-indigo-500/20 @endif px-2 py-1 rounded-lg font-bold">
                <i data-lucide="{{ $trendPositive ? 'trending-up' : 'trending-down' }}" class="h-3.5 w-3.5"></i>
                <span>{{ $trend }}</span>
            </span>
        @elseif($style === 'danger')
            <span class="font-mono text-[10px] text-red-700 dark:text-rose-300 bg-rose-500/10 border border-red-700 dark:border-rose-500/20 px-2 py-0.5 rounded-lg font-semibold uppercase tracking-wider">
                Ação Necessária
            </span>
        @endif
    </div>
    <div>
        @if($style === 'danger' && $breakdown)
            <div class="flex items-baseline gap-1.5 mb-1">
                <h3 class="text-3xl font-bold text-red-700 dark:text-rose-400 tracking-tight">{{ $value }}</h3>
                @if($subtitle)
                    <span class="text-xs dark:text-slate-400 text-slate-700 font-medium">{{ $subtitle }}</span>
                @endif
            </div>
            <p class="font-mono text-[11px] font-medium dark:text-slate-400 text-slate-700 mb-4">{{ $label }}</p>
            <div class="flex gap-4 border-t border-rose-500/20 dark:border-white/10 pt-3">
                @foreach($breakdown as $item)
                    <div class="flex-1">
                        <p class="font-mono text-[10px] text-slate-600 dark:text-slate-400 leading-tight">{{ $item['label'] }}</p>
                        <p class="text-base font-bold text-slate-700 dark:text-white">{{ $item['value'] }}</p>
                    </div>
                    @if(!$loop->last)
                        <div class="w-px bg-rose-500/20 dark:bg-white/10 self-stretch"></div>
                    @endif
                @endforeach
            </div>
        @else
            <h3 class="text-3xl font-bold text-slate-700 dark:text-white tracking-tight mb-0.5">{{ $value }}</h3>
            <p class="font-mono text-[11px] font-medium text-slate-600 dark:text-slate-400">{{ $label }}</p>
        @endif
    </div>
</div>
