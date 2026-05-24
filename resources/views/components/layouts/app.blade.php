<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Marc0 ERP') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=JetBrains+Mono:wght@500&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="antialiased bg-background text-on-surface">
    @if (app(\App\Support\TenantManager::class)->hasTenant() && auth()->check())
        @php
            $tenant = app(\App\Support\TenantManager::class)->getTenant();
            $slug = $tenant->slug;
        @endphp

        <div class="min-h-screen flex flex-col md:flex-row">
            <!-- Mobile Top Navigation -->
            <header class="md:hidden sticky top-0 z-50 flex justify-between items-center w-full px-margin h-16 bg-surface-container-lowest border-b border-surface-variant">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined text-primary">menu</span>
                    <span class="font-headline-sm text-headline-sm font-bold text-primary">Marc0 ERP</span>
                </div>
                <div class="flex items-center gap-md">
                    <a href="{{ route('tenant.settings.profile', ['tenant' => $slug]) }}" class="text-sm font-medium text-on-surface hover:text-secondary transition-colors">
                        {{ auth()->user()->name }}
                    </a>
                </div>
            </header>

            <!-- SideNavBar (Desktop) -->
            <nav class="hidden md:flex fixed left-0 top-0 h-screen flex-col p-md z-40 bg-primary-container w-64">
                <!-- Header -->
                <div class="flex items-center gap-md mb-xl px-sm">
                    <div class="w-10 h-10 rounded bg-surface-container-lowest flex items-center justify-center border border-on-primary-fixed-variant">
                        <span class="material-symbols-outlined text-on-primary-container filled-icon">factory</span>
                    </div>
                    <div>
                        <h1 class="font-headline-sm text-headline-sm text-white truncate max-w-[140px]">{{ $tenant->name }}</h1>
                        <p class="font-label-md text-label-md text-on-primary-container">Shop Floor v2.4</p>
                    </div>
                </div>
                <!-- Navigation Links -->
                <div class="flex flex-col gap-sm flex-1 overflow-y-auto custom-scrollbar">
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.dashboard') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.dashboard', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">dashboard</span>
                        <span class="font-label-md text-label-md">Dashboard</span>
                    </a>

                    <div class="px-md pt-md pb-xs text-[10px] font-bold text-on-primary-container opacity-50 uppercase tracking-widest">Cadastros</div>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.environments') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.environments', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">meeting_room</span>
                        <span class="font-label-md text-label-md">Ambientes</span>
                    </a>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.measurement-units') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.measurement-units', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">straighten</span>
                        <span class="font-label-md text-label-md">Unidades de Medida</span>
                    </a>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.suppliers') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.suppliers', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">local_shipping</span>
                        <span class="font-label-md text-label-md">Fornecedores</span>
                    </a>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.employees') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.employees', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">badge</span>
                        <span class="font-label-md text-label-md">Funcionários</span>
                    </a>

                    <div class="px-md pt-md pb-xs text-[10px] font-bold text-on-primary-container opacity-50 uppercase tracking-widest">CRM</div>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.clients') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.clients', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">group</span>
                        <span class="font-label-md text-label-md">Clientes</span>
                    </a>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.crm') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.crm', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">view_kanban</span>
                        <span class="font-label-md text-label-md">Funil de Vendas</span>
                    </a>

                    <div class="px-md pt-md pb-xs text-[10px] font-bold text-on-primary-container opacity-50 uppercase tracking-widest">Estoque</div>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.products') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.products', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">inventory_2</span>
                        <span class="font-label-md text-label-md">Produtos</span>
                    </a>

                    <div class="px-md pt-md pb-xs text-[10px] font-bold text-on-primary-container opacity-50 uppercase tracking-widest">Projetos & Vendas</div>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.projects') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.projects', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">design_services</span>
                        <span class="font-label-md text-label-md">Kanban de Projetos</span>
                    </a>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.service-orders') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.service-orders', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">engineering</span>
                        <span class="font-label-md text-label-md">Ordens de Serviço</span>
                    </a>

                    <div class="px-md pt-md pb-xs text-[10px] font-bold text-on-primary-container opacity-50 uppercase tracking-widest">Configurações</div>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.settings.roles') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.settings.roles', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">security</span>
                        <span class="font-label-md text-label-md">Cargos & Permissões</span>
                    </a>
                    <a class="flex items-center gap-md px-md py-sm {{ request()->routeIs('tenant.settings.profile') ? 'bg-on-primary-fixed-variant text-white' : 'text-white opacity-70 hover:bg-on-primary-fixed-variant/50' }} rounded-lg scale-95 duration-75" href="{{ route('tenant.settings.profile', ['tenant' => $slug]) }}">
                        <span class="material-symbols-outlined">person</span>
                        <span class="font-label-md text-label-md">Meu Perfil</span>
                    </a>
                </div>
                <!-- Footer Links -->
                <div class="flex flex-col gap-sm pt-md border-t border-on-primary-fixed-variant">
                    <span class="text-xs text-on-primary-container opacity-60 px-md py-sm truncate max-w-[200px]">Olá, {{ auth()->user()->name }}</span>
                    <a class="flex items-center gap-md px-md py-sm text-on-primary-container opacity-70 hover:bg-on-primary-fixed-variant/50 rounded-lg transition-colors scale-95 duration-75" href="#">
                        <span class="material-symbols-outlined">logout</span>
                        <span class="font-label-md text-label-md">Log Out</span>
                    </a>
                </div>
            </nav>

            <!-- Main Content Area -->
            <main class="flex-1 md:ml-64 p-margin md:p-lg max-w-[1440px] w-full mx-auto flex flex-col gap-lg">
                {{ $slot }}
            </main>
        </div>
    @else
        <!-- Central / Guest layouts slot -->
        <div class="min-h-screen w-full">
            {{ $slot }}
        </div>
    @endif

    @fluxScripts
</body>
</html>
