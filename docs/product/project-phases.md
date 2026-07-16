# Marc0 ERP - Project Implementation Phases & Task List

This document outlines the structured phases, sub-phases, and individual tasks required to fully implement **Marc0 ERP**. It maps the features from the user stories (`docs/user-stories.md`), project description (`docs/project-description.md`), database schema (`docs/database-schema.md`), and UI designs (`docs/design/`).

Since this is a clean Laravel 13 boilerplate, all tasks are initially marked as `[ ]` (Pending). As components are built, they should be marked as `[x]` (Completed).

For each task, the automated feature test requirements are explicitly defined as acceptance criteria.

---

## Phase 1: Infrastructure, Multi-Tenancy & Authentication

### Phase 1.1: Database Schema & Multi-Tenancy Foundation
- `[ ]` **Task 1.1.1: Core Tenancy Migrations & Seeders**
  - **Description:** Implement database migrations for SaaS billing and tenancy tracking tables: `tenants`, `tenant_statuses`, `plans`, `plan_statuses`, `tenant_subscriptions`, `subscription_statuses`, `tenant_invoices`, `tenant_invoice_statuses`. Seed the lookup tables (`tenant_statuses`, `plan_statuses`, `subscription_statuses`, `tenant_invoice_statuses`) with default values.
  - **Feature Test Acceptance Criteria (`tests/Feature/TenancyDatabaseTest.php`):**
    - Verify database lookup tables are populated correctly with standard statuses (e.g., Active, Suspended, Past Due, Paid) after running seeders.
    - Validate that a `Tenant` model can be created and links to a status.

