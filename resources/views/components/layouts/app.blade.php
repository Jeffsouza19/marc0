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
            <x-layouts.sidebar :tenant="$tenant" :slug="$slug" />

            <!-- Main Page Layout Wrapper -->
            <div class="flex-1 flex flex-col min-w-0 md:ml-64 min-h-screen relative">
                <x-layouts.header />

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
