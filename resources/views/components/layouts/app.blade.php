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
<body class="antialiased bg-transparent text-slate-100 relative min-h-screen">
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
            <nav class="hidden md:flex fixed left-0 top-0 h-screen flex-col p-4 z-50 bg-[#0d0f21]/45 backdrop-blur-xl border-r border-white/10 w-64 text-slate-300">
                <!-- Header Branding -->
                <div class="flex items-center gap-3 mb-8 px-2 mt-2">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center border border-white/15 shadow-md">
                        <i data-lucide="factory" class="h-5 w-5 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-bold text-white tracking-tight truncate max-w-[140px]">{{ $tenant->name }}</h1>
                        <p class="text-[10px] font-mono tracking-wider uppercase text-slate-400">Glass Edition v2.4</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="flex flex-col gap-1 flex-1 overflow-y-auto custom-scrollbar">
                    <a href="{{ route('tenant.dashboard', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.dashboard') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="layout-dashboard" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.dashboard') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Dashboard</span>
                    </a>

                    <div class="px-4 pt-4 pb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Cadastros</div>
                    
                    <a href="{{ route('tenant.environments', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.environments') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="door-open" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.environments') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Ambientes</span>
                    </a>

                    <a href="{{ route('tenant.measurement-units', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.measurement-units') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="ruler" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.measurement-units') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Unidades de Medida</span>
                    </a>

                    <a href="{{ route('tenant.suppliers', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.suppliers') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="truck" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.suppliers') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Fornecedores</span>
                    </a>

                    <a href="{{ route('tenant.employees', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.employees') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="contact-2" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.employees') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Funcionários</span>
                    </a>

                    <div class="px-4 pt-4 pb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">CRM</div>
                    
                    <a href="{{ route('tenant.clients', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.clients') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="users-2" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.clients') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Clientes</span>
                    </a>

                    <a href="{{ route('tenant.crm', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.crm') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="kanban" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.crm') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Funil de Vendas</span>
                    </a>

                    <div class="px-4 pt-4 pb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Estoque</div>
                    
                    <a href="{{ route('tenant.products', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.products') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="boxes" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.products') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Produtos</span>
                    </a>

                    <div class="px-4 pt-4 pb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Projetos & Vendas</div>
                    
                    <a href="{{ route('tenant.projects', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.projects') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="drafting-compass" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.projects') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Kanban de Projetos</span>
                    </a>

                    <a href="{{ route('tenant.service-orders', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.service-orders') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="hammer" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.service-orders') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Ordens de Serviço</span>
                    </a>

                    <div class="px-4 pt-4 pb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Configurações</div>
                    
                    <a href="{{ route('tenant.settings.roles', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.settings.roles') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="shield-check" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.settings.roles') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Cargos & Permissões</span>
                    </a>

                    <a href="{{ route('tenant.settings.profile', ['tenant' => $slug]) }}" 
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ request()->routeIs('tenant.settings.profile') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85' }}">
                        <i data-lucide="user-circle" class="h-4.5 w-4.5 {{ request()->routeIs('tenant.settings.profile') ? 'text-indigo-400' : 'text-slate-400' }}"></i>
                        <span>Meu Perfil</span>
                    </a>
                </div>

                <!-- Footer Links -->
                <div class="flex flex-col gap-1 pt-4 border-t border-white/10">
                    <span class="text-[10px] font-mono text-slate-500 px-4 py-2 uppercase tracking-wider">Usuário: {{ auth()->user()->name }}</span>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white opacity-85 transition-all">
                        <i data-lucide="log-out" class="h-4.5 w-4.5 text-slate-400"></i>
                        <span>Sair</span>
                    </a>
                </div>
            </nav>

            <!-- Main Page Layout Wrapper -->
            <div class="flex-1 flex flex-col min-w-0 md:ml-64 min-h-screen relative">
                <!-- Global Header -->
                <header class="sticky top-0 z-30 flex justify-between items-center w-full px-6 h-16 bg-[#070913]/30 backdrop-blur-xl border-b border-white/10 shrink-0">
                    <div class="flex items-center gap-4">
                        <button class="md:hidden text-white hover:bg-white/10 p-2 rounded-xl transition-colors outline-none cursor-pointer">
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>
                        <span class="text-lg font-bold text-white md:hidden">Marc0 ERP</span>
                        
                        <!-- Global Search Bar -->
                        <div class="hidden md:flex items-center bg-white/5 border border-white/10 focus-within:border-indigo-400 focus-within:ring-2 focus-within:ring-indigo-950/45 rounded-xl px-3 py-1.5 transition-all w-80">
                            <i data-lucide="search" class="h-4 w-4 text-slate-400 mr-2 shrink-0"></i>
                            <input type="text" placeholder="Pesquisar..." class="bg-transparent border-none text-xs text-white placeholder-slate-400 outline-none w-full">
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:bg-white/10 hover:text-white border border-white/5 transition-colors relative">
                            <i data-lucide="bell" class="h-4.5 w-4.5"></i>
                            <span class="absolute top-2.5 right-2.5 w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                        </button>
                        <button class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:bg-white/10 hover:text-white border border-white/5 transition-colors">
                            <i data-lucide="settings" class="h-4.5 w-4.5"></i>
                        </button>
                        
                        <div class="w-px h-5 bg-white/10 mx-1 hidden sm:block"></div>

                        <div class="flex items-center gap-2 pl-1">
                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center border border-white/20 shrink-0 text-[10px] font-bold text-white">
                                {{ substr(auth()->user()->name, 0, 2) }}
                            </div>
                            <div class="hidden lg:flex flex-col text-left">
                                <span class="text-xs font-semibold text-white leading-tight">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">ID: {{ auth()->user()->id }}</span>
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
