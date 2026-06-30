<div>
    <div class="flex justify-between items-end pb-4 border-b border-white/10 mb-6">
        <x-page-header label="Cadastros" title="Funcionários" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        {{-- Form --}}
        <x-crud-form model-label="Funcionário" :editing-id="$editingId">
            <form wire:submit="save" class="flex flex-col gap-4">
                <x-input label="Nome" name="slug" wire:model="name" :disabled="$editingId" placeholder="Nome"/>
                <x-input label="Telefone" name="phone" wire:model="phone" :disabled="$editingId" placeholder="Telefone"/>
                <x-input label="Email" name="email" wire:model="email" placeholder="Email" />
                <x-input label="Documento" name="cpf_cnpj" wire:model="cpf_cnpj" placeholder="Documento" />
                <x-input label="Cargo" name="job_title" wire:model="job_title" placeholder="Cargo" />
                <x-input label="Salario" name="salary" wire:model="salary" placeholder="Salario" />
                <x-input type="date" label="Admissão" name="admission_date" wire:model="admission_date" placeholder="Admissão" />
                <x-input type="date" label="Demissão" name="dismissal_date" wire:model="dismissal_date" placeholder="Demissão" />

                <div class="flex flex-col gap-1">
                    <label class="font-mono text-[10px] font-semibold text-slate-400 uppercase">Usuário Associado</label>
                    <select wire:model="user_id" class="dark:bg-white/5 bg-black/5 border dark:border-white/10 border-black/10 rounded-xl px-3 py-2 text-xs text-slate-700 dark:text-white placeholder-slate-400 focus:ring-1 focus:ring-indigo-400 focus:outline-none">
                        <option value="" class="bg-[#111424]">Nenhum</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" class="bg-[#111424]">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id') <span class="text-rose-400 font-mono text-[10px] mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-2 pt-2 border-t border-white/10 mt-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-linear-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg">
                        {{ $editingId ? 'Atualizar' : 'Criar' }}
                    </button>
                    @if ($editingId)
                        <button type="button"
                                wire:click="resetForm"
                                class="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </x-crud-form>

        {{-- List --}}
        <div class="md:col-span-8">
            @php
                $headers = [
                    ['label' => 'Nome', 'class' => 'px-5 py-3 font-bold text-slate-700 dark:text-white', 'name' => 'name'],
                    ['label' => 'Contato', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'phone'],
                    ['label' => 'Email', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'email'],
                    ['label' => 'Documento', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'cpf_cnpj'],
                    ['label' => 'Cargo', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'job_title'],
                    ['label' => 'Salário', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'salary'],
                    ['label' => 'Admissão', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'admission_date'],
                    ['label' => 'Demissão', 'class' => 'px-5 py-3 text-slate-600 dark:text-slate-400', 'name' => 'dismissal_date'],
                    ['label' => 'Ações', 'class' => 'text-right', 'name' => 'action']
                ]
            @endphp
            <x-crud-list title="Funcionários Cadastrados" :is-empty="$employees->isEmpty()" empty-message="Nenhum ambiente encontrado." :items="$employees" :headers="$headers" />
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            lucide.createIcons();
        });
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', () => {
                lucide.createIcons();
            });
        });
    </script>
</div>
