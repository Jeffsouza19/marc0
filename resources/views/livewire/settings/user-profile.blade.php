<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8 space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Configurações de Perfil</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Gerencie suas preferências de conta e segurança</p>
    </div>

    <!-- Personal Info -->
    <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
        <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-6">Informações Pessoais</h3>
        <form wire:submit="save" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:field>
                    <flux:label>Nome Completo</flux:label>
                    <flux:input type="text" wire:model="name" />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>E-mail (Não editável)</flux:label>
                    <flux:input type="email" wire:model="email" disabled />
                </flux:field>
            </div>

            <div class="flex justify-end pt-4">
                <flux:button type="submit" variant="primary">Salvar Alterações</flux:button>
            </div>
        </form>
    </flux:card>

    <!-- Security (2FA) -->
    <flux:card class="p-6 border-zinc-200/50 dark:border-zinc-800/50">
        <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 pb-4 mb-6">
            <div>
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Segurança de Duas Etapas (2FA)</h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Proteja sua conta utilizando um aplicativo autenticador</p>
            </div>
            
            @if (auth()->user()->two_factor_secret && auth()->user()->two_factor_confirmed_at)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20 dark:bg-green-950/20 dark:text-green-400 dark:ring-green-600/30">
                    <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                    Ativado
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full bg-zinc-50 px-2 py-1 text-xs font-medium text-zinc-600 ring-1 ring-inset ring-zinc-500/10 dark:bg-zinc-800/40 dark:text-zinc-400 dark:ring-zinc-700">
                    Desativado
                </span>
            @endif
        </div>

        @if ($showing2faSetup)
            <div class="space-y-6 bg-zinc-50 dark:bg-zinc-800/20 p-6 rounded-lg border border-zinc-100 dark:border-zinc-800">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                    <div class="flex justify-center">
                        <img src="{{ $qrCodeUrl }}" alt="QR Code" class="bg-white p-3 rounded-lg shadow-sm border border-zinc-200" />
                    </div>
                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-zinc-800 dark:text-zinc-200">Como configurar:</h4>
                        <ol class="text-xs text-zinc-600 dark:text-zinc-400 space-y-2 list-decimal list-inside">
                            <li>Abra o seu aplicativo de autenticação (Google Authenticator, Authy, etc.).</li>
                            <li>Escaneie o código QR ao lado ou insira a chave manual: <strong class="font-mono bg-zinc-100 dark:bg-zinc-800 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">{{ $twoFactorSecret }}</strong></li>
                            <li>Digite o código de 6 dígitos gerado pelo aplicativo abaixo para confirmar.</li>
                        </ol>

                        <flux:field>
                            <flux:label>Código de Verificação</flux:label>
                            <flux:input type="text" wire:model="twoFactorCode" placeholder="000000" class="text-center font-bold tracking-widest" maxlength="6" />
                            <flux:error name="twoFactorCode" />
                        </flux:field>

                        <div class="flex gap-3 pt-2">
                            <flux:button type="button" wire:click="confirm2fa" variant="primary" class="flex-1">Confirmar e Habilitar</flux:button>
                            <flux:button type="button" wire:click="cancel2faSetup" variant="ghost" class="flex-1">Cancelar</flux:button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            @if (auth()->user()->two_factor_secret && auth()->user()->two_factor_confirmed_at)
                <div class="space-y-6">
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                        A autenticação em duas etapas está ativa para a sua conta. Para desativar, clique no botão abaixo.
                    </p>

                    @if (!empty($recoveryCodes))
                        <div class="bg-indigo-50 dark:bg-indigo-950/20 p-5 rounded-lg border border-indigo-100/50 dark:border-indigo-900/50">
                            <h4 class="text-sm font-bold text-indigo-900 dark:text-indigo-300 mb-2">Códigos de Recuperação</h4>
                            <p class="text-xs text-indigo-700/80 dark:text-indigo-400/80 mb-4">
                                Salve estes códigos em um local seguro. Caso perca o acesso ao seu aplicativo autenticador, você poderá utilizá-los para entrar:
                            </p>
                            <div class="grid grid-cols-2 gap-2 font-mono text-xs font-medium text-zinc-800 dark:text-zinc-300">
                                @foreach ($recoveryCodes as $code)
                                    <div>{{ $code }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex pt-4">
                        <flux:button type="button" wire:click="disable2fa" variant="danger" class="bg-red-600 text-white border-none">
                            Desativar 2FA
                        </flux:button>
                    </div>
                </div>
            @else
                <div class="space-y-6">
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                        Adicione um nível extra de segurança à sua conta exigindo um código de verificação no login.
                    </p>
                    <div class="flex pt-4">
                        <flux:button type="button" wire:click="initiate2fa" variant="primary">
                            Habilitar 2FA
                        </flux:button>
                    </div>
                </div>
            @endif
        @endif
    </flux:card>
</div>
