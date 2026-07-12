<div>
    <flux:modal wire:model.self="show" name="project-details" class="glass-heavy border border-white/12 rounded-2xl p-6 shadow-2xl animate-scale-up overflow-y-auto">
        @if($project)
        <div class="space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-1">
                        {{ $project->name }}
                        <span class="text-sm font-normal text-slate-400 ml-2">PRJ-{{ $project->id }}</span>
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Cliente: {{ $project->client_name }} {{ $project->client_email ? ' - ' . $project->client_email : '' }}</p>
                </div>

                <div class="flex items-center gap-2 bg-black/5 border-black/10 dark:bg-white/5 border dark:border-white/10 p-2 rounded-xl mr-10">
                    <select wire:model.live="selectedVersionId" class="dark:bg-zinc-800 bg-white border dark:border-white/10 border-black/10 rounded-lg px-3 py-1.5 text-xs font-bold text-slate-700 dark:text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none">
                        @foreach($project->versions as $v)
                            <option value="{{ $v->id }}">{{ $v->name }} - {{ ucfirst(__($v->status)) }}</option>
                        @endforeach
                    </select>
                    <button wire:click="cloneVersion" title="Clonar Versão" class="p-1.5 bg-white/10 hover:bg-white/20 rounded-lg text-slate-700 dark:text-slate-300 border border-black/10 dark:border-white/10 transition-colors cursor-pointer">
                        <i data-lucide="copy" class="h-4 w-4"></i>
                    </button>
                    <button wire:click="newVersion" title="Nova Versão" class="p-1.5 bg-indigo-500 hover:bg-indigo-600 rounded-lg text-white transition-colors cursor-pointer shadow-sm">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 w-full">
                <!-- Items Section -->
                <div class="space-y-4">
                    <h4 class="text-lg font-bold text-slate-700 dark:text-white border-b  border-black/10 dark:border-white/10 pb-2">Itens do Projeto</h4>

                    @if($version && $version->items->count() > 0)
                        <div class="space-y-2 max-h-[50vh] overflow-y-auto">
                            @foreach($version->items as $item)
                                <div class="flex items-center justify-between dark:bg-white/5 bg-black/5 border  border-black/10 dark:border-white/10 p-3 rounded-xl">
                                    <div>
                                        <p class="text-sm font-bold text-slate-700 dark:text-white">{{ $item->product->slug ?? 'Produto Desconhecido' }}</p>
                                        <p class="text-xs text-slate-600 dark:text-slate-400">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <x-input
                                            type="number"
                                            min="1"
                                            step="0.01"
                                            class="w-20 text-sm"
                                            value="{{ $item->quantity }}"
                                            wire:change="updateQuantity({{ $item->id }}, $event.target.value)"
                                        />
                                        <button wire:click="removeItem({{ $item->id }})" class="text-red-400 hover:text-red-300 p-1">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-right text-sm font-bold text-slate-700 dark:text-white pt-2">
                            Total: R$ {{ number_format($version->total_amount, 2, ',', '.') }}
                        </div>
                    @else
                        <p class="text-sm text-slate-400">Nenhum item adicionado.</p>
                    @endif

                    <div class="dark:bg-white/5 bg-black/5 border  border-black/10 dark:border-white/10 p-4 rounded-xl space-y-3">
                        <h5 class="text-sm font-bold text-slate-700 dark:text-white">Adicionar Item</h5>
                        <div class="flex gap-2">
                            <div class="flex-1">
                                <select wire:model="selectedProductId" class="dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 rounded-xl px-3 py-2 text-xs text-slate-700 dark:text-white placeholder-slate-400 focus:ring-1 focus:ring-indigo-400 w-full focus:outline-none">
                                    <option value="">Selecione um produto</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->slug }} ({{ $product->brand }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-input type="number" wire:model="quantity" min="1" step="0.01" class="w-20 text-sm" placeholder="Qtd" />
                            <button wire:click="addItem" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm font-bold transition-colors">
                                Add
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Images Section -->
                <div class="space-y-4">
                    <h4 class="text-lg font-bold ext-slate-700 dark:text-white border-b  border-black/10 dark:border-white/10 pb-2">Imagens</h4>

                    @if($version && $version->images->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3 max-h-[50vh] overflow-y-auto mb-15">
                            @foreach($version->images as $image)
                                <div class="relative group aspect-video rounded-lg overflow-hidden border border-white/10 cursor-pointer" wire:click="openImagePreview('{{ $image->url }}')">
                                    <img src="{{ $image->url }}" alt="Project Image" class="w-full h-full object-cover">
                                    <button wire:click.stop="removeImage({{ $image->id }})" class="absolute top-2 right-2 bg-red-500/80 hover:bg-red-500 text-white p-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                        <i data-lucide="trash-2" class="h-3 w-3"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @elseif(! $version || $version->images->isEmpty())
                        <p class="text-sm text-slate-400">Nenhuma imagem adicionada nesta versão.</p>
                    @endif
                    <div class="dark:bg-white/5 bg-black/5 border  border-black/10 dark:border-white/10 p-4 rounded-xl space-y-3">
                        <h5 class="text-sm font-bold text-slate-700 dark:text-white">Adicionar Imagem</h5>
                        <div class="flex items-center gap-2">
                            <input type="file" wire:model="newImage" accept="image/*" class="max-w-xs text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-500/20 file:text-indigo-400 hover:file:bg-indigo-500/30" />
                            <button wire:click="uploadImage" wire:loading.attr="disabled" wire:target="newImage" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm font-bold transition-colors disabled:opacity-50 cursor-pointer">
                                Enviar
                            </button>
                        </div>
                        @error('newImage') <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t  border-black/10 dark:border-white/10">
                @if(strtolower($project->kanbanStage?->name ?? '') === 'approved')
                    <a href="{{ route('tenant.projects.finalize', ['tenant' => $project->tenant->slug, 'project' => $project->id]) }}" class="px-4 py-2 bg-indigo-500 hover:bg-indigo-600 border border-indigo-500/50 text-white font-mono text-xs font-bold rounded-xl transition-all flex items-center justify-center shadow-[0_0_15px_rgba(99,102,241,0.5)] cursor-pointer">
                        Visualizar Venda
                    </a>
                @endif
                <button wire:click="closeModal" class="px-4 py-2 bg-black/10 hover:bg-black/15 border-black/10 text-slate-700 dark:bg-white/10 dark:hover:bg-white/15 border dark:border-white/10 dark:text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer">
                    Fechar
                </button>
            </div>
        </div>
        @endif
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.hook('morph.updated', () => {
                    if(typeof lucide !== 'undefined') lucide.createIcons();
                });
            });
        </script>
    </flux:modal>

    <!-- Image Preview Modal -->
    <flux:modal wire:model.self="showImagePreview" name="image-preview"  class="w-full max-w-5xl">
        <div class="relative flex items-center justify-center p-2">
            @if($previewImageUrl)
                <img src="{{ $previewImageUrl }}" class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">
            @endif
        </div>
    </flux:modal>
</div>
