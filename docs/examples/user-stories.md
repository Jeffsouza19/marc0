# User Stories - Marc0

## Overview

This document contains user stories for Marc0, a white-label ERP/SaaS platform specialized in managing woodworking (marcenarias) and stonework (marmorarias) businesses. 

**User Types:**
- **System Admin** - The Marc0 platform owner managing all tenants.
- **Tenant Owner (Admin)** - The owner of a specific woodworking or stonework business using the software.
- **Employee (Staff)** - Staff members of the tenant (e.g., designers, salespeople, installers).
- **Client** - End-customers of the tenant (primarily interacting via payment links or clean invoices).

---

## 1. Acquisition, Authentication & Onboarding

### US-1.1: Pre-Registration (Landing Page)
**As a** Tenant Owner  
**I want to** sign up via the sales landing page  
**So that** I can create my company's workspace (tenant) and start using the system

**Acceptance Criteria:**
- [ ] Registration form collects: Name, Phone, CPF/CNPJ, Email, and Company Slug.
- [ ] User is redirected to payment or trial activation.
- [ ] A new tenant is automatically provisioned in the database.
- [ ] Welcome email is sent with login instructions.

**Expected Result:** Tenant workspace is successfully created and ready for initial login.

---

### US-1.2: Passwordless Login (Magic Link)
**As a** User (Owner or Employee)  
**I want to** log in using a magic link sent to my email  
**So that** I can access the system quickly without remembering a password

**Acceptance Criteria:**
- [ ] User enters email on the login screen.
- [ ] System sends an email containing a secure, time-limited magic link.
- [ ] Clicking the link authenticates the user and redirects to the Dashboard.

**Expected Result:** User is securely logged in without a password.

---

### US-1.3: Two-Factor Authentication (2FA)
**As a** User  
**I want to** enable Two-Factor Authentication  
**So that** my business data is highly secure

**Acceptance Criteria:**
- [ ] Option to enable 2FA in user profile settings.
- [ ] QR code generation for authenticator apps (Google Authenticator, Authy).
- [ ] Standard login requires 2FA code after password/magic link validation.

**Expected Result:** Account security is enhanced via a second layer of authentication.

---

### US-1.4: Guided Onboarding Tour
**As a** New Tenant Owner  
**I want to** see a guided tour on my first login  
**So that** I can quickly understand where core features are located

**Acceptance Criteria:**
- [ ] Interactive UI tour starts automatically on the first login.
- [ ] Highlights Dashboard, Projects (Kanban), and Inventory modules.
- [ ] Includes a "Skip Tour" button to go directly to the Dashboard.

**Expected Result:** User is educated on the platform's layout upon first use.

---

## 2. Main Dashboard

### US-2.1: Customizable Widgets
**As a** User  
**I want to** select and arrange up to 6 widgets on my dashboard  
**So that** I can monitor the metrics most relevant to my daily role

**Acceptance Criteria:**
- [ ] Dashboard supports customizable widget slots (max 6).
- [ ] Available widgets include: Total Clients, Pending Projects, Monthly Balance, Accounts Payable/Receivable.
- [ ] Widgets update in real-time or near real-time.

**Expected Result:** User sees a personalized overview of their operational and financial health.

---

## 3. Core Registers (CRM)

### US-3.1: Client CRM Funnel
**As a** Sales Employee  
**I want to** manage client contacts in a sales funnel  
**So that** I can track prospecting and incoming leads from WhatsApp

**Acceptance Criteria:**
- [ ] Client record contains: Name, Phone, Email, CPF/CNPJ, Address.
- [ ] Visual funnel for prospecting stages.
- [ ] Webhook/API endpoint available to receive leads directly from WhatsApp.
- [ ] Soft deletes implemented for all client records.

**Expected Result:** Sales team can efficiently track and convert leads.

---

### US-3.2: Manage Storage Types (Units)
**As an** Admin or Inventory Manager  
**I want to** define custom storage units (e.g., Square Meter, Box, Sheet)  
**So that** I can accurately measure and price my inventory

**Acceptance Criteria:**
- [ ] Ability to create, edit, and soft-delete unit types.
- [ ] Fields required: Name/Description (ex: "Metro Quadrado", "Chapa").

**Expected Result:** Products can be linked to accurate measurement units.

---

## 4. Inventory and Products

### US-4.1: Product Registration
**As an** Inventory Manager  
**I want to** register products with specific attributes  
**So that** I can track costs and suggested retail prices

**Acceptance Criteria:**
- [ ] Product requires: Slug, Brand, Purchase Price, Suggested Sale Price, Supplier, and Storage Type.
- [ ] System validates uniqueness based on the combination of (Slug + Brand + Supplier).
- [ ] Total inventory value (Quantity * Cost) is pre-calculated/consolidated to avoid heavy queries.

**Expected Result:** Product catalog is structured and prevents duplicates.

---

### US-4.2: Automated NFe (XML) Import
**As a** Financial/Inventory Manager  
**I want to** upload an NFe XML file  
**So that** the system automatically updates stock levels, item costs, and creates accounts payable

