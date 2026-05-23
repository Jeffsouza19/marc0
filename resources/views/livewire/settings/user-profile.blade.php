<div class="max-w-4xl mx-auto py-md px-md space-y-lg">
    <!-- Header -->
    <div class="pb-sm border-b border-surface-variant">
        <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">Segurança & Conta</p>
        <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Configurações de Perfil</h2>
    </div>

    <!-- Personal Info -->
    <flux:card class="p-md border-surface-variant bg-surface-container-lowest text-on-surface">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-md">Informações Pessoais</h3>
        <form wire:submit="save" class="space-y-md">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <flux:field>
                    <flux:label class="text-on-surface">Nome Completo</flux:label>
                    <flux:input type="text" wire:model="name" class="border-surface-variant bg-surface-container-lowest text-on-surface" />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label class="text-on-surface">E-mail (Não editável)</flux:label>
                    <flux:input type="email" wire:model="email" disabled class="border-surface-variant bg-surface-container-low text-outline" />
                </flux:field>
            </div>

            <div class="flex justify-end pt-sm">
                <flux:button type="submit" variant="primary" class="bg-secondary text-on-secondary hover:opacity-90">Salvar Alterações</flux:button>
            </div>
        </form>
    </flux:card>

    <!-- Security (2FA) -->
    <flux:card class="p-md border-surface-variant bg-surface-container-lowest text-on-surface">
        <div class="flex items-center justify-between border-b border-surface-variant pb-md mb-md">
            <div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Segurança de Duas Etapas (2FA)</h3>
                <p class="font-body-sm text-body-sm text-outline mt-1">Proteja sua conta utilizando um aplicativo autenticador</p>
            </div>
            
            @if (auth()->user()->two_factor_secret && auth()->user()->two_factor_confirmed_at)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-secondary-fixed/30 px-2 py-1 text-xs font-medium text-secondary ring-1 ring-inset ring-secondary/20">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    Ativado
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-low px-2 py-1 text-xs font-medium text-outline ring-1 ring-inset ring-surface-variant">
                    Desativado
                </span>
            @endif
        </div>

        @if ($showing2faSetup)
            <div class="space-y-md bg-surface-container-low p-md rounded-lg border border-surface-variant">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg items-center">
                    <div class="flex justify-center">
                        <img src="{{ $qrCodeUrl }}" alt="QR Code" class="bg-white p-3 rounded-lg shadow-sm border border-surface-variant" />
                    </div>
                    <div class="space-y-md">
                        <h4 class="font-headline-sm text-[16px] text-on-surface">Como configurar:</h4>
                        <ol class="font-body-sm text-body-sm text-outline space-y-base list-decimal list-inside">
                            <li>Abra o seu aplicativo de autenticação (Google Authenticator, Authy, etc.).</li>
                            <li>Escaneie o código QR ao lado ou insira a chave manual: <strong class="font-mono bg-surface-container-high px-1 py-0.5 rounded text-secondary">{{ $twoFactorSecret }}</strong></li>
                            <li>Digite o código de 6 dígitos gerado pelo aplicativo abaixo para confirmar.</li>
                        </ol>

                        <flux:field>
                            <flux:label class="text-on-surface">Código de Verificação</flux:label>
                            <flux:input type="text" wire:model="twoFactorCode" placeholder="000000" class="text-center font-bold tracking-widest border-surface-variant bg-surface-container-lowest text-on-surface" maxlength="6" />
                            <flux:error name="twoFactorCode" />
                        </flux:field>

                        <div class="flex gap-sm pt-base">
                            <flux:button type="button" wire:click="confirm2fa" variant="primary" class="flex-1 bg-secondary text-on-secondary hover:opacity-90">Confirmar e Habilitar</flux:button>
                            <flux:button type="button" wire:click="cancel2faSetup" variant="ghost" class="flex-1 border-surface-variant text-on-surface">Cancelar</flux:button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            @if (auth()->user()->two_factor_secret && auth()->user()->two_factor_confirmed_at)
                <div class="space-y-md">
                    <p class="font-body-md text-body-md text-outline">
                        A autenticação em duas etapas está ativa para a sua conta. Para desativar, clique no botão abaixo.
                    </p>

                    @if (!empty($recoveryCodes))
                        <div class="bg-surface-container-high p-md rounded-lg border border-surface-variant">
                            <h4 class="font-headline-sm text-[16px] text-on-surface mb-base">Códigos de Recuperação</h4>
                            <p class="font-body-sm text-body-sm text-outline mb-md">
                                Salve estes códigos em um local seguro. Caso perca o acesso ao seu aplicativo autenticador, você poderá utilizá-los para entrar:
                            </p>
                            <div class="grid grid-cols-2 gap-sm font-mono text-xs font-medium text-on-surface">
                                @foreach ($recoveryCodes as $code)
                                    <div>{{ $code }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex pt-sm">
                        <flux:button type="button" wire:click="disable2fa" variant="danger" class="bg-error text-on-error hover:opacity-90 border-none">
                            Desativar 2FA
                        </flux:button>
                    </div>
                </div>
            @else
                <div class="space-y-md">
                    <p class="font-body-md text-body-md text-outline">
                        Adicione um nível extra de segurança à sua conta exigindo um código de verificação no login.
                    </p>
                    <div class="flex pt-sm">
                        <flux:button type="button" wire:click="initiate2fa" variant="primary" class="bg-secondary text-on-secondary hover:opacity-90">
                            Habilitar 2FA
                        </flux:button>
                    </div>
                </div>
            @endif
        @endif
    </flux:card>
</div>
