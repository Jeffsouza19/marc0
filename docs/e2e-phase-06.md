# End-to-End Verification Guide - Phase 06

## Google Calendar Sync
1. **Create Event:**
   - Log in as a tenant user.
   - Create a new calendar event.
   - Verify that an outgoing HTTP request was sent to Google API (mocked in tests).
2. **Receive Webhook:**
   - Simulate a Google Webhook POST request to `/webhooks/google-calendar`.
   - Verify the event dates are updated in the database.

## Tenant Billing (Asaas)
1. **Subscription Overdue:**
   - Simulate an Asaas Webhook `PAYMENT_OVERDUE` for a tenant's subscription.
   - Attempt to access the tenant dashboard.
   - Verify access is blocked with a 403 error.
2. **Payment Received:**
   - Simulate an Asaas Webhook `PAYMENT_RECEIVED`.
   - Attempt to access the dashboard again.
   - Verify access is restored (200 OK).

## Super Admin Dashboard
1. **View Metrics:**
   - Log in as a Super Admin (user with no `tenant_id`).
   - Access `/admin/dashboard`.
   - Verify MRR and Active Tenant counts are correct.
2. **Suspend Tenant:**
   - Click "Suspend" next to a tenant in the admin list.
   - Verify the tenant status changed to "Suspended".

## Dashboard Widgets
1. **Customize Layout:**
   - Log in as a tenant user.
   - Submit a list of up to 6 widget names to `/settings/dashboard/widgets`.
   - Verify they are saved to the user profile.
2. **WhatsApp Inactivity:**
   - Ensure a conversation has a client message older than 2 hours.
   - Verify it appears in the `Conversation::inactive()` query results.