- `[ ]` **Task 1.1.2: Tenant Isolation & Subdomain Routing**
  - **Description:** Configure multi-tenancy routing using subdomain slugs. Set up a global tenant middleware that resolves the current tenant by slug or subdomain, and implement an Eloquent global scope (`TenantScope`) to automatically isolate queries on all tenant-specific models (by `tenant_id`).
  - **Feature Test Acceptance Criteria (`tests/Feature/TenantIsolationTest.php`):**
    - Verify that requests to tenant subdomain route correctly resolve the tenant.
    - Verify that user queries are isolated (a user from Tenant A cannot see/query Tenant B's data).
    - Verify that attempts to access an unregistered tenant subdomain return a 404 error page.

### Phase 1.2: User Authentication & Access Management
- `[ ]` **Task 1.2.1: Tenant Pre-Registration & Provisioning (US-1.1)**
  - **Description:** Build the Visitor-facing sales landing page and registration form. Collect Owner Name, Phone, CPF/CNPJ, Email, and Company Slug. Validate data and unique slug, redirect to payment/checkout page, auto-provision tenant organization/subscription, and send welcome email with first-access link.
  - **Feature Test Acceptance Criteria (`tests/Feature/TenantRegistrationTest.php`):**
    - Test that landing page submission registers the tenant and sends the welcome email.
    - Test registration validation errors for duplicate slug or invalid email formats.
    - Assert that a subscription record is created for the new tenant.

- `[ ]` **Task 1.2.2: Passwordless Magic Link Login (US-1.2)**
  - **Description:** Implement a magic link request form. Generate a secure, single-use, time-limited token (valid for 15 minutes) and send it via email to verified tenant users. Authenticate the user session upon clicking the link and redirect to the dashboard. Retain credentials/password login as fallback.
  - **Feature Test Acceptance Criteria (`tests/Feature/MagicLinkLoginTest.php`):**
    - Requesting a magic link sends an email with a signed URL containing the token.
    - Clicking the signed URL authenticates the user and logs them in.
    - Using an expired (older than 15 minutes) or double-accessed link fails to login and shows an error.

- `[ ]` **Task 1.2.3: Two-Factor Authentication (2FA) (US-1.3)**
  - **Description:** Add TOTP-based 2FA options in user settings. Generate and display QR codes for authentication apps. Prompt users to confirm with a 6-digit verification code before enabling. Challenge users for a 2FA code on subsequent logins when activated.
  - **Feature Test Acceptance Criteria (`tests/Feature/TwoFactorAuthenticationTest.php`):**
    - Test that user profile settings allow generating a 2FA secret and QR code.
    - Validate that enabling 2FA requires a correct TOTP code response.
    - Test that logging in redirects to 2FA verification screen when active, rejecting incorrect tokens and logging in on correct tokens.

- `[ ]` **Task 1.2.4: Role-Based Access Control Setup (US-1.4)**
  - **Description:** Configure Spatie ACL permissions. Create interface to manage custom roles (e.g. Designers, Installers, Sales managers) and assign permissions. Link employees to roles and protect routes/controllers using middleware.
  - **Feature Test Acceptance Criteria (`tests/Feature/RoleAccessControlTest.php`):**
    - Verify that a user assigned to a role without permission receives a 403 Forbidden response on protected endpoints.
    - Verify that users with approved permissions can access routes/APIs.

- `[ ]` **Task 1.2.5: Interactive Guided Onboarding Tour (US-1.5)**
  - **Description:** Build the onboarding tour view overlay for new tenant owners upon first login. Store an onboarding flag on the user settings database table to prevent redisplaying the tour.
  - **Feature Test Acceptance Criteria (`tests/Feature/OnboardingTourTest.php`):**
    - Assert that a new tenant owner's first dashboard page request includes the onboarding tour assets/scripts.
    - Test that closing/skipping the tour sets the completion flag in the database and subsequent requests do not load the tour overlay.

---

## Phase 2: Core Registers (Base Data) & CRM

### Phase 2.1: Supporting Operational Databases
- `[ ]` **Task 2.1.1: Environments (Rooms) Definition (US-3.4)**
  - **Description:** Set up the `environments` table migration. Build the CRUD routes, requests, controller, and views. Implement soft deletion.
  - **Feature Test Acceptance Criteria (`tests/Feature/EnvironmentsCrudTest.php`):**
    - Test that authenticated users can create, read, update, and delete environments.
    - Test that deleted environments are soft-deleted and omitted from listings, but historical links persist.

- `[ ]` **Task 2.1.2: Custom Measurement Units Management (US-3.5)**
  - **Description:** Set up the `measurement_units` table migration. Build the CRUD routes and options. Implement soft deletion.
  - **Feature Test Acceptance Criteria (`tests/Feature/MeasurementUnitsCrudTest.php`):**
    - Test CRUD operations for Measurement Units.
    - Verify that soft-deleted units are omitted from product creation dropdowns.

- `[ ]` **Task 2.1.3: Supplier Management (US-3.2)**
  - **Description:** Create the `suppliers` database table. Build a complete CRUD form for managing raw material suppliers, including Address relationship mapping. Implement soft deletion.
  - **Feature Test Acceptance Criteria (`tests/Feature/SupplierCrudTest.php`):**
    - Test supplier registration, updating, and validation (e.g., CPF/CNPJ verification).
    - Test soft deleting a supplier and that it is excluded from search options.

- `[ ]` **Task 2.1.4: Employee Registry & Role Association (US-3.3)**
  - **Description:** Create the `employees` table. Implement a CRUD panel to collect name, phone, email, CPF/CNPJ, cargo (role), salary, admission, dismissal date. Support optional association with user logins and soft deletion.
  - **Feature Test Acceptance Criteria (`tests/Feature/EmployeeCrudTest.php`):**
    - Verify creation, editing, and listing of employees.
    - Test that an employee can be successfully linked to a user login account.

### Phase 2.2: Lead Acquisition & CRM funnels
- `[ ]` **Task 2.2.1: Client CRM Details & Multi-Address Management**
  - **Description:** Create the `clients`, `addresses`, and pivot `addresses_clients` migrations. Build a client CRUD portal allowing users to save multiple billing/delivery addresses. Implement soft deletion.
  - **Feature Test Acceptance Criteria (`tests/Feature/ClientCrudTest.php`):**
    - Test client creation with multiple addresses.
    - Verify that client records are soft-deleted to maintain relation links on past projects.

- `[ ]` **Task 2.2.2: Visual CRM Funnel Board & WhatsApp Capture Webhook (US-3.1)**
  - **Description:** Build a visual Kanban pipeline board for CRM leads (`crm_leads` and `crm_pipeline_stages` tables). Configure a webhook endpoint for WhatsApp integrations that parses incoming phone numbers, matches existing clients, or creates a new client under the default "Lead" stage.
  - **Feature Test Acceptance Criteria (`tests/Feature/CrmWhatsappWebhookTest.php`):**
    - Mock incoming WhatsApp request; verify a new client and CRM Lead record are auto-created when the phone number is unrecognized.
    - Test moving a lead card on the Kanban board updates the lead's pipeline stage.

---

## Phase 3: Inventory & Stock Management

### Phase 3.1: Catalog & Inventory Tracking
- `[ ]` **Task 3.1.1: Product Catalog Registry (US-4.1)**
  - **Description:** Create the `products` table migration. Build the catalog CRUD form. Enforce a database unique constraint on the composite key `(slug, brand, supplier_id)`. Include purchase and suggested sales pricing, unit type, and supplier association.
  - **Feature Test Acceptance Criteria (`tests/Feature/ProductCatalogTest.php`):**
    - Test product creation succeeds and checks unique validation constraints.
    - Verify editing product prices and updating supplier associations.

- `[ ]` **Task 3.1.2: Immutable Stock Movements Ledger & Low Stock Alerts (US-4.2)**
  - **Description:** Set up `stock_movements` and `stock_movement_types` tables. Implement an immutable ledger where inventory additions and deductions are recorded. Prohibit direct updates/deletions on past movement records. Update consolidated `current_stock` and `total_value` columns on products automatically. Dispatch low-stock alert events.
  - **Feature Test Acceptance Criteria (`tests/Feature/StockMovementsTest.php`):**
    - Assert that adding a stock movement updates the consolidated stock and total inventory value correctly.
    - Test that attempts to update or delete a stock movement throw an exception or return a validation error.
    - Verify that deducting stock below the `min_stock` threshold triggers a low-stock notification/event.

- `[ ]` **Task 3.1.3: Usable Scrap & Offcut (Retalhos) Tracking (US-4.3)**
  - **Description:** Create `scraps` and `scrap_statuses` tables. Implement a form to log remnants (width, length, thickness, status). Enable searching/filtering available offcuts during the project estimation stage.
  - **Feature Test Acceptance Criteria (`tests/Feature/ScrapManagementTest.php`):**
    - Test creating a scrap record and confirming its dimensions.
    - Test reserving a scrap updates status to "Reserved".
    - Test consuming a scrap updates status to "Consumed".

### Phase 3.2: Procurement Automation
- `[ ]` **Task 3.2.1: NFe XML Invoice Imports & Supplier Provisioning (US-4.4)**
  - **Description:** Build a file import system for supplier NFe XMLs. Parse XML tags to identify items, billing schedules, and supplier info. Create a "De-Para" mapping screen to link XML items to existing catalog products or register new ones. Update stock quantities and costs, and automatically generate accounts payable entries.
  - **Feature Test Acceptance Criteria (`tests/Feature/NfeXmlImportTest.php`):**
    - Uploading a valid NFe XML file parses and creates matching stock movements.
    - Verify that product purchase prices are updated to match incoming XML item costs.
    - Confirm that accounts payable bills are automatically generated matching the XML payment dates/values.

---

## Phase 4: Project Management, Execution & Sales

### Phase 4.1: Design Versioning & Pipelines
- `[ ]` **Task 4.1.1: Versioned Project Proposals & Estimations (US-5.1)**
  - **Description:** Build database models and relationships for `projects`, `project_versions`, and `project_items`. Allow designers to create version iterations (v1, v2, v3) containing distinct product bills of materials. Provide a clone functionality. Enforce that only one version can be approved at a time.
  - **Feature Test Acceptance Criteria (`tests/Feature/ProjectVersioningTest.php`):**
    - Test project version creation and linking products.
    - Test that cloning a version replicates all items but links to a new version increment.
    - Verify that approving a project version blocks other versions from being marked approved.

- `[ ]` **Task 4.1.2: Visual Kanban Project Pipeline (US-5.2)**
  - **Description:** Build the visual Kanban board for projects using stages: Measurement, Drawing, Presentation, Revision, Approved, Canceled. Implement drag-and-drop actions. Prompt the user to confirm final sale terms and installments when moving a project card to "Approved".
  - **Feature Test Acceptance Criteria (`tests/Feature/ProjectKanbanTest.php`):**
    - Test moving a project card updates the database `kanban_stage_id`.
    - Verify that moving to "Approved" triggers the transition/redirect to finalize the sale.

- `[ ]` **Task 4.1.3: Service Order (OS) Generation & Scheduling (US-5.4)**
  - **Description:** Build database models for `service_orders` and `os_statuses`. Automatically generate a Service Order once a project version is approved, and provide an interface to assign field technicians and schedule execution.
  - **Feature Test Acceptance Criteria (`tests/Feature/ServiceOrderTest.php`):**
    - Verify that project approval automatically generates a new Service Order.
    - Test assigning employees and updating scheduled date details on the OS.

### Phase 4.2: Sales Closure & Bill of Materials
- `[ ]` **Task 4.2.1: Dual-Perspective Sales & Invoicing (US-5.3)**
  - **Description:** Build the `sales` and `sale_items` tables. On project approval, record the transaction.
    - **Client View (Invoice):** Render clean invoice summaries (only client-friendly descriptions and aggregated totals, omitting structural inputs).
    - **Internal View (Manifest):** Render detailed bills of materials (showing all materials, hardware, offcuts, and raw material costs) for production use.
  - **Feature Test Acceptance Criteria (`tests/Feature/SalesPerspectivesTest.php`):**
    - Verify that creating a sale logs appropriate items.
    - Test that client-facing view routes omit detailed component lists and costs.
    - Test that internal manifest route lists every product, cost, and stock deduction detail.

---

## Phase 5: Financial Lifecycle

### Phase 5.1: Cash Flow & Financial Tracking
- `[ ]` **Task 5.1.1: Accounts Payable & Receivable Management (US-6.1)**
  - **Description:** Implement `accounts_payable`, `payable_statuses`, `installments`, and `installment_statuses` models. Build dashboards showing monthly cash flows, accounts payable schedules, and accounts receivable installments. Set up status settlement actions.
  - **Feature Test Acceptance Criteria (`tests/Feature/AccountsLedgerTest.php`):**
    - Test CRUD operations for accounts payable and client installments.
    - Verify that marking an installment/payable as Paid updates the cash flow statements.

- `[ ]` **Task 5.1.2: Immutable Financial Transaction Logs (US-6.2)**
  - **Description:** Apply code/database restrictions ensuring that once a financial transaction, payment, or stock movement is marked "Paid" or "Settled", it cannot be edited or deleted. Implement correction/reversal workflows that issue new offsets referencing the original ID.
  - **Feature Test Acceptance Criteria (`tests/Feature/ImmutableFinancialLogsTest.php`):**
    - Verify that attempts to update or delete a settled installment/movement via API or controller throw an exception or validation error.
    - Test creating a reversal transaction correctly compensates the financial balance.

- `[ ]` **Task 5.1.3: Check Tracking Registry (US-6.5)**
  - **Description:** Create the `checks` and `check_statuses` tables. Implement a tracking index screen displaying: check number, bank, origin client, value, maturity date, and location holder. Maintain a transaction history of location changes.
  - **Feature Test Acceptance Criteria (`tests/Feature/CheckTrackingTest.php`):**
    - Test check registration and tracking history updates.
    - Confirm that changing the check's holder (e.g. from "In Hand" to "Deposited") adds a location history log entry.

### Phase 5.2: Payments & External Gateways
- `[ ]` **Task 5.2.1: Asaas Bank Gateway Integration & Payments (US-6.3)**
  - **Description:** Integrate Asaas payment API. Create settings panel for credentials. Automatically generate Pix, credit card, and Boleto links for sale installments. Handle incoming Asaas webhooks to settle installments when paid.
  - **Feature Test Acceptance Criteria (`tests/Feature/AsaasIntegrationTest.php`):**
    - Test that creating a sale installment triggers an Asaas payment request and stores the payment link/ID.
    - Test the webhook handler: mock incoming payment webhook (`PAYMENT_RECEIVED`) settles the local installment.

- `[ ]` **Task 5.2.2: Automated NF-e/NFS-e Invoice Issuance (US-6.4)**
  - **Description:** Build migrations for `invoices` and `invoice_statuses`. Integrate electronic invoicing. Trigger automatic invoice generation on payment confirmation. Email digital PDF/XML files to the client with the tenant's brand logo.
  - **Feature Test Acceptance Criteria (`tests/Feature/InvoiceIssuanceTest.php`):**
    - Verify that settling a payment status triggers invoice issuance.
    - Verify XML and PDF paths are populated and client email is queued.

- `[ ]` **Task 5.2.3: Payment-Triggered Employee Commissions (US-6.6)**
  - **Description:** Create `commissions` and `commission_statuses` tables. When a sale is made, log commission as "Pending" based on staff percentage settings. Transition status to "Available for Pay" only when the client's corresponding installment status becomes "Paid".
  - **Feature Test Acceptance Criteria (`tests/Feature/EmployeeCommissionsTest.php`):**
    - Test that creating a sale registers pending commissions.
    - Test that settling the sale installment updates commission status to "Available for Pay".

---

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
