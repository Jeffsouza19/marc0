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

