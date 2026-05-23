<x-layouts.app>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-pink-50 dark:from-zinc-950 dark:via-zinc-900 dark:to-zinc-950 p-6">
        <flux:card class="w-full max-w-md p-8 shadow-xl border-zinc-200/50 dark:border-zinc-800/50 backdrop-blur-sm bg-white/90 dark:bg-zinc-900/90 text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 mb-6">
                <flux:icon name="check" variant="outline" class="h-8 w-8" />
            </div>

            <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white mb-2">
                Organização Provisionada!
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6">
                Sua conta para <strong>{{ $newTenant['name'] }}</strong> foi configurada com sucesso.
            </p>

            <div class="bg-indigo-50 dark:bg-indigo-950/20 rounded-lg p-5 mb-6 text-left border border-indigo-100/50 dark:border-indigo-900/50">
                <h3 class="text-sm font-semibold text-indigo-900 dark:text-indigo-300 mb-1">Verifique seu e-mail</h3>
                <p class="text-xs text-indigo-700/80 dark:text-indigo-400/80 leading-relaxed">
                    Enviamos um link de login único (Magic Link) para <strong>{{ $newTenant['email'] }}</strong>.
                    Clique no link no e-mail para acessar o seu painel instantaneamente.
                </p>
            </div>

            <div class="space-y-3">
                <a href="http://{{ $newTenant['slug'] }}.{{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost' }}/dashboard" class="inline-flex w-full justify-center items-center rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-md transition-all duration-200 py-3 text-sm">
                    Ir para a Tela de Login
                </a>
            </div>
        </flux:card>
    </div>
</x-layouts.app>
