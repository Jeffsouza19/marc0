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

