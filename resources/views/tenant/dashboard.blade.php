<x-layouts.app>
    <div class="min-h-screen bg-zinc-50 dark:bg-zinc-950">
        <!-- Dashboard Navigation -->
        <nav class="bg-white dark:bg-zinc-900 border-b border-zinc-200/50 dark:border-zinc-800/50 px-6 py-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="text-xl font-extrabold bg-gradient-to-r from-indigo-600 to-pink-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-pink-400">
                        Marc0 ERP
                    </span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">
                        {{ app(\App\Support\TenantManager::class)->getTenant()->name }}
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('tenant.settings.profile', ['tenant' => app(\App\Support\TenantManager::class)->getTenant()->slug]) }}" class="text-sm font-medium text-zinc-600 hover:text-indigo-600 dark:text-zinc-400 dark:hover:text-indigo-400 transition-colors">
                        Meu Perfil
                    </a>
                    <a href="{{ route('tenant.settings.roles', ['tenant' => app(\App\Support\TenantManager::class)->getTenant()->slug]) }}" class="text-sm font-medium text-zinc-600 hover:text-indigo-600 dark:text-zinc-400 dark:hover:text-indigo-400 transition-colors">
                        Cargos & Permissões
                    </a>
                    <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">
                        Olá, {{ auth()->user()->name }}
                    </span>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-10 px-6 space-y-8">
            <div>
                <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Painel Operacional</h1>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Visão geral e atalhos rápidos da sua marcenaria/marmoraria</p>
            </div>

            <!-- Stats/Cards grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
                    <h3 class="text-sm font-semibold text-zinc-500 dark:text-zinc-400">Clientes Ativos</h3>
                    <p class="text-3xl font-bold mt-2">0</p>
                </flux:card>

                <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
                    <h3 class="text-sm font-semibold text-zinc-500 dark:text-zinc-400">Projetos em Andamento</h3>
                    <p class="text-3xl font-bold mt-2">0</p>
                </flux:card>

                <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
                    <h3 class="text-sm font-semibold text-zinc-500 dark:text-zinc-400">Faturamento do Mês</h3>
                    <p class="text-3xl font-bold mt-2">R$ 0,00</p>
                </flux:card>
            </div>
        </main>

        <!-- Onboarding Tour Component -->
        <livewire:components.onboarding-tour />
    </div>
</x-layouts.app>