**Acceptance Criteria:**
- [ ] User uploads valid XML file.
- [ ] System parses items, creating new products or linking to existing ones (De-Para mapping).
- [ ] Purchase prices are updated based on the new invoice.
- [ ] Accounts Payable entries are generated based on the invoice billing terms.

**Expected Result:** Manual data entry is drastically reduced and stock/financials are perfectly synced.

---

### US-4.3: Scrap/Offcut Management (Retalhos)
**As an** Employee  
**I want to** register usable material scraps (retalhos)  
**So that** we can reuse expensive materials and reduce waste

**Acceptance Criteria:**
- [ ] Option to add a "Scrap" item to inventory.
- [ ] Requires dimensions: Length x Width x Thickness.
- [ ] Scraps are visible when planning a new project to prioritize their use.

**Expected Result:** Material waste is tracked and optimized for future projects.

---

## 5. Projects & Sales (Kanban)

### US-5.1: Versioned Project Creation
**As a** Designer/Salesperson  
**I want to** create multiple versions of a project for a client  
**So that** I can offer different price points or designs without cluttering the system

**Acceptance Criteria:**
- [ ] Project contains: Material list, Room/Environment, Preview Image, Estimated Value, Delivery Time.
- [ ] Ability to clone a project as "v2", "v3", etc., under the same client record.
- [ ] Only the approved version progresses to the sale stage.

**Expected Result:** Designers can iterate on proposals cleanly.

---

### US-5.2: Kanban Workflow Management
**As an** Employee  
**I want to** move projects through a visual Kanban board  
**So that** the whole team knows the status of every ongoing job

**Acceptance Criteria:**
- [ ] Kanban columns: Measurement ➡️ Design ➡️ Presentation ➡️ Revision ➡️ Approved ➡️ Canceled.
- [ ] Drag-and-drop functionality to move cards between stages.
- [ ] Moving a card to "Approved" triggers the Sales Closure workflow.

**Expected Result:** Visual, real-time tracking of the entire production pipeline.

---

### US-5.3: Dual-Perspective Invoicing
**As a** Salesperson  
**I want to** generate different views of a closed sale  
**So that** clients see a clean summary while internal staff sees the detailed bill of materials

**Acceptance Criteria:**
- [ ] "Client View" invoice hides raw material details (screws, raw wood sheets) and shows commercial descriptions (e.g., "Custom Kitchen Cabinets").
- [ ] "Internal View" manifest lists exact inventory items and quantities to be deducted.

**Expected Result:** Professional client presentation combined with strict internal tracking.

---

### US-5.4: Service Order (OS) Generation
**As a** Manager  
**I want to** automatically generate an Installation Service Order when a project is approved  
**So that** I can schedule the installation team

**Acceptance Criteria:**
- [ ] Project approval creates an OS.
- [ ] Manager can assign specific employees to the OS.
- [ ] OS syncs to the Google Calendar integration for scheduling.

**Expected Result:** Field teams are scheduled seamlessly upon project approval.

---

## 6. Financial Management

### US-6.1: Manage Accounts Payable and Receivable
**As a** Financial Manager  
**I want to** track incoming installments and outgoing expenses  
**So that** the business maintains positive cash flow

**Acceptance Criteria:**
- [ ] Modules for logging Bills to Pay and Bills to Receive.
- [ ] Sales automatically generate Installments (Receivables) with due dates.
- [ ] Support for partial payments and status tracking (Pending, Paid, Overdue).

**Expected Result:** Complete visibility over short-term liabilities and assets.

---

### US-6.2: Immutable Financial Logs
**As an** Admin / Auditor  
**I want to** ensure financial and stock records cannot be silently altered  
**So that** the financial reports (DRE) are completely trustworthy

**Acceptance Criteria:**
- [ ] Approved transactions (stock deductions, payments received) cannot be edited.
- [ ] Corrections require a formal "Adjustment" or "Reversal" log entry.

**Expected Result:** High compliance and accurate historical reporting.

---

### US-6.3: Employee Commission Calculation
**As a** Manager  
**I want to** link commission percentages to sales installments  
**So that** employees are automatically credited when the client pays

**Acceptance Criteria:**
- [ ] Ability to assign a commission % to an employee on a specific sale.
- [ ] Commission is only marked as "Available to Pay" when the corresponding client installment is marked as "Paid".

**Expected Result:** Fair and automated commission tracking tied to actual cash flow.

---

## Appendix: User Story Status

| ID | Story | Priority | Status |
|----|-------|----------|--------|
| US-1.1 | Pre-Registration (Landing Page) | High | Pending |
| US-1.2 | Passwordless Login | High | Pending |
| US-2.1 | Customizable Widgets | Medium | Pending |
| US-3.1 | Client CRM Funnel | High | Pending |
| US-4.1 | Product Registration | High | Pending |
| US-4.2 | Automated NFe (XML) Import | High | Pending |
| US-4.3 | Scrap/Offcut Management | Medium | Pending |
| US-5.1 | Versioned Project Creation | High | Pending |
| US-5.2 | Kanban Workflow Management | High | Pending |
| US-5.3 | Dual-Perspective Invoicing | Medium | Pending |
| US-6.1 | Manage Payable/Receivable | High | Pending |
| US-6.3 | Employee Commission Calculation | Low | Pending |
