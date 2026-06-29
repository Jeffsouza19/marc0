<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Marc0 ERP') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet"/>

    <!-- Icons (Lucide) -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="antialiased bg-transparent text-slate-700 dark:text-slate-100 relative min-h-screen">
    <!-- Animated Background Blobs -->
    <div class="mesh-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    @if (app(\App\Support\TenantManager::class)->hasTenant() && auth()->check())
        @php
            $tenant = app(\App\Support\TenantManager::class)->getTenant();
            $slug = $tenant->slug;
        @endphp

        <div class="relative z-10 flex min-h-screen">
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
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-white/5 hover:text-slate-400 opacity-85 transition-all">
                        <i data-lucide="log-out" class="h-4.5 w-4.5 text-slate-400"></i>
                        <span>Sair</span>
                    </a>
                </div>
            </nav>

            <!-- Main Page Layout Wrapper -->
            <div class="flex-1 flex flex-col min-w-0 md:ml-64 min-h-screen relative">
                <!-- Global Header -->
                <header class="sticky top-0 z-30 flex justify-between items-center w-full px-6 h-16 dark:bg-[#070913]/30 backdrop-blur-xl border-b border-slate-400 dark:border-white/10 shrink-0">
                    <div class="flex items-center gap-4">
                        <button class="md:hidden  hover:bg-white/10 p-2 rounded-xl transition-colors outline-none cursor-pointer">
                            <i data-lucide="menu" class="h-5 w-5 text-slate-700 dark:text-slate-100"></i>
                        </button>
                        <span class="text-lg font-bold text-slate-700 dark:text-slate-100 md:hidden">Marc0 ERP</span>

                        <!-- Global Search Bar -->
                        <div class="hidden md:flex items-center dark:bg-white/5 border border-black/20 dark:border-white/10 focus-within:border-indigo-400 focus-within:ring-2 focus-within:ring-indigo-950/45 rounded-xl px-3 py-1.5 transition-all w-80">
                            <i data-lucide="search" class="h-4 w-4 text-slate-600 dark:text-slate-400 mr-2 shrink-0"></i>
                            <input type="text" placeholder="Pesquisar..." class="bg-transparent border-none text-slate-600 dark:text-slate-200 text-xs  dark:placeholder-slate-400 placeholder-slate-600 outline-none w-full">
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-600 hover:bg-white/10 hover:text-slate-400 border border-black/20 dark:border-white/5 transition-colors relative">
                            <i data-lucide="bell" class="h-4.5 w-4.5"></i>
                            <span class="absolute top-2.5 right-2.5 w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                        </button>
                        <button class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-600 hover:bg-white/10 hover:text-slate-400 border border-black/20 dark:border-white/5 transition-colors">
                            <i data-lucide="settings" class="h-4.5 w-4.5"></i>
                        </button>

                        <div class="w-px h-5 bg-white/10 mx-1 hidden sm:block"></div>

                        <div class="flex items-center gap-2 pl-1">
                            <div class="w-8 h-8 rounded-xl bg-linear-to-tr from-indigo-500 to-purple-600 flex items-center justify-center border border-white/20 shrink-0 text-[10px] font-bold ">
                                {{ substr(auth()->user()->name, 0, 2) }}
                            </div>
                            <div class="hidden lg:flex flex-col text-left">
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200  leading-tight">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">ID: {{ auth()->user()->id }}</span>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Content Sheet Canvas -->
                <main class="flex-1 p-6 max-w-[1440px] w-full mx-auto overflow-y-auto animate-fade-in">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        <!-- Central / Guest layouts slot -->
        <div class="min-h-screen w-full relative z-10 flex items-center justify-center">
            {{ $slot }}
        </div>
    @endif

    @fluxScripts
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
