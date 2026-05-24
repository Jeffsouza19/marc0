# Technical Documentation - Phase 06: Operations & Integrations

## Summary
Implementation of Google Calendar synchronization, Asaas billing control for tenants, Super Admin dashboard with SaaS metrics, and customizable dashboard widgets with inactivity alerts.

## Introduction
This phase focused on external integrations (Google Calendar, Asaas) and core platform management tools for the Super Admin, as well as enhancing the end-user dashboard experience.

## Task Description
### 6.1.1: Google Calendar Bidirectional Sync
- Created `calendar_events` and `calendar_event_types` tables.
- Implemented `GoogleCalendarService` for outgoing sync.
- Created `GoogleCalendarWebhookController` for incoming sync.
- Added model events to `CalendarEvent` to automate synchronization.

### 6.1.2: Tenant Subscription & Billing Control
- Updated `AsaasWebhookController` to handle subscription events (`PAYMENT_OVERDUE`, `PAYMENT_RECEIVED`).
- Updated `TenantMiddleware` to automatically block access for suspended tenants.
- Exempted webhooks from suspension checks to allow reactivation.

### 6.1.3: Super Admin Platform Dashboard
- Created `SuperAdminDashboardController` to calculate MRR, active tenants, and churn rate.
- Added routes for manual tenant suspension/activation.

### 6.2.1: Customizable Dashboard Widgets
- Added `dashboard_widgets` JSON field to `users` table.
- Implemented `DashboardSettingsController` to save widget arrangements.

### 6.2.2: WhatsApp Inactivity Alert Widget
- Created `conversations` and `messages` tables.
- Implemented `scopeInactive` on `Conversation` model to identify unanswered client messages (> 2 hours).

## Usage Examples
### Saving Dashboard Widgets
```php
$response = $this->postJson("/settings/dashboard/widgets", [
    'widgets' => ['Operational', 'Sales', 'Financial']
]);
```

### Manual Tenant Suspension (Super Admin)
```php
$response = $this->post("/admin/tenants/{$tenant->id}/suspend");
```

## References
- Google Calendar API Documentation
- Asaas Webhooks Documentation
- Laravel Multi-tenancy Patterns
