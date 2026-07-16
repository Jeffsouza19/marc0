<?php

declare(strict_types = 1);

use App\Http\Middleware\TenantMiddleware;
use App\Models\Project;
use App\Support\TenantManager;
use Illuminate\Support\Facades\Route;

/** @var string $appUrl */
$appUrl        = config('app.url', 'localhost');
$centralDomain = parse_url($appUrl, PHP_URL_HOST) ?: 'localhost';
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

    Route::middleware(['auth'])->prefix('admin')->group(function (): void {
        Route::get('/dashboard', [App\Http\Controllers\Central\SuperAdminDashboardController::class, 'index'])->name('central.admin.dashboard');
        Route::post('/tenants/{tenant}/suspend', [App\Http\Controllers\Central\SuperAdminDashboardController::class, 'suspendTenant'])->name('central.admin.tenants.suspend');
        Route::post('/tenants/{tenant}/activate', [App\Http\Controllers\Central\SuperAdminDashboardController::class, 'activateTenant'])->name('central.admin.tenants.activate');
    });
});

// Tenant Subdomain Routes
Route::domain('{tenant}.' . $centralDomain)->middleware(['web', TenantMiddleware::class])->group(function (): void {
    // Resolution test route (used in TenantIsolationTest)
    Route::get('/test-tenant-resolution', function () {
        return app(TenantManager::class)->getTenantId();
    });

    // Password Login (Default)
    Route::get('/login', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
        return view('auth.login');
    })->name('login');

    // Magic Link Login Request
    Route::get('/login/magic', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
        return view('auth.login-magic');
    })->name('tenant.magic.login.request');

    // Magic Link Login Callback
    Route::get('/login/magic/{token}', [App\Http\Controllers\Auth\MagicLinkLoginController::class, 'login'])->name('tenant.magic.login');

    Route::get('/login/2fa', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
        /** @var TenantManager $tenantManager */
        $tenantManager = app(TenantManager::class);
        $tenantSlug    = (string) $tenantManager->getTenant()?->slug;

        return view('auth.login-2fa', ['tenantSlug' => $tenantSlug]);
    })->name('tenant.login.2fa');

    // Protected Tenant Routes
    Route::middleware(['auth'])->group(function (): void {
        Route::post('/logout', App\Http\Controllers\Auth\LogoutController::class)->name('tenant.logout');

        // Dashboard

        Route::get('/dashboard', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.dashboard');
        })->name('tenant.dashboard');

        Route::post('/settings/dashboard/widgets', [App\Http\Controllers\DashboardSettingsController::class, 'saveWidgets'])->name('tenant.settings.dashboard.widgets');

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

        // Phase 2.1 — Operational Registers
        Route::get('/environments', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.environments');
        })->name('tenant.environments');

        Route::get('/measurement-units', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.measurement-units');
        })->name('tenant.measurement-units');

        Route::get('/suppliers', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.suppliers');
        })->name('tenant.suppliers');

        Route::get('/employees', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.employees');
        })->name('tenant.employees');

        // Phase 2.2 — CRM
        Route::get('/clients', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.clients');
        })->name('tenant.clients');

        Route::get('/crm', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.crm');
        })->name('tenant.crm');

        // Phase 3 — Inventory
        Route::get('/products', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.products');
        })->name('tenant.products');

        // Phase 4 — Projects & Sales
        Route::get('/projects', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.projects');
        })->name('tenant.projects');

        Route::get('/projects/{project}/finalize', function (Project $project): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.projects.finalize', ['project' => $project]);
        })->name('tenant.projects.finalize');

        Route::get('/sales/{sale}/invoice', [App\Http\Controllers\Tenant\SaleController::class, 'invoice'])->name('tenant.sales.invoice');
        Route::get('/sales/{sale}/manifest', [App\Http\Controllers\Tenant\SaleController::class, 'manifest'])->name('tenant.sales.manifest');

        Route::get('/service-orders', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.service-orders');
        })->name('tenant.service-orders');

        // Documentation
        Route::get('/docs', function (): Illuminate\Contracts\View\Factory | Illuminate\Contracts\View\View {
            return view('tenant.docs');
        })->name('tenant.docs');
    });

    // WhatsApp Webhook (no auth required — external webhook)
    Route::post('/webhooks/whatsapp', [App\Http\Controllers\Webhooks\WhatsAppWebhookController::class, 'handle'])
        ->name('tenant.webhooks.whatsapp');

    // Asaas Webhook
    Route::post('/webhooks/asaas', [App\Http\Controllers\AsaasWebhookController::class, 'handle'])
        ->withoutMiddleware([Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]) // Assuming we disable CSRF for webhooks later, but Pest handles it
        ->name('tenant.webhooks.asaas');

    // Google Calendar Webhook
    Route::post('/webhooks/google-calendar', App\Http\Controllers\GoogleCalendarWebhookController::class)
        ->withoutMiddleware([Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
        ->name('tenant.webhooks.google-calendar');
});
