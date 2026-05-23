<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-pink-50 dark:from-zinc-950 dark:via-zinc-900 dark:to-zinc-950 p-6">
    <flux:card class="w-full max-w-md p-8 shadow-xl border-zinc-200/50 dark:border-zinc-800/50 backdrop-blur-sm bg-white/90 dark:bg-zinc-900/90 text-center">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 mb-6">
            <flux:icon name="shield-check" variant="outline" class="h-6 w-6" />
        </div>

        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white mb-2">
            Autenticação em Duas Etapas
        </h1>
        <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6">
            Insira o código de 6 dígitos gerado pelo seu aplicativo autenticador
        </p>

        <form wire:submit="verify" class="space-y-6">
            <flux:field>
                <flux:input type="text" wire:model="code" placeholder="000 000" class="text-center text-2xl tracking-widest font-bold" maxlength="6" required autofocus />
                <flux:error name="code" />
            </flux:field>

            <div class="pt-2">
                <flux:button type="submit" variant="primary" class="w-full bg-gradient-to-r from-indigo-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white border-none shadow-md transition-all duration-200 py-3 text-base font-semibold">
                    Confirmar Código
                </flux:button>
            </div>
        </form>

        <div class="mt-6 text-center border-t border-zinc-100 dark:border-zinc-800 pt-6">
            <a href="{{ route('login', ['tenant' => $tenantSlug]) }}" class="text-sm font-medium text-zinc-500 hover:text-indigo-600 dark:text-zinc-400 dark:hover:text-indigo-400 transition-colors">
                Voltar para o Login
            </a>
        </div>
    </flux:card>
</div>
