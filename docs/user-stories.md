# User Stories - Marc0 ERP

## Overview

This document contains user stories for **Marc0**, a specialized white-label ERP/SaaS platform designed specifically for the woodworking (*marcenarias*) and stonework (*marmorarias*) industries. The system covers the entire business lifecycle, from lead acquisition and WhatsApp CRM integration to design project versioning (Kanban), stock/scrap management, and financial fulfillment.

**User Types:**
- **Visitor** - An unauthenticated business owner browsing the sales landing page.
- **Super Admin (Platform Owner)** - System administrator managing the SaaS platform, subscription plans, and tenant tenants.
- **Tenant Owner (Business Admin)** - The business owner of a specific woodworking or stonework business who manages their own instance, billing, employees, and settings.
- **Employee (Staff)** - Workers (designers, salespeople, inventory managers, field installers) with specific system roles.
- **Client (End-Customer)** - The customer purchasing custom furniture or stonework (interacts with billing, payment links, and invoices).

---

## 1. Onboarding, Authentication & Authorization

### US-1.1: Tenant Pre-Registration & Provisioning
**As a** Visitor  
**I want to** sign up for the platform via the landing page  
**So that** I can instantly provision a workspace for my company and start using the system

**Acceptance Criteria:**
- [ ] Sales landing page collects: Name, Phone, CPF/CNPJ, Email, and Company Slug.
- [ ] System validates that the Company Slug is unique (for tenant subdomain routing).
- [ ] User is redirected to a checkout page (payment/trial setup).
- [ ] Upon checkout approval, a new tenant database/workspace is automatically provisioned.
- [ ] Welcome email is sent to the tenant owner with first-access login instructions.

**Expected Result:** Tenant account and database are successfully created, and the owner is guided to start using the system.

---

### US-1.2: Passwordless Login (Magic Link)
**As a** User (Tenant Owner or Employee)  
**I want to** log in using a magic link sent to my email  
**So that** I can authenticate quickly and securely without remembering a password

**Acceptance Criteria:**
- [ ] Login screen provides an "Email Only" input for Magic Link authentication.
- [ ] System validates that the email belongs to an active tenant user.
- [ ] A secure, single-use, time-limited link (valid for 15 minutes) is generated and emailed.
- [ ] Clicking the magic link authenticates the user session and redirects them directly to the tenant dashboard.
- [ ] Standard login with password and password recovery is maintained as a fallback.

**Expected Result:** User is successfully authenticated via a secure link sent to their mailbox.

---

### US-1.3: Two-Factor Authentication (2FA)
**As a** User  
**I want to** enable Two-Factor Authentication (2FA)  
**So that** my business records and financial data are highly secure

**Acceptance Criteria:**
- [ ] User can enable/disable 2FA in their account profile settings.
- [ ] System displays a standard TOTP QR code for authenticator apps (e.g., Google Authenticator, Authy).
- [ ] User must verify the code before 2FA is successfully turned on.
- [ ] When 2FA is active, standard login prompts the user to enter a 6-digit TOTP code after primary authentication.

**Expected Result:** User account is protected by an additional verification layer.

---

### US-1.4: Role-Based Access Control (ACL) Setup
**As a** Tenant Owner  
**I want to** configure custom access permission groups using Spatie ACL  
**So that** I can delegate operational tasks without exposing sensitive financial data

**Acceptance Criteria:**
- [ ] Group management page displays all Spatie-defined permissions.
- [ ] Owner can create a custom permission group (e.g., "Designers", "Installers") and check/uncheck specific system features.
- [ ] User linking interface allows assigning one or multiple employees to these permission groups.
- [ ] All API and page access requests enforce permission limits instantly.

**Expected Result:** Employee system access is strictly governed by their assigned roles and permissions.

---

### US-1.5: Guided Onboarding Tour
**As a** New Tenant Owner  
**I want to** view a guided tour of the application on my first access  
**So that** I can quickly learn how to use the core features of the system

**Acceptance Criteria:**
- [ ] Tour triggers automatically on the first login of a newly registered Tenant Owner.
- [ ] Highlights and explains 4 core hubs: Dashboard, visual CRM funnel, Product Registry, and Project Kanban.
- [ ] A visible "Skip Onboarding" button is available at any step.
- [ ] A database flag marks onboarding completion so it does not reappear on subsequent logins.

**Expected Result:** Tenant Owner receives an interactive guide to the software layout on their first login.

---

## 2. Main Dashboard & Metrics

### US-2.1: Customizable Dashboard Widgets
**As a** User  
**I want to** select and arrange up to 6 widgets on my dashboard  
**So that** I can see the metrics that matter most to my specific role

