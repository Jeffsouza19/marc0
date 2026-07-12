<?php

declare(strict_types = 1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(function (Illuminate\Http\Request $request): string {
            if ($tenantSlug = $request->route('tenant')) {
                return route('login', ['tenant' => $tenantSlug]);
            }

            $tenant = app(App\Support\TenantManager::class)->getTenant();

            if ($tenant) {
                return route('login', ['tenant' => $tenant->slug]);
            }

            return route('central.landing');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
