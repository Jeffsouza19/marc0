<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-pink-50 dark:from-zinc-950 dark:via-zinc-900 dark:to-zinc-950 p-6">
    <flux:card class="w-full max-w-md p-8 shadow-xl border-zinc-200/50 dark:border-zinc-800/50 backdrop-blur-sm bg-white/90 dark:bg-zinc-900/90">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-indigo-600 to-pink-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-pink-400">
                Marc0 ERP
            </h1>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                Registre sua marcenaria ou marmoraria e comece hoje mesmo
            </p>
        </div>

        <form wire:submit="register" class="space-y-6">
            <flux:field>
                <flux:label>Nome do Proprietário</flux:label>
                <flux:input type="text" wire:model="name" placeholder="Ex: João da Silva" icon="user" required />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>E-mail</flux:label>
                <flux:input type="email" wire:model="email" placeholder="Ex: joao@empresa.com" icon="envelope" required />
                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <flux:label>Telefone</flux:label>
                <flux:input type="text" wire:model="phone" placeholder="Ex: (11) 99999-9999" icon="phone" required />
                <flux:error name="phone" />
            </flux:field>

            <flux:field>
                <flux:label>CPF ou CNPJ</flux:label>
                <flux:input type="text" wire:model="cnpj" placeholder="Ex: 00.000.000/0001-00" icon="identification" required />
                <flux:error name="cnpj" />
            </flux:field>

            <flux:field>
                <flux:label>Subdomínio da Empresa (Slug)</flux:label>
                <div class="flex items-center gap-1">
                    <flux:input type="text" wire:model="slug" placeholder="minha-empresa" class="flex-1" required />
                    <span class="text-sm text-zinc-400 dark:text-zinc-500 font-medium">.marc0.com</span>
                </div>
                <flux:error name="slug" />
            </flux:field>

            <div class="pt-2">
                <flux:button type="submit" variant="primary" class="w-full bg-gradient-to-r from-indigo-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white border-none shadow-md transition-all duration-200 py-3 text-base font-semibold">
                    Ir para o Pagamento
                </flux:button>
            </div>
        </form>
    </flux:card>
</div>