**Acceptance Criteria:**
- [ ] Dashboard displays up to 6 widget slots.
- [ ] Widget selector gallery includes:
    - **Operational:** Total products, Total clients.
    - **Sales/Projects:** Sales volume, counts of pending/in-progress/finished projects.
    - **Financial:** Monthly balance, Annual balance, Accounts Receivable, Accounts Payable, Cash Flow summary.
    - **WhatsApp:** Unfinished conversations rate.
- [ ] Widget configuration is saved to the user's database settings profile.

**Expected Result:** User receives a personalized, role-specific summary dashboard.

---

### US-2.2: WhatsApp Conversation Inactivity Alert
**As a** Sales Manager / Employee  
**I want to** see real-time alerts for conversations that are pending customer contact  
**So that** I do not lose sales opportunities due to lack of timely follow-up

**Acceptance Criteria:**
- [ ] Dashboard widget displays a counter of "Unfinished/Inactive Conversations".
- [ ] An active conversation is marked "Unfinished" if a customer message has gone unanswered for more than a defined threshold (e.g., 2 hours).
- [ ] Clicking the widget redirects the user to the Chat tab with those specific conversations filtered.

**Expected Result:** Staff can instantly identify and follow up on customer chats that need attention.

---

## 3. Core Registers (Base Data)

### US-3.1: Client CRM Funnel & WhatsApp Capture
**As a** Sales Employee  
**I want to** manage client leads in a pipeline and capture incoming WhatsApp contacts automatically  
**So that** I can track sales prospects from introduction to contract closure

**Acceptance Criteria:**
- [ ] CRM details page stores: Name, Phone, Email, CPF/CNPJ, and Addresses (multiple addresses supported).
- [ ] Visual CRM board displays leads across stages (e.g., Lead ➡️ Contacted ➡️ Quoted ➡️ Won/Lost).
- [ ] Incoming WhatsApp webhook creates a client record in the "Lead" column if the phone number is not found.
- [ ] Client records support SoftDelete to protect historical projects.

**Expected Result:** Leads are automatically fed into a visual pipeline from chat and can be managed easily.

---

### US-3.2: Supplier Management
**As a** Shop Manager  
**I want to** manage a list of raw material suppliers  
**So that** I can assign products to suppliers and streamline purchase records

**Acceptance Criteria:**
- [ ] Supplier CRUD form requires: Name, Phone, and CPF/CNPJ.
- [ ] Optional fields: Email, Address (linked to address table).
- [ ] SoftDelete enabled for supplier records.
- [ ] Supplier profiles link to their registered products.

**Expected Result:** Store can track supplier contacts and link them to purchase orders/invoices.

---

### US-3.3: Employee Registry
**As a** Tenant Owner  
**I want to** manage my employees' records and operational data  
**So that** I can control user access, salary sheets, and commission rates

**Acceptance Criteria:**
- [ ] CRUD form collects: Name, Phone, Email, CPF/CNPJ, Role/Cargo, Salary, Date of Admission, and Date of Dismissal.
- [ ] SoftDelete enabled for employee records.
- [ ] Registered employee can be associated with a system login account.

**Expected Result:** The system maintains complete records of the business workforce.

---

### US-3.4: Environments (Rooms) Definition
**As a** Designer  
**I want to** create custom environments/rooms  
**So that** I can categorize project drawings by room structure (e.g., Kitchen, Bathroom, Suite)

**Acceptance Criteria:**
- [ ] CRUD form requires: Slug and Description (e.g., "Cozinha", "Escritório").
- [ ] Environments are selectable in the project builder module.
- [ ] SoftDelete implemented.

**Expected Result:** Projects can be organized cleanly by the target environment.

---

### US-3.5: Custom Measurement Units Management
**As an** Inventory Manager  
**I want to** define different measurement and storage types  
**So that** I can track materials using appropriate units (e.g., sheets, kilograms, square meters)

**Acceptance Criteria:**
- [ ] CRUD form requires: Unit Name (e.g., "Chapa", "Metro Quadrado", "Quilo", "Caixa").
- [ ] Created units appear in the product creation dropdown.
- [ ] SoftDelete implemented.

**Expected Result:** Products are measured and deducted using accurate unit types.

---

## 4. Inventory & Product Management

### US-4.1: Product Catalog Registry
**As an** Inventory Manager  
**I want to** register products with purchasing and suggested selling prices  
**So that** my material cost assessments are accurate and consistent

