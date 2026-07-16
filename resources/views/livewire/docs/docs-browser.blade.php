<div>
    @if (count($screenshots) > 0)
        <div class="mb-6">
            <h3 class="text-xs font-bold font-mono text-slate-700 dark:text-slate-300 tracking-widest uppercase mb-3">Capturas do Sistema</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($screenshots as $screenshot)
                    <div class="glass rounded-2xl overflow-hidden">
                        <img src="{{ $screenshot['url'] }}" alt="{{ $screenshot['label'] }}" class="w-full aspect-video object-cover object-top" loading="lazy">
                        <div class="px-3 py-2 border-t border-white/10 bg-black/5 dark:bg-white/5">
                            <span class="font-mono text-[10px] font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">{{ $screenshot['label'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
        <!-- Categories & Files Navigation -->
        <nav class="md:col-span-3 glass-heavy rounded-2xl overflow-hidden flex flex-col h-fit max-h-[75vh]">
            <div class="px-4 py-3 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5">
                <h3 class="text-xs font-bold font-mono text-slate-700 dark:text-slate-200 tracking-wider uppercase">Índice</h3>
            </div>
            <div class="overflow-y-auto custom-scrollbar p-2">
                @forelse ($categories as $categorySlug => $category)
                    <div class="mb-2">
                        <p class="px-2.5 py-1.5 font-mono text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">{{ $category['label'] }}</p>
                        <div class="flex flex-col gap-0.5">
                            @foreach ($category['files'] as $file)
                                <button
                                    type="button"
                                    wire:click="select('{{ $file['slug'] }}')"
                                    wire:key="doc-{{ $file['slug'] }}"
                                    class="text-left px-2.5 py-1.5 rounded-xl text-xs font-medium transition-all truncate {{ $activeSlug === $file['slug'] ? 'bg-linear-to-tr from-indigo-500 to-purple-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-300 hover:bg-black/10 dark:hover:bg-white/10' }}"
                                    title="{{ $file['title'] }}"
                                >
                                    {{ $file['title'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="px-2.5 py-3 text-xs text-slate-500 font-mono">Nenhum documento encontrado.</p>
                @endforelse
            </div>
        </nav>

        <!-- Content Pane -->
        <div class="md:col-span-9 glass-heavy rounded-2xl p-6 min-h-[60vh]">
            @if ($html !== null)
                <div class="docs-content">
                    {!! $html !!}
                </div>
            @else
                <div class="flex items-center justify-center h-full min-h-[50vh] text-slate-500 font-mono text-xs">
                    Selecione um documento no índice ao lado.
                </div>
            @endif
        </div>
    </div>
</div>
