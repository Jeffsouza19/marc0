<a href="{{ $href }}"
   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
   {{ $active ?
        'border-black/10 bg-black/10 dark:bg-white/10 border dark:border-white/10 shadow-inner' :
        'text-slate-600 hover:bg-white/5 hover:text-slate-400 opacity-85'
   }}">
    <i data-lucide="{{ $icon }}" class="h-4.5 w-4.5 {{ $active ? 'text-indigo-400' : 'text-slate-400' }}"></i>
    <span>{{ $label }}</span>
</a>
