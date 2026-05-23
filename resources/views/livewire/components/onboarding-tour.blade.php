<div>
    @if ($visible)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/80 backdrop-blur-sm transition-opacity duration-300">
            <flux:card class="w-full max-w-lg p-8 shadow-2xl border-zinc-200/50 dark:border-zinc-800/50 bg-white/95 dark:bg-zinc-900/95 relative overflow-hidden">
                <!-- Decorative background elements -->
                <div class="absolute -top-24 -right-24 h-48 w-48 rounded-full bg-indigo-500/10 blur-xl"></div>
                <div class="absolute -bottom-24 -left-24 h-48 w-48 rounded-full bg-pink-500/10 blur-xl"></div>

                <div class="flex justify-between items-center mb-6">
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">
                        Passo {{ $currentStep }} de {{ $totalSteps }}
                    </span>
                    <flux:button wire:click="skip" variant="ghost" size="sm" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">
                        Pular Tour
                    </flux:button>
                </div>

                <div class="min-h-48 flex flex-col justify-between">
                    <!-- Step 1: Dashboard -->
                    @if ($currentStep === 1)
                        <div class="space-y-4">
                            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">1. Painel Principal</h2>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                Bem-vindo ao seu novo ERP! O painel principal é o coração da sua gestão. Aqui você visualiza um resumo rápido do faturamento mensal, número de novos projetos, status do caixa e pendências de atendimento.
                            </p>
                        </div>
                    @endif

                    <!-- Step 2: CRM Funnel -->
                    @if ($currentStep === 2)
                        <div class="space-y-4">
                            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">2. Funil de CRM & WhatsApp</h2>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                Capture novos leads automaticamente! Nossa integração de webhook com o WhatsApp captura contatos não identificados e cria registros no funil do CRM de forma automática, garantindo que você nunca perca uma venda.
                            </p>
                        </div>
                    @endif

                    <!-- Step 3: Product Registry -->
                    @if ($currentStep === 3)
                        <div class="space-y-4">
                            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">3. Registro de Produtos & Materiais</h2>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                Gerencie todo o estoque de materiais de forma inteligente. Nosso módulo permite cadastrar produtos, registrar sobras utilizáveis (retalhos) e importar notas fiscais via XML para atualizar custos de compra automaticamente.
                            </p>
                        </div>
                    @endif

                    <!-- Step 4: Kanban Projects -->
                    @if ($currentStep === 4)
                        <div class="space-y-4">
                            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">4. Kanban de Versões de Projetos</h2>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                Acompanhe o desenvolvimento de projetos em tempo real. Crie múltiplas versões de projetos (v1, v2, v3) com orçamentos distintos e aprove as vendas de forma ágil com ordens de serviço geradas de imediato.
                            </p>
                        </div>
                    @endif

                    <!-- Navigation Controls -->
                    <div class="flex justify-between items-center pt-8 mt-6 border-t border-zinc-100 dark:border-zinc-800">
                        <flux:button wire:click="prevStep" variant="ghost" :disabled="$currentStep === 1">
                            Voltar
                        </flux:button>

                        <div class="flex gap-1">
                            @for ($i = 1; $i <= $totalSteps; $i++)
                                <span class="h-2 w-2 rounded-full transition-all duration-200 {{ $currentStep === $i ? 'bg-indigo-600 w-4' : 'bg-zinc-200 dark:bg-zinc-800' }}"></span>
                            @endfor
                        </div>

                        <flux:button wire:click="nextStep" variant="primary" class="bg-gradient-to-r from-indigo-600 to-pink-600 border-none text-white">
                            {{ $currentStep === $totalSteps ? 'Concluir' : 'Próximo' }}
                        </flux:button>
                    </div>
                </div>
            </flux:card>
        </div>
    @endif
</div>
