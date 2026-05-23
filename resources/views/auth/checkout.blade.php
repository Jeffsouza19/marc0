<x-layouts.app>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-pink-50 dark:from-zinc-950 dark:via-zinc-900 dark:to-zinc-950 p-6">
        <flux:card class="w-full max-w-xl p-8 shadow-xl border-zinc-200/50 dark:border-zinc-800/50 backdrop-blur-sm bg-white/90 dark:bg-zinc-900/90">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-indigo-600 to-pink-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-pink-400">
                    Resumo do Pedido & Checkout
                </h1>
                <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                    Confirme os seus dados para ativar sua assinatura
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- User Details -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-200 border-b pb-2">Seus Dados</h3>
                    <div>
                        <span class="text-xs text-zinc-400 block">Nome do Dono</span>
                        <span class="text-sm font-medium">{{ $details['name'] }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-zinc-400 block">E-mail de Acesso</span>
                        <span class="text-sm font-medium">{{ $details['email'] }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-zinc-400 block">Subdomínio</span>
                        <span class="text-sm font-medium text-indigo-600 dark:text-indigo-400 font-mono">{{ $details['slug'] }}.marc0.com</span>
                    </div>
                </div>

                <!-- Plan Details -->
                <div class="space-y-4 bg-zinc-50 dark:bg-zinc-800/40 p-4 rounded-lg border border-zinc-100 dark:border-zinc-800">
                    <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-200 border-b pb-2">Plano Escolhido</h3>
                    <div>
                        <span class="text-sm font-bold block text-zinc-700 dark:text-zinc-300">Plano Standard</span>
                        <span class="text-xs text-zinc-400">Mensalidade Recorrente</span>
                    </div>
                    <div class="flex items-baseline gap-1 mt-2">
                        <span class="text-2xl font-extrabold text-zinc-900 dark:text-white">R$ 99,90</span>
                        <span class="text-xs text-zinc-400">/mês</span>
                    </div>
                    <div class="text-xs text-green-600 dark:text-green-400 font-semibold flex items-center gap-1 mt-2">
                        <flux:icon name="check-circle" variant="solid" class="w-4 h-4" />
                        Teste grátis por 14 dias
                    </div>
                </div>
            </div>

            <form action="{{ route('central.checkout.process') }}" method="POST" class="space-y-4">
                @csrf
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button type="submit" variant="primary" class="w-full bg-gradient-to-r from-indigo-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white border-none shadow-md transition-all duration-200 py-3 text-base font-semibold">
                        Aprovar & Ativar Teste Grátis
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</x-layouts.app>
