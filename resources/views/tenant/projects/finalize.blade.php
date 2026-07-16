<x-layouts.app>
    <div class="p-6">
        <flux:card>
            <div class="space-y-6">
                <div>
                    <flux:heading size="xl">Venda Finalizada: {{ $project->name }}</flux:heading>
                    <flux:text class="mt-2">O projeto foi aprovado e a venda foi registrada com sucesso.</flux:text>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:card class="flex flex-col items-center justify-center p-8 gap-4 border-dashed">
                        <flux:icon icon="document-text" size="xl" class="text-slate-700 dark:text-slate-100" />
                        <div class="text-center">
                            <flux:heading>Fatura do Cliente</flux:heading>
                            <flux:text>Resumo limpo para o cliente.</flux:text>
                        </div>
                        <flux:button
                            as="a"
                            href="{{ route('tenant.sales.invoice', ['tenant' => app(\App\Support\TenantManager::class)->getTenant()->slug, 'sale' => $project->sales->last()->id]) }}"
                            variant="primary"
                        >
                            Ver Fatura
                        </flux:button>
                    </flux:card>

                    <flux:card class="flex flex-col items-center justify-center p-8 gap-4 border-dashed">
                        <flux:icon icon="clipboard-document-list" size="xl" class="text-slate-700 dark:text-slate-100" />
                        <div class="text-center">
                            <flux:heading>Manifesto de Produção</flux:heading>
                            <flux:text>Lista detalhada de materiais.</flux:text>
                        </div>
                        <flux:button
                            as="a"
                            href="{{ route('tenant.sales.manifest', ['tenant' => app(\App\Support\TenantManager::class)->getTenant()->slug, 'sale' => $project->sales->last()->id]) }}"
                            variant="primary"
                        >
                            Ver Manifesto
                        </flux:button>
                    </flux:card>
                </div>

                <div class="flex justify-center">
                    <flux:button as="a" href="{{ route('tenant.projects', ['tenant' => app(\App\Support\TenantManager::class)->getTenant()->slug]) }}" variant="ghost">
                        Voltar para o Kanban
                    </flux:button>
                </div>
            </div>
        </flux:card>
    </div>
</x-layouts.app>