**Acceptance Criteria:**
- [ ] Product form collects: Slug (name), Brand/Fabricante, Purchase Price, Suggested Selling Price, Storage/Measurement Unit, and Supplier.
- [ ] Combination of (Slug + Brand + Supplier) must be unique.
- [ ] System automatically calculates total item cost dynamically or updates the record.
- [ ] SoftDelete implemented.

**Expected Result:** Products are registered correctly without duplicates, keeping base costs up to date.

---

### US-4.2: Immutable Stock Movements & Alerts
**As an** Inventory Manager  
**I want to** track every stock addition and subtraction through immutable logs  
**So that** I have a reliable audit trail and get notified when stock levels run low

**Acceptance Criteria:**
- [ ] Stock movement logs store: Type (In/Out), Product ID, Quantity, Purchase Price, and Sale Price at the date.
- [ ] Existing logs cannot be edited or deleted (immutable ledger). Adjustments require creating a corrective log entry.
- [ ] A consolidated database column tracks `total_value` (Quantity * Custo) to avoid heavy on-the-fly calculations.
- [ ] System triggers an alert notification when a product’s current stock falls below its minimum threshold.

**Expected Result:** Real-time, unalterable inventory records with automated low-stock warnings.

---

### US-4.3: Usable Scrap / Offcut Management (Retalhos)
**As a** Production Employee  
**I want to** register usable scrap materials (offcuts) with dimensions  
**So that** I can search and reuse them in new projects instead of cutting new sheets

**Acceptance Criteria:**
- [ ] Offcut form collects: Material/Product type, Width, Length, and Thickness.
- [ ] Users can browse and filter available offcuts during the project estimation stage.
- [ ] Applying an offcut to a project marks it as "Reserved", and approving the project marks it as "Consumed".

**Expected Result:** Material waste is minimized by tracking and reusing remnants.

---

### US-4.4: Automated NFe XML Import
**As a** Shop Manager / Accountant  
**I want to** upload a supplier's NFe XML invoice file  
**So that** products, stock levels, and accounts payable are updated automatically

**Acceptance Criteria:**
- [ ] File uploader accepts `.xml` files and validates standard NFe formatting.
- [ ] "De-Para" mapping system allows linking XML items to existing database products or creating new ones.
- [ ] Stock quantities are updated with the imported quantities, and product purchase prices are updated to reflect the new invoice costs.
- [ ] An Account Payable entry is generated automatically based on the invoice's billing schedule.

**Expected Result:** Bulk inventory and financial data entry are completed in seconds by parsing supplier invoices.

---

## 5. Projects & Visual Kanban

### US-5.1: Versioned Project Proposals
**As a** Designer  
**I want to** create multiple design versions (v1, v2, v3) under a single project proposal  
**So that** I can iterate on client requests and compare material lists without cluttering the CRM

**Acceptance Criteria:**
- [ ] A Project belongs to a Client and contains: Environment, Estimated Value, Delivery Time (days), and preview images.
- [ ] Designers can clone an existing project version to create a new revision (e.g., Project A v1 ➡️ Project A v2).
- [ ] Each version maintains its own separate list of products and quantities.
- [ ] Only one version can be flagged as "Active" or "Approved" for conversion into a final sale.

**Expected Result:** Designers can iterate on client proposals while preserving drawing history.

---

### US-5.2: Visual Kanban Project Pipeline
**As an** Employee  
**I want to** manage project statuses on a drag-and-drop Kanban board  
**So that** the entire team has visibility into the lifecycle of every job

**Acceptance Criteria:**
- [ ] Board features 6 strict columns: *Medição (Measurement) ➡️ Desenho (Drawing) ➡️ Apresentação (Presentation) ➡️ Revisando (Revision) ➡️ Aprovado (Approved) ➡️ Cancelado (Canceled)*.
- [ ] Users can move project cards between columns using drag-and-drop.
- [ ] Moving a project to the "Approved" column automatically prompts the user to finalize the sale and generate installments.

**Expected Result:** Easy, visual management of project lifecycle stages.

---

### US-5.3: Dual-Perspective Sales & Invoicing
**As a** Sales Representative  
**I want to** generate separate internal manifests and client-facing invoices  
**So that** clients get clean invoices while the workshop gets detailed lists of inputs

**Acceptance Criteria:**
- [ ] Approving a project generates a Sale record.
- [ ] **Client View (Invoice):** Displays clean descriptions (e.g., "Custom Kitchen Cabinets in MDF") and totals, hiding raw wood sheets, screws, hardware, and pricing details.
- [ ] **Internal View (Manifest):** Displays a detailed bill of materials (e.g., 5 sheets of MDF, 12 sets of hinges, 100 screws) and associated costs for production and stock deduction.

