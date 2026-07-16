# Technical Documentation - Phase 1

## Summary
This document provides a technical overview of Phase 1 implementation for the Marc0 ERP platform. It details the multi-tenancy architecture, database schema, user authentication (magic links and 2FA), role-based access control (Spatie ACL), and onboarding flows.

## Introduction
Phase 1 establishes the foundational infrastructure of Marc0. The core objectives are database isolation per tenant, subdomain-based routing, secure passwordless authentication, self-contained multi-factor authentication, Spatie-based team permissions, and an interactive onboarding tour.

## Task Description
Implement the following features for Phase 1:
- **Core Tenancy Database & Seeders**: Models and relationships for Tenant, Subscription, Invoice, and Statuses.
- **Tenant Isolation & Subdomain Routing**: Dynamic resolver middleware and global Eloquent query scopes.
- **Pre-Registration & Auto-Provisioning**: Landing page registration using Flux UI and interactive mock checkout.
- **Magic Link Login**: Primary passwordless login using secure, single-use signed tokens.
- **Two-Factor Authentication (2FA)**: Self-contained, pure PHP TOTP service (RFC-6238) with QR code integration.
- **Role-Based Access Control (ACL)**: Scoped roles and permissions isolated per tenant team.
- **Guided Onboarding Tour**: Overlay tour component using Livewire.

---

## Architecture & Technical Details

### 1. Database Schema
The schema isolates tenant-specific tables and configures lookups:
- `tenants`: Primary entity container.
- `tenant_subscriptions` & `plans`: Subscriptions mapping to plans.
- `tenant_invoices`: Invoices for billing auditing.
- `magic_login_tokens`: Temporary storage for hashing magic login links.

### 2. Multi-Tenancy Resolution
- **`TenantManager`**: Singleton class resolving the active tenant during HTTP and console requests.
- **`TenantScope`**: Global query scope enforcing `tenant_id` constraints on models using the trait.
- **`BelongsToTenant`**: Trait automatically applying the scope and injecting the resolved tenant ID on model creation.
- **`TenantMiddleware`**: Resolves the tenant via the subdomain host, sets Spatie Permission's team context, and manages active/inactive states.

### 3. Pure-PHP TOTP Service (`TwoFactorService`)
To strictly adhere to zero external package addition guidelines, `TwoFactorService` implements:
- RFC-6238 compliant TOTP key generation.
- Base32 decoding logic.
- HMACS-SHA1 hashing to compute 6-digit verification codes.
- Drift verification to account for clock skew.
- QR Code generation url mapping.

---

## Usage Examples

### 1. Programmatically Resolving Tenants
```php
use App\Support\TenantManager;

$tenantManager = app(TenantManager::class);
if ($tenantManager->hasTenant()) {
    $tenantId = $tenantManager->getTenantId();
    $currentTenant = $tenantManager->getTenant();
}
```

### 2. Implementing Tenancy on a Model
```php
use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use BelongsToTenant;
}
```

### 3. Verifying a TOTP Code
```php
use App\Services\TwoFactorService;

$twoFactorService = app(TwoFactorService::class);
$isValid = $twoFactorService->verifyCode($user->two_factor_secret, $codeInput);
```

---

## References
- [Laravel 13 Documentation](https://laravel.com/docs/13.x)
- [Livewire 4 Documentation](https://livewire.laravel.com/docs)
- [Spatie Laravel Permission Teams](https://spatie.be/docs/laravel-permission/v6/basic-usage/teams-permissions)
- [RFC 6238 - TOTP: Time-Based One-Time Password Algorithm](https://tools.ietf.org/html/rfc6238)
