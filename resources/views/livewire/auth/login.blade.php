<div class="flex items-center rounded-xl justify-center bg-linear-to-br from-indigo-50 via-white to-pink-50 dark:from-zinc-900 dark:via-zinc-700 dark:to-zinc-900 p-6">
    <flux:card class="w-full p-8 shadow-xl border-zinc-200/50 dark:border-zinc-800/50 backdrop-blur-sm bg-white/90 dark:bg-zinc-900/90">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight bg-linear-to-r from-indigo-600 to-pink-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-pink-400">
                Acesso ao Sistema
            </h1>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                Entre com suas credenciais para continuar
            </p>
        </div>

        <form wire:submit="authenticate" class="space-y-6">
            <flux:field>
                <flux:label>Endereço de E-mail</flux:label>
                <flux:input type="email" wire:model="email" placeholder="nome@suaempresa.com" icon="envelope" required />
                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <flux:label>Senha</flux:label>
                <flux:input type="password" wire:model="password" placeholder="Sua senha" icon="lock-closed" required />
                <flux:error name="password" />
            </flux:field>

            <div class="flex items-center justify-between">
                <flux:checkbox wire:model="remember" label="Lembrar-me" />
            </div>

            <div class="pt-2">
                <flux:button type="submit" variant="primary" class="w-full bg-linear-to-r from-indigo-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white border-none shadow-md transition-all duration-200 py-3 text-base font-semibold">
                    Entrar
                </flux:button>
            </div>
        </form>

        <div class="mt-6 text-center border-t border-zinc-100 dark:border-zinc-800 pt-6">
            @php
                $tenantSlug = app(\App\Support\TenantManager::class)->getTenant()?->slug ?? request()->route('tenant');
            @endphp
            <a href="{{ route('tenant.magic.login.request', ['tenant' => $tenantSlug]) }}" class="text-sm font-medium text-zinc-500 hover:text-indigo-600 dark:text-zinc-400 dark:hover:text-indigo-400 transition-colors">
                Entrar com Link Mágico
            </a>
        </div>
    </flux:card>
</div>