**Expected Result:** Internal production schedules remain highly detailed while external client billing is clean and professional.

---

### US-5.4: Service Order (OS) Generation
**As a** Shop Manager  
**I want to** generate a Service Order (OS) when a project is approved  
**So that** I can dispatch and schedule installation staff to the job site

**Acceptance Criteria:**
- [ ] Moving a project card to "Approved" creates an installation Service Order.
- [ ] Manager can assign specific field employees/installers to the OS.
- [ ] OS details page links back to the installation schedule date.

**Expected Result:** Installation tasks are automatically created and assigned as soon as a project is closed.

---

## 6. Financial Lifecycle

### US-6.1: Accounts Payable & Receivable Management
**As a** Financial Manager  
**I want to** record and track bills to pay and bills to receive  
**So that** I can maintain a healthy cash flow balance

**Acceptance Criteria:**
- [ ] **Accounts Payable:** CRUD for tracking expenses (operational costs, supplier bills, payroll).
- [ ] **Accounts Receivable:** Tracks incoming payments from sales and customer installments.
- [ ] Installment tracker records: Due Date, Payment Date, Paid Value, Status (Pending, Paid, Overdue).
- [ ] DRE (P&L statement) and Cash Flow dashboards are updated instantly when transactions are settled.

**Expected Result:** Centralized financial management tracking all revenues and costs.

---

### US-6.2: Immutable Financial Transaction Logs
**As an** Owner / Auditor  
**I want to** prevent the silent modification of settled financial transactions  
**So that** accounting reports (DRE) remain fully auditable and tamper-proof

**Acceptance Criteria:**
- [ ] Once a cash flow transaction, payment, or stock movement is marked "Settled/Paid/Completed", it cannot be edited or deleted.
- [ ] Any correction requires creating a new "Reversal" or "Adjustment" transaction, referencing the original ID.

**Expected Result:** High financial integrity with an unalterable audit trail.

---

### US-6.3: Asaas Bank Gateway Integration & Payments
**As a** Financial Manager  
**I want to** integrate the system with the Asaas banking gateway  
**So that** I can automatically generate payment links, Pix codes, and Boletos for customers

**Acceptance Criteria:**
- [ ] Tenant settings page allows entering Asaas API integration credentials.
- [ ] The system automatically generates a unique Asaas payment link (supporting Boleto, Pix, and Credit Card) for every sale installment.
- [ ] Customer payment status updates in real-time in Marc0 via Asaas webhook notifications.

**Expected Result:** Customer payments are automated, and invoices are synced with banking status.

---

### US-6.4: Automated NF-e/NFS-e Invoice Issuance
**As a** Financial Manager  
**I want to** issue automated electronic invoices (NF-e/NFS-e) with my company logo  
**So that** I can comply with tax regulations automatically upon client payments

**Acceptance Criteria:**
- [ ] Settings page allows entering certificate credentials and uploading a company logo.
- [ ] Setting a sale installment to "Paid" triggers the automatic issuance of an invoice.
- [ ] Invoices feature the tenant company's logo.
- [ ] Digital PDF invoice and XML files are emailed to the client and stored in the sales history.

**Expected Result:** Seamless and automated invoice compliance upon payment confirmation.

---

### US-6.5: Check Tracking Registry
**As a** Tenant Owner  
**I want to** track physical checks received from clients  
**So that** I know their origin, maturity date, and where they were transferred or cashed

**Acceptance Criteria:**
- [ ] Registry stores: Check Number, Bank, Origin Client, Value, Maturity Date, and Current Location (In Hand, Deposited, Transferred/Repassed to Supplier).
- [ ] History log tracks every change of hand/location for the check.

**Expected Result:** Total traceability of paper check assets throughout their lifecycle.

---

### US-6.6: Payment-Triggered Employee Commissions
**As a** Tenant Owner  
**I want to** calculate and release employee sales commissions only after the client's installment is paid  
**So that** I do not pay out commissions on unpaid accounts receivable

**Acceptance Criteria:**
- [ ] Sales setup allows assigning a commission percentage (e.g., 5% to the designer, 2% to the salesperson) per deal.
- [ ] System logs the commission in a "Pending" state when the sale is created.
- [ ] Commission amount is updated to "Available for Pay" only when the client's corresponding installment status changes to "Paid".
- [ ] Commission reports show pending vs. paid commission statements per employee.

**Expected Result:** Risk-free commission payouts tied directly to actual cash receipts.

---

## 7. Operations & Integrations

