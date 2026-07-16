<x-layouts.app>
    <div class="p-12 max-w-4xl mx-auto bg-white dark:bg-zinc-800 shadow-lg min-h-[29.7cm]">
        <div class="flex justify-between items-start border-b border-slate-700 dark:border-slate-300 pb-8 mb-8">
            <div>
                <h1 class="text-3xl font-bold dark:text-slate-100 text-zinc-900">FATURA</h1>
                <p class="text-zinc-600 dark:text-slate-300">Projeto: {{ $sale->project->name }}</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold">{{ app(\App\Support\TenantManager::class)->getTenant()->name }}</h2>
                <p class="text-sm text-zinc-600 dark:text-slate-300">Data: {{ $sale->created_at->format('d/m/Y') }}</p>
                <p class="text-sm text-zinc-600 dark:text-slate-300">Venda #{{ $sale->id }}</p>
            </div>
        </div>

        <div class="mb-12 border-b border-slate-500 pb-3">
            <h3 class="text-sm font-bold text-zinc-600 dark:text-slate-300 uppercase tracking-widest mb-2">Cliente</h3>
            <p class="text-lg font-semibold text-zinc-700 dark:text-slate-300">{{ $sale->project->client_name }}</p>
            <p class="text-zinc-600 dark:text-slate-300">{{ $sale->project->client_email }}</p>
        </div>

        <table class="w-full mb-12">
            <thead>
                <tr class="border-b border-slate-700 dark:border-slate-300 text-left text-sm font-bold text-zinc-700 dark:text-slate-300 uppercase">
                    <th class="py-4">Descrição</th>
                    <th class="py-4 text-right">Qtd</th>
                    <th class="py-4 text-right">Preço</th>
                    <th class="py-4 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->items as $item)
                    <tr class="border-b border-slate-700 dark:border-slate-300 text-zinc-600 dark:text-slate-300">
                        <td class="py-4">
                            <p class="font-semibold">{{ $item->product->slug }}</p>
                            <p class="text-xs text-zinc-400">{{ $item->product->brand }}</p>
                        </td>
                        <td class="py-4 text-right">{{ number_format($item->quantity, 2) }}</td>
                        <td class="py-4 text-right">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                        <td class="py-4 text-right font-bold">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="w-64 space-y-2">
                <div class="flex justify-between text-zinc-600 dark:text-slate-300">
                    <span>Subtotal</span>
                    <span>R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-xl text-zinc-700 dark:text-slate-200 font-bold border-t border-slate-700 dark:border-slate-300 pt-2">
                    <span>Total</span>
                    <span>R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-24 pt-8 border-t border-slate-700 dark:border-slate-300 text-center text-zinc-600 dark:text-zinc-400 text-sm">
            Obrigado pela preferência!
        </div>
    </div>
</x-layouts.app>
