<div class="md:col-span-4 glass-heavy rounded-2xl p-6 h-fit sticky top-24">
    <h3 class="text-lg font-bold text-slate-700 dark:text-white mb-6">
        {{ $editingId ? "Editar {$modelLabel}" : "Novo(a) {$modelLabel}" }}
    </h3>

    {{ $slot }}
</div>