### US-7.1: Google Calendar Bidirectional Sync
**As a** Staff member  
**I want to** sync visits, measurements, and installation dates with Google Calendar  
**So that** I can manage my work schedule inside and outside the office on a single calendar

**Acceptance Criteria:**
- [ ] Users can connect their Google Calendar accounts in their profiles.
- [ ] Creating an event (e.g., "Cozinha Installation") in the ERP adds it to Google Calendar.
- [ ] Moving/rescheduling the event in Google Calendar updates the date/time in the ERP database.

**Expected Result:** A synchronized calendar mapping site visits, client presentations, and installation dates.

---

### US-7.2: Super Admin Platform Dashboard
**As a** Super Admin  
**I want to** view and manage all active tenants, subscriptions, and platform metrics  
**So that** I can run the SaaS platform efficiently

**Acceptance Criteria:**
- [ ] View list of all active/inactive tenant workspaces.
- [ ] Ability to suspend/activate a tenant (cutting off workspace access immediately).
- [ ] Dashboard displays platform-wide revenue metrics: Monthly Recurring Revenue (MRR), total active tenants, and churn rate.

**Expected Result:** Platform owners have complete control over all SaaS tenants and billing status.

---

### US-7.3: Tenant Subscription & Billing Control (Asaas)
**As a** Super Admin / SaaS Platform  
**I want to** automatically track tenant subscription billing cycles via Asaas webhook and verify tenant status  
**So that** I can suspend workspaces of tenants with unpaid invoices and maintain SaaS recurring revenue

**Acceptance Criteria:**
- [ ] Plan creation interface allowing the Super Admin to configure plan names, prices, descriptions, and statuses.
- [ ] Tenant registration automatically generates a corresponding subscription linked to a plan (with optional trial period).
- [ ] Webhook handler captures events from Asaas Gateway (e.g., `PAYMENT_RECEIVED`, `PAYMENT_OVERDUE`, `PAYMENT_DELETED`).
- [ ] Automatic tenant suspension when a recurring subscription payment is overdue beyond the grace period (e.g., 5 days), blocking tenant users from logging in or using their dashboard.
- [ ] Automatic tenant reactivation as soon as a payment confirmation webhook is received.

**Expected Result:** Tenant subscription statuses are automated via Asaas, preventing usage of the system by overdue accounts.

---

## Appendix: User Story Status

| ID | Story | Priority | Status |
|----|-------|----------|--------|
| US-1.1 | Tenant Pre-Registration & Provisioning | High | Pending |
| US-1.2 | Magic Link Login | High | Pending |
| US-1.3 | Two-Factor Authentication (2FA) | Medium | Pending |
| US-1.4 | Role-Based Access Control (ACL) Setup | High | Pending |
| US-1.5 | Guided Onboarding Tour | Medium | Pending |
| US-2.1 | Customizable Dashboard Widgets | Medium | Pending |
| US-2.2 | WhatsApp Conversation Inactivity Alert | High | Pending |
| US-3.1 | Client CRM Funnel & WhatsApp Capture | High | Pending |
| US-3.2 | Supplier Management | Medium | Pending |
| US-3.3 | Employee Registry | Medium | Pending |
| US-3.4 | Environments (Rooms) Definition | Low | Pending |
| US-3.5 | Custom Measurement Units Management | Low | Pending |
| US-4.1 | Product Catalog Registry | High | Pending |
| US-4.2 | Immutable Stock Movements & Alerts | High | Pending |
| US-4.3 | Usable Scrap / Offcut Management | Medium | Pending |
| US-4.4 | Automated NFe XML Import | High | Pending |
| US-5.1 | Versioned Project Proposals | High | Pending |
| US-5.2 | Visual Kanban Project Pipeline | High | Pending |
| US-5.3 | Dual-Perspective Sales & Invoicing | High | Pending |
| US-5.4 | Service Order (OS) Generation | Medium | Pending |
| US-6.1 | Accounts Payable & Receivable Management | High | Pending |
| US-6.2 | Immutable Financial Transaction Logs | High | Pending |
| US-6.3 | Asaas Bank Gateway Integration & Payments | High | Pending |
| US-6.4 | Automated NF-e/NFS-e Invoice Issuance | Medium | Pending |
| US-6.5 | Check Tracking Registry | Low | Pending |
| US-6.6 | Payment-Triggered Employee Commissions | Medium | Pending |
| US-7.1 | Google Calendar Bidirectional Sync | Medium | Pending |
| US-7.2 | Super Admin Platform Dashboard | Medium | Pending |
| US-7.3 | Tenant Subscription & Billing Control | High | Pending |
