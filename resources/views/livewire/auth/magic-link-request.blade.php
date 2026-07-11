<div class="flex items-center rounded-xl justify-center bg-linear-to-br from-indigo-50 via-white to-pink-50 dark:from-zinc-900 dark:via-zinc-700 dark:to-zinc-900 p-6">
    <flux:card class="w-full p-8 shadow-xl border-zinc-200/50 dark:border-zinc-800/50 backdrop-blur-sm bg-white/90 dark:bg-zinc-900/90">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight bg-linear-to-r from-indigo-600 to-pink-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-pink-400">
                Acesso por Link Mágico
            </h1>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                Digite o seu e-mail cadastrado e enviaremos um link de login
            </p>
        </div>

        @if ($sent)
            <div class="bg-green-50 dark:bg-green-950/20 text-green-800 dark:text-green-300 p-4 rounded-lg border border-green-100/50 dark:border-green-900/50 text-sm mb-6 flex items-start gap-2">
                <flux:icon name="check-circle" variant="solid" class="w-5 h-5 shrink-0 mt-0.5" />
                <div>
                    <span class="font-semibold block">E-mail de acesso enviado!</span>
                    Se o seu endereço estiver cadastrado nesta organização, você receberá o link em instantes. Verifique sua caixa de entrada e spam.
                </div>
            </div>
        @else
            <form wire:submit="send" class="space-y-6">
                <flux:field>
                    <flux:label>Endereço de E-mail</flux:label>
                    <flux:input type="email" wire:model="email" placeholder="nome@suaempresa.com" icon="envelope" required />
                    <flux:error name="email" />
                </flux:field>

                <div class="pt-2">
                    <flux:button type="submit" variant="primary" class="w-full bg-linear-to-r from-indigo-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white border-none shadow-md transition-all duration-200 py-3 text-base font-semibold">
                        Enviar Link de Acesso
                    </flux:button>
                </div>
            </form>
        @endif

        <div class="mt-6 text-center border-t border-zinc-100 dark:border-zinc-800 pt-6">
            @php
                $tenantSlug = app(\App\Support\TenantManager::class)->getTenant()?->slug ?? request()->route('tenant');
            @endphp
            <a href="{{ route('login', ['tenant' => $tenantSlug]) }}" class="text-sm font-medium text-zinc-500 hover:text-indigo-600 dark:text-zinc-400 dark:hover:text-indigo-400 transition-colors">
                Entrar com Senha (Padrão)
            </a>
        </div>
    </flux:card>
</div>
