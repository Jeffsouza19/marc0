@props([
    'title' => 'Registros Cadastrados',
    'isEmpty' => false,
    'emptyMessage' => 'Nenhum registro encontrado.',
    'items' => [],
    'headers' => []
])

<div {{ $attributes->merge(['class' => 'md:col-span-8 glass-heavy rounded-2xl overflow-hidden flex flex-col h-fit']) }}>
    <div class="px-5 py-4 border-b border-black/10 dark:border-white/10 flex justify-between items-center bg-black/5 dark:bg-white/5">
        <h3 class="text-xs font-bold font-mono text-slate-700 dark:text-slate-200 tracking-wider uppercase">{{ $title }}</h3>
        <div class="flex gap-2">
            <div class="w-2.5 h-2.5 rounded-full bg-blue-400 animate-pulse"></div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="dark:bg-white/5 bg-black/5 border-b border-black/10 dark:border-white/10 font-mono text-[9px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">
                    @foreach($headers as $item)
                        <th class="px-5 py-3 {{ $item['class'] }}">{{ $item['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="font-mono text-[12px] divide-y divide-white/5">
            @foreach ($items as $environment)
                <tr class="dark:hover:bg-white/5 hover:bg-black/5 transition-colors group">
                    @foreach($headers as $item)
                        @if(!empty($item['name'] && $item['name'] != 'action'))
                            <td class="{{ $item['class'] }}">{{ $environment->{$item['name']} }}</td>
                        @endif
                    @endforeach
                    @if($item['name'] === 'action')
                        <td class="px-5 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <button wire:click="edit({{ $environment->id }})" class="p-1 hover:bg-white/10 hover:text-indigo-400 rounded transition-all text-slate-500">
                                    <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                                </button>
                                <button wire:click="delete({{ $environment->id }})" wire:confirm="Deseja excluir este ambiente?" class="p-1 hover:bg-white/10 hover:text-rose-400 rounded transition-all text-slate-500">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                </button>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @if($isEmpty)
        <div class="py-12 text-center text-slate-500 font-mono text-xs">
            {{ $emptyMessage }}
        </div>
    @endif

    @if(method_exists($items, 'hasPages') && $items->hasPages())
        <div class="p-4 border-t border-black/10 dark:border-white/10 font-mono">
            {{ $items->links('components.mini-pagination') }}
        </div>
    @endif
</div>
