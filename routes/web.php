<?php

declare(strict_types = 1);

use App\Http\Middleware\TenantMiddleware;
use App\Support\TenantManager;
use Illuminate\Support\Facades\Route;

// Get central domain from app.url configuration
$centralDomain = parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost';
$centralDomain = ltrim($centralDomain, '.');

// Central Domain Routes
Route::domain($centralDomain)->group(function (): void {
    Route::get('/', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
        return view('central.landing');
    })->name('central.landing');

    Route::get('/register', function () {
        return redirect()->route('central.landing');
    })->name('central.register');

    Route::get('/checkout', [App\Http\Controllers\Auth\CheckoutController::class, 'show'])->name('central.checkout');
    Route::post('/checkout', [App\Http\Controllers\Auth\CheckoutController::class, 'process'])->name('central.checkout.process');
    Route::get('/checkout/success', [App\Http\Controllers\Auth\CheckoutController::class, 'success'])->name('central.checkout.success');
});

// Tenant Subdomain Routes
Route::domain('{tenant}.' . $centralDomain)->middleware(['web', TenantMiddleware::class])->group(function (): void {
    // Resolution test route (used in TenantIsolationTest)
    Route::get('/test-tenant-resolution', function () {
        return app(TenantManager::class)->getTenantId();
    });

    // Magic Link Login Request
    Route::get('/login', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
        return view('auth.login-magic');
    })->name('login');

    // Magic Link Login Callback
    Route::get('/login/magic/{token}', [App\Http\Controllers\Auth\MagicLinkLoginController::class, 'login'])->name('tenant.magic.login');

    // 2FA Challenge page
    Route::get('/login/2fa', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
        $tenantSlug = app(TenantManager::class)->getTenant()->slug;

        return view('auth.login-2fa', ['tenantSlug' => $tenantSlug]);
    })->name('tenant.login.2fa');

    // Protected Tenant Routes
    Route::middleware(['auth'])->group(function (): void {
        // Dashboard

        Route::get('/dashboard', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.dashboard');
        })->name('tenant.dashboard');

        // User Profile Settings
        Route::get('/settings/profile', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('settings.profile');
        })->name('tenant.settings.profile');

        // Role & Permission Settings
        Route::get('/settings/roles', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('settings.roles');
        })->name('tenant.settings.roles');

        // Test ACL routes
        Route::get('/test-project-access', function (): string {
            Gate::authorize('view-projects');

            return 'Access granted';
        });

        Route::get('/test-inventory-access', function (): string {
            Gate::authorize('view-inventory');

            return 'Access granted';
        });
    });
});
