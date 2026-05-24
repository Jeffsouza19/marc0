<x-layouts.app>
    <div class="p-12 max-w-5xl mx-auto bg-zinc-50 border border-zinc-200">
        <div class="flex justify-between items-start border-b border-zinc-300 pb-8 mb-8">
            <div>
                <h1 class="text-2xl font-black text-zinc-900 uppercase">Manifesto de Produção</h1>
                <p class="text-zinc-600 font-mono">Interno / Produção</p>
            </div>
            <div class="text-right">
                <p class="font-bold">Venda #{{ $sale->id }}</p>
                <p class="text-sm text-zinc-600">Projeto: {{ $sale->project->name }}</p>
                <p class="text-sm text-zinc-600">Data: {{ $sale->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-12 mb-12">
            <div>
                <h3 class="text-xs font-bold text-zinc-400 uppercase mb-2">Detalhes do Projeto</h3>
                <p class="font-bold">{{ $sale->project->name }}</p>
                <p class="text-sm text-zinc-600">Cliente: {{ $sale->project->client_name }}</p>
            </div>
        </div>

        <h3 class="text-sm font-bold text-zinc-400 uppercase mb-4">Lista de Materiais (BOM)</h3>
        <table class="w-full text-sm font-mono">
            <thead class="bg-zinc-200 text-zinc-700">
                <tr>
                    <th class="p-2 text-left">SKU/Slug</th>
                    <th class="p-2 text-left">Marca/Fornecedor</th>
                    <th class="p-2 text-right">Qtd</th>
                    <th class="p-2 text-right">Custo Unit (Ref)</th>
                    <th class="p-2 text-right">Custo Total (Ref)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->items as $item)
                    <tr class="border-b border-zinc-200 hover:bg-zinc-100">
                        <td class="p-2 font-bold">{{ $item->product->slug }}</td>
                        <td class="p-2">{{ $item->product->brand }}</td>
                        <td class="p-2 text-right">{{ number_format($item->quantity, 2) }}</td>
                        <td class="p-2 text-right">R$ {{ number_format($item->product->purchase_price, 2, ',', '.') }}</td>
                        <td class="p-2 text-right font-bold">R$ {{ number_format($item->product->purchase_price * $item->quantity, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-zinc-800 text-white font-bold">
                <tr>
                    <td colspan="4" class="p-2 text-right uppercase">Custo Total de Produção Estimado:</td>
                    <td class="p-2 text-right">
                        R$ {{ number_format($sale->items->sum(fn($i) => $i->product->purchase_price * $i->quantity), 2, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-12 grid grid-cols-3 gap-6">
            <div class="border-t border-zinc-300 pt-4 text-center">
                <div class="h-12"></div>
                <p class="text-xs uppercase font-bold text-zinc-500">Design / Medição</p>
            </div>
            <div class="border-t border-zinc-300 pt-4 text-center">
                <div class="h-12"></div>
                <p class="text-xs uppercase font-bold text-zinc-500">Produção / Marcenaria</p>
            </div>
            <div class="border-t border-zinc-300 pt-4 text-center">
                <div class="h-12"></div>
                <p class="text-xs uppercase font-bold text-zinc-500">Conferência Final</p>
            </div>
        </div>
    </div>
</x-layouts.app>
