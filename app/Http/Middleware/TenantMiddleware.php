<?php

declare(strict_types = 1);

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('tenant');

        if (! $slug) {
            $host          = $request->getHost();
            $url           = config('app.url');
            $urlStr        = is_string($url) ? $url : 'http://localhost';
            $centralDomain = parse_url($urlStr, PHP_URL_HOST) ?: 'localhost';
            $centralDomain = ltrim($centralDomain, '.');

            if ($host !== $centralDomain && str_ends_with($host, '.' . $centralDomain)) {
                $slug = substr($host, 0, -strlen('.' . $centralDomain));
            }
        }

        if (! $slug) {
            abort(404);
        }

        $tenant = Tenant::where('slug', $slug)->first();

        if (! $tenant) {
            abort(404);
        }

        // Check if tenant is suspended (except for webhooks)
        if (! $request->is('webhooks/*') && $tenant->status && $tenant->status->name === 'Suspended') {
            abort(403, 'Your organization account is suspended. Please contact support.');
        }

        // Bind the tenant to the manager
        app(TenantManager::class)->setTenant($tenant);

        // Bind Spatie Permission team
        app(PermissionRegistrar::class)->setPermissionsTeamId($tenant->id);

        // Remove the tenant parameter from the route parameters so controllers don't need to accept it
        if ($request->route()) {
            $request->route()->forgetParameter('tenant');
        }

        $response = $next($request);

        /** @var Response $response */
        return $response;
    }
}
