@props([
    'label' => null,
    'error' => null,
])

@php
    // Obtém a chave do erro automaticamente do wire:model ou name, caso não seja passada
    $errorKey = $error ?? $attributes->wire('model')->value() ?? $attributes->get('name');
@endphp

<div class="flex flex-col gap-1">
    @if($label)
        <label class="font-mono text-[12px] font-semibold dark:text-slate-400 text-slate-600 uppercase">
            {{ $label }}
        </label>
    @endif

    <input {{ $attributes->merge([
        'type' => 'text',
        'class' => 'dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 rounded-xl px-3 py-2 text-xs text-slate-700 dark:text-white placeholder-slate-400 focus:ring-1 focus:ring-indigo-400 focus:outline-none'
    ]) }} />

    @if($errorKey)
        @error($errorKey)
            <span class="dark:text-rose-400 text-red-700 font-mono text-[10px] mt-1">{{ $message }}</span>
        @enderror
    @endif
</div>
