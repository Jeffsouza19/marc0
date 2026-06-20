<div>
    {{-- Step 1: Upload --}}
    @if ($step === 1)
        <div class="max-w-xl mx-auto mt-8">
            <h2 class="text-lg font-semibold mb-4">📥 Importar XML de NF-e / NFS-e</h2>
            <p class="text-sm text-gray-600 mb-6">
                Selecione o arquivo XML da nota fiscal. O sistema tentará identificar os produtos automaticamente via De-Para.
            </p>

            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                <input type="file" wire:model="xmlFile" accept=".xml,.txt" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 file:font-medium hover:file:bg-blue-100"/>

                @error('xmlFile')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button
                    wire:click="importXml"
                    class="px-4 py-2 bg-blue-600 text-white rounded font-medium hover:bg-blue-700 disabled:opacity-50"
                    @disabled(!$xmlFile)
                >
                    Analisar XML
                </button>
            </div>
        </div>
    @endif

    {{-- Step 2: Review resolved products --}}
    @if ($step === 2)
        <div class="mt-4">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-semibold">📋 Revisão da NF-e #{{ $parsed['nfe_number'] ?? '—' }}</h2>
                    <p class="text-sm text-gray-600">
                        Fornecedor: <strong>{{ $parsed['supplier_name'] ?? '—' }}</strong>
                        ({{ $parsed['supplier_cnpj'] ?? '—' }})
                        — Valor total: <strong>R$ {{ number_format($parsed['total'] ?? 0, 2, ',', '.') }}</strong>
                    </p>
                </div>
                <button
                    wire:click="resetImport"
                    class="text-sm text-gray-500 hover:text-gray-700 underline"
                >Cancelar</button>
            </div>

            @if (count($unmapped) > 0)
                <div class="mb-4 p-4 bg-amber-50 border border-amber-200 rounded">
                    <p class="text-sm text-amber-800 font-medium mb-2">
                        ⚠️ {{ count($unmapped) }} produto(s) não encontrado(s) no catálogo
                    </p>
                    <p class="text-xs text-amber-600 mb-3">
                        Configure o De-Para na próxima etapa para mapear esses itens.
                    </p>
                    <button
                        wire:click="$set('step', 3)"
                        class="px-3 py-1 bg-amber-600 text-white text-sm rounded hover:bg-amber-700"
                    >Configurar De-Para</button>
                </div>
            @endif

            @if (count($resolved) > 0)
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded">
                    <p class="text-sm text-green-800">
                        ✅ {{ count($resolved) }} produto(s) resolvidos automaticamente — movimentos de estoque serão registrados.
                    </p>
                </div>
            @endif

            <h3 class="text-sm font-medium text-gray-700 mb-2">Itens da NF-e</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs text-gray-500">Código</th>
                            <th class="px-3 py-2 text-left text-xs text-gray-500">Produto</th>
                            <th class="px-3 py-2 text-left text-xs text-gray-500">Qtd</th>
                            <th class="px-3 py-2 text-left text-xs text-gray-500">Vlr Unit</th>
                            <th class="px-3 py-2 text-left text-xs text-gray-500">Total</th>
                            <th class="px-3 py-2 text-left text-xs text-gray-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($parsed['products'] as $i => $product)
                            <tr>
                                <td class="px-3 py-2 font-mono text-xs">{{ $product['cProd'] }}</td>
                                <td class="px-3 py-2">{{ $product['xProd'] }}</td>
                                <td class="px-3 py-2">{{ number_format($product['qCom'], 3) }} {{ $product['uCom'] }}</td>
                                <td class="px-3 py-2">R$ {{ number_format($product['vUnCom'], 2, ',', '.') }}</td>
                                <td class="px-3 py-2">R$ {{ number_format($product['vProd'], 2, ',', '.') }}</td>
                                <td class="px-3 py-2">
                                    @if (collect($resolved)->firstWhere('product.brand', $product['xProd']))
                                        <span class="text-xs text-green-600 font-medium">✅ Mapeado</span>
                                    @else
                                        <span class="text-xs text-amber-600 font-medium">⚠️ Não mapeado</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                @if (count($unmapped) > 0)
                    <button
                        wire:click="$set('step', 3)"
                        class="px-4 py-2 bg-amber-600 text-white rounded font-medium hover:bg-amber-700"
                    >Configurar De-Para</button>
                @endif
                <button
                    wire:click="skipAndImport"
                    class="px-4 py-2 bg-blue-600 text-white rounded font-medium hover:bg-blue-700"
                >Confirmar Importação</button>
            </div>
        </div>
    @endif

    {{-- Step 3: De-Para mapping --}}
    @if ($step === 3)
        <div class="mt-4">
            <h2 class="text-lg font-semibold mb-4">🔗 De-Para: Mapear Produtos</h2>
            <p class="text-sm text-gray-600 mb-6">
                Associe cada código de produto do fornecedor a um produto do seu catálogo. O mapeamento é salvo automaticamente.
            </p>

            <div class="space-y-4">
                @foreach ($unmapped as $i => $line)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-start gap-4">
                            <div class="flex-1">
                                <p class="font-mono text-xs text-gray-500 mb-1">cProd: {{ $line['cProd'] }}</p>
                                <p class="font-medium text-gray-900">{{ $line['xProd'] }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ number_format($line['qCom'], 3) }} {{ $line['uCom'] }}
                                    — R$ {{ number_format($line['vUnCom'], 2, ',', '.') }} cada
                                </p>
                            </div>
                            <div class="w-64">
                                <label class="block text-xs text-gray-500 mb-1">Produto no catálogo</label>
                                <select
                                    wire:model.live="mappings.{{ $i }}"
                                    wire:change="openMappingModal({{ $i }})"
                                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm"
                                >
                                    <option value="">— Selecione —</option>
                                    @foreach ($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->brand }} — {{ $p->slug }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button
                    wire:click="skipAndImport"
                    class="px-4 py-2 text-gray-600 hover:text-gray-800 underline text-sm"
                >Pular (importar apenas resolved)</button>
                <button
                    wire:click="importXml"
                    class="px-4 py-2 bg-blue-600 text-white rounded font-medium hover:bg-blue-700"
                >Aplicar Mapeamentos</button>
            </div>
        </div>
    @endif

    {{-- Step 4: Result --}}
    @if ($step === 4)
        <div class="max-w-md mx-auto mt-12 text-center">
            <div class="text-5xl mb-4">✅</div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Importação concluída</h2>
            <div class="text-sm text-gray-600 space-y-1">
                <p>{{ count($parsed['products'] ?? []) }} itens processados</p>
                <p class="text-green-600 font-medium">{{ count($resolved) }} movimentos de estoque criados</p>
                @if (count($unmapped) > 0)
                    <p class="text-amber-600">{{ count($unmapped) }} itens não mapeados (pulados)</p>
                @endif
            </div>
            <button
                wire:click="resetImport"
                class="mt-6 px-4 py-2 bg-blue-600 text-white rounded font-medium hover:bg-blue-700"
            >Nova importação</button>
        </div>
    @endif
</div>