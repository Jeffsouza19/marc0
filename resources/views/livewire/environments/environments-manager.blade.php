<x-layouts.app>
    <div class="flex justify-between items-end pb-sm border-b border-surface-variant">
        <div>
            <p class="font-label-sm text-label-sm text-outline uppercase tracking-wider mb-xs">Cadastros</p>
            <h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">Ambientes</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mt-lg">
        {{-- Form --}}
        <div class="md:col-span-1 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">
                {{ $editingId ? 'Editar Ambiente' : 'Novo Ambiente' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-md">
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Slug</label>
                    <input
                        wire:model="slug"
                        type="text"
                        placeholder="cozinha"
                        class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary"
                    />
                    @error('slug') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-xs">Descrição</label>
                    <input
                        wire:model="description"
                        type="text"
                        placeholder="Cozinha"
                        class="w-full border border-surface-variant rounded px-sm py-xs bg-surface-container text-on-surface focus:outline-none focus:border-primary"
                    />
                    @error('description') <span class="text-error font-label-sm text-label-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-sm">
                    <button type="submit" class="flex-1 py-sm bg-primary text-on-primary rounded font-label-md text-label-md hover:opacity-90 transition-opacity">
                        {{ $editingId ? 'Atualizar' : 'Criar' }}
                    </button>
                    @if($editingId)
                        <button type="button" wire:click="resetForm" class="py-sm px-md border border-surface-variant rounded font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- List --}}
        <div class="md:col-span-2 bg-surface-container-lowest border border-surface-variant rounded-lg p-md">
            <h3 class="font-title-md text-title-md text-on-surface mb-md">Ambientes Cadastrados</h3>

            @if($environments->isEmpty())
                <p class="text-outline font-body-md text-body-md">Nenhum ambiente cadastrado.</p>
            @else
                <div class="flex flex-col gap-sm">
                    @foreach($environments as $environment)
                        <div class="flex items-center justify-between p-sm border border-surface-variant rounded hover:bg-surface-container-low transition-colors">
                            <div>
                                <p class="font-body-md text-body-md text-on-surface">{{ $environment->description }}</p>
                                <p class="font-label-sm text-label-sm text-outline">{{ $environment->slug }}</p>
                            </div>
                            <div class="flex gap-sm">
                                <button wire:click="edit({{ $environment->id }})" class="text-primary font-label-md text-label-md hover:underline">Editar</button>
                                <button wire:click="delete({{ $environment->id }})" wire:confirm="Deseja excluir este ambiente?" class="text-error font-label-md text-label-md hover:underline">Excluir</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
