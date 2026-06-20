<div>
    {{-- Header + Summary Cards --}}
    <div class="mb-6 grid grid-cols-3 gap-4">
        <div class="rounded-lg bg-green-50 p-4 border border-green-200">
            <p class="text-sm text-green-600 font-medium">Disponíveis</p>
            <p class="text-2xl font-bold text-green-700">{{ $availableCount }}</p>
            <p class="text-xs text-green-500">{{ number_format($totalArea, 4) }} m²</p>
        </div>
        <div class="rounded-lg bg-amber-50 p-4 border border-amber-200">
            <p class="text-sm text-amber-600 font-medium">Reservados</p>
            <p class="text-2xl font-bold text-amber-700">{{ $reservedCount }}</p>
        </div>
        <div class="rounded-lg bg-blue-50 p-4 border border-blue-200">
            <p class="text-sm text-blue-600 font-medium">Total Cadastrados</p>
            <p class="text-2xl font-bold text-blue-700">{{ $scraps->total() }}</p>
        </div>
    </div>

    {{-- Toolbar: Search + Filters --}}
    <div class="mb-4 flex gap-3 items-center">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Buscar por material..."
            class="border border-gray-300 rounded px-3 py-2 text-sm flex-1"
        >
        <select
            wire:model.live="filterStatusId"
            class="border border-gray-300 rounded px-3 py-2 text-sm"
        >
            <option value="">Todos os status</option>
            @foreach ($scrapStatuses as $status)
                <option value="{{ $status->id }}">{{ $status->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Material</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Dimensões</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Área (m²)</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Preço Venda</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($scraps as $scrap)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <p class="font-medium text-gray-900">{{ $scrap->material_description ?? '—' }}</p>
                            @if ($scrap->product)
                                <p class="text-xs text-gray-500">{{ $scrap->product->brand }}</p>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-gray-700">
                            @if ($scrap->width && $scrap->height)
                                {{ number_format((float) $scrap->width, 1) }} × {{ number_format((float) $scrap->height, 1) }} cm
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-3 py-2 text-gray-700">
                            {{ $scrap->area ? number_format((float) $scrap->area, 4) : '—' }}
                        </td>
                        <td class="px-3 py-2">
                            @if ($scrap->scrapStatus)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium"
                                    style="background-color: {{ $scrap->scrapStatus->color }}20; color: {{ $scrap->scrapStatus->color }}">
                                    {{ $scrap->scrapStatus->name }}
                                </span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-gray-700">
                            {{ $scrap->sale_price ? number_format((float) $scrap->sale_price, 2) : '—' }}
                        </td>
                        <td class="px-3 py-2 flex gap-1">
                            <button
                                wire:click="edit({{ $scrap->id }})"
                                class="text-blue-600 hover:text-blue-800 text-xs font-medium"
                            >Editar</button>

                            @if ($scrap->scrapStatus?->name === 'Available')
                                <button
                                    wire:click="reserve({{ $scrap->id }})"
                                    class="text-amber-600 hover:text-amber-800 text-xs font-medium"
                                >Reservar</button>
                            @endif

                            @if ($scrap->scrapStatus?->name === 'Reserved')
                                <button
                                    wire:click="release({{ $scrap->id }})"
                                    class="text-green-600 hover:text-green-800 text-xs font-medium"
                                >Liberar</button>
                            @endif

                            @if ($scrap->scrapStatus?->name !== 'Discarded')
                                <button
                                    wire:click="discard({{ $scrap->id }})"
                                    class="text-red-600 hover:text-red-800 text-xs font-medium"
                                >Descarte</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-6 text-center text-gray-500 text-sm">
                            Nenhum retalho cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $scraps->links() }}
    </div>
</div>