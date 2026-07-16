@props(['tenant', 'slug'])

<!-- SideNavBar (Desktop) -->
<nav class="hidden md:flex fixed left-0 top-0 h-screen flex-col p-4 z-50 border-slate-400 dark:border-white/10 w-64 text-slate-700 dark:text-slate-600 border-r">
    <!-- Header Branding -->
    <div class="flex items-center gap-3 mb-8 px-2 mt-2">
        <div class="w-10 h-10 rounded-xl bg-linear-to-tr from-indigo-500 to-purple-600 flex items-center justify-center border border-white/15 shadow-md">
            <i data-lucide="factory" class="h-5 w-5 text-slate-700 dark:"></i>
        </div>
        <div>
            <h1 class="text-base font-bold text-slate-700 dark:text-slate-100 tracking-tight truncate max-w-35">{{ $tenant->name }}</h1>
            <p class="text-[10px] font-mono tracking-wider uppercase text-slate-700 dark:text-slate-400">Glass Edition v2.4</p>
        </div>
    </div>

    <!-- Navigation Links -->
    <div class="flex flex-col gap-1 flex-1 overflow-y-auto custom-scrollbar">
        <x-nav-item :href="route('tenant.dashboard', ['tenant' => $slug])"
                    icon="layout-dashboard"
                    label="Dashboard"
                    :active="request()->routeIs('tenant.dashboard')" />

        <x-nav-section label="Cadastros" />

        <x-nav-item :href="route('tenant.environments', ['tenant' => $slug])"
                    icon="door-open"
                    label="Ambientes"
                    :active="request()->routeIs('tenant.environments')" />

        <x-nav-item :href="route('tenant.measurement-units', ['tenant' => $slug])"
                    icon="ruler"
                    label="Unidades de Medida"
                    :active="request()->routeIs('tenant.measurement-units')" />

        <x-nav-item :href="route('tenant.suppliers', ['tenant' => $slug])"
                    icon="truck"
                    label="Fornecedores"
                    :active="request()->routeIs('tenant.suppliers')" />

        <x-nav-item :href="route('tenant.employees', ['tenant' => $slug])"
                    icon="contact-2"
                    label="Funcionários"
                    :active="request()->routeIs('tenant.employees')" />

        <x-nav-section label="CRM" />

        <x-nav-item :href="route('tenant.clients', ['tenant' => $slug])"
                    icon="users-2"
                    label="Clientes"
                    :active="request()->routeIs('tenant.clients')" />

        <x-nav-item :href="route('tenant.crm', ['tenant' => $slug])"
                    icon="kanban"
                    label="Funil de Vendas"
                    :active="request()->routeIs('tenant.crm')" />

        <x-nav-section label="Estoque" />

        <x-nav-item :href="route('tenant.products', ['tenant' => $slug])"
                    icon="boxes"
                    label="Produtos"
                    :active="request()->routeIs('tenant.products')" />

        <x-nav-section label="Projetos & Vendas" />

        <x-nav-item :href="route('tenant.projects', ['tenant' => $slug])"
                    icon="drafting-compass"
                    label="Kanban de Projetos"
                    :active="request()->routeIs('tenant.projects')" />

        <x-nav-item :href="route('tenant.service-orders', ['tenant' => $slug])"
                    icon="hammer"
                    label="Ordens de Serviço"
                    :active="request()->routeIs('tenant.service-orders')" />

        <x-nav-section label="Documentação" />

        <x-nav-item :href="route('tenant.docs', ['tenant' => $slug])"
                    icon="book-open"
                    label="Documentação"
                    :active="request()->routeIs('tenant.docs')" />

        <x-nav-section label="Configurações" />

        <x-nav-item :href="route('tenant.settings.roles', ['tenant' => $slug])"
                    icon="shield-check"
                    label="Cargos & Permissões"
                    :active="request()->routeIs('tenant.settings.roles')" />

        <x-nav-item :href="route('tenant.settings.profile', ['tenant' => $slug])"
                    icon="user-circle"
                    label="Meu Perfil"
                    :active="request()->routeIs('tenant.settings.profile')" />
    </div>

    <!-- Footer Links -->
    <div class="flex flex-col gap-1 pt-4 border-t  border-slate-400 dark:border-white/10">
        <span class="text-[10px] font-mono text-slate-500 px-4 py-2 uppercase tracking-wider">Usuário: {{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('tenant.logout', ['tenant' => $slug]) }}" class="inline w-full">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-white/5 hover:text-slate-400 opacity-85 transition-all cursor-pointer">
                <i data-lucide="log-out" class="h-4.5 w-4.5 text-slate-400"></i>
                <span>Sair</span>
            </button>
        </form>
    </div>
</nav>
