## Phase 6: Operations & Integrations

### Phase 6.1: Syncs & Platform Billing
- `[ ]` **Task 6.1.1: Google Calendar Bidirectional Sync (US-7.1)**
  - **Description:** Build the `calendar_events` and `calendar_event_types` tables. Integrate Google Calendar OAuth. Enable bidirectional synchronization: event updates in the ERP update Google Calendar; incoming Google Calendar webhooks update ERP schedules.
  - **Feature Test Acceptance Criteria (`tests/Feature/GoogleCalendarSyncTest.php`):**
    - Test that creating/updating an event in the ERP triggers a calendar sync request.
    - Test that receiving a mocked Google Calendar webhook updates the date in the local database.

- `[ ]` **Task 6.1.2: Tenant Subscription & Billing Control (Asaas) (US-7.3)**
  - **Description:** Implement subscription plans configuration interface for Super Admin. Hook into Asaas billing webhook events to track tenant subscriptions. If payment is overdue beyond the grace period, automatically suspend the tenant, blocking users from accessing dashboards. Reactivate upon receipt of payment confirmation webhooks.
  - **Feature Test Acceptance Criteria (`tests/Feature/TenantBillingControlTest.php`):**
    - Verify that a tenant is created with a subscription.
    - Verify that a subscription overdue webhook suspends the tenant and blocks dashboard authentication.
    - Verify that a payment webhook reactivates the tenant immediately.

- `[ ]` **Task 6.1.3: Super Admin Platform Dashboard (US-7.2)**
  - **Description:** Build the Super Admin control panel to monitor SaaS metrics: MRR, total active tenants, and churn rate. Enable manual suspension or activation of tenant organizations.
  - **Feature Test Acceptance Criteria (`tests/Feature/SuperAdminDashboardTest.php`):**
    - Verify that dashboard queries return accurate MRR and active tenant metrics.
    - Verify that manually suspending a tenant immediately blocks user access.

### Phase 6.2: Custom Dashboards & Alerts
- `[ ]` **Task 6.2.1: Customizable Dashboard Widgets (US-2.1)**
  - **Description:** Implement dashboard grid with up to 6 custom widget slots. Support configuration options (Operational, Sales/Projects, Financial, WhatsApp). Save widget arrangements to the user's database settings profile.
  - **Feature Test Acceptance Criteria (`tests/Feature/DashboardWidgetsTest.php`):**
    - Test saving and loading custom user widget selections.
    - Assert dashboard metrics are compiled without heavy database overhead.

- `[ ]` **Task 6.2.2: WhatsApp Conversation Inactivity Alert Widget (US-2.2)**
  - **Description:** Build the inactivity checker widget. Count active conversations where client messages have remained unanswered for over 2 hours. Link widget to redirect to Chat tab with inactive filter.
  - **Feature Test Acceptance Criteria (`tests/Feature/WhatsappInactivityAlertTest.php`):**
    - Test that conversations unanswered for over 2 hours are counted in the alert query.
    - Test that accessing the chat dashboard filter returns the expected list of inactive sessions.
