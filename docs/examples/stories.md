# User Stories - Marc0 ERP

## Overview

This document contains user stories for Marc0, a white-label ERP/SaaS platform designed for carpentry (*marcenarias*) and stonemasonry (*marmorarias*) business management. The system covers the entire lifecycle from lead acquisition to project delivery and financial reporting.

**User Types:**
- **Visitor** - Unauthenticated user interested in the platform.
- **Tenant Owner** - Business owner who manages their own instance (tenant).
- **Staff / Designer** - Business employees managing projects, sales, and operations.
- **Admin** - Platform administrator (Super Admin).

---

## 1. Acquisition & Authentication

### US-1.1: Tenant Registration (Landing Page)
**As a** Visitor  
**I want to** register my company via the landing page  
**So that** I can start using the ERP for my business

**Acceptance Criteria:**
- [ ] Registration form collects: Name, Phone, CPF/CNPJ, Email, and Company Slug.
- [ ] System validates that the Slug is unique.
- [ ] User is redirected to a payment gateway or trial activation.
- [ ] Upon success, a new tenant instance is automatically provisioned.

**Expected Result:** A new tenant is created and the business owner can access their dashboard.

---

### US-1.2: Magic Link Login
**As a** Registered User  
**I want to** log in using a magic link sent to my email  
**So that** I can access the system quickly and securely without a password

**Acceptance Criteria:**
- [ ] Login screen has an "Email Only" option.
- [ ] A secure, time-limited link is sent to the user's email.
- [ ] Clicking the link authenticates the user and redirects them to the dashboard.
- [ ] Support for standard email/password login remains available as an alternative.

**Expected Result:** User is successfully authenticated without needing to remember a password.

---

### US-1.3: Two-Factor Authentication (2FA)
**As a** Registered User  
**I want to** enable 2FA for my account  
**So that** my business data is protected by an extra layer of security

**Acceptance Criteria:**
- [ ] User can enable 2FA in their profile settings.
- [ ] System supports common 2FA methods (e.g., Authenticator app or SMS).
- [ ] Subsequent logins require the 2FA code after primary authentication.

**Expected Result:** Account security is enhanced with multi-factor verification.

---

### US-1.4: Guided Onboarding
**As a** New Tenant Owner  
**I want to** follow a guided tour on my first access  
**So that** I can understand the main features of the platform

**Acceptance Criteria:**
- [ ] Tour starts automatically on first login.
- [ ] Highlights key areas: Dashboard, CRM, Products, and Projects.
- [ ] User can "Skip" the tour at any time.

**Expected Result:** User feels comfortable navigating the system for the first time.

---

## 2. Dashboard & Metrics

### US-2.1: Customizable Dashboard Widgets
**As a** Tenant Owner / Staff  
**I want to** select up to 6 widgets to display on my dashboard  
**So that** I can monitor the metrics most relevant to my role

**Acceptance Criteria:**
- [ ] Dashboard allows adding/removing widgets from a gallery.
- [ ] Available widgets include:
    - **Operational:** Total products, Total clients.
    - **Sales/Projects:** Sales volume, Pending/In-progress/Finished projects.
    - **Financial:** Monthly/Annual balance, Accounts Payable/Receivable, Cash Flow summary.
- [ ] Widget layout is saved per user.

**Expected Result:** A personalized dashboard reflecting real-time business performance.

---

## 3. Core Management (Base Records)

### US-3.1: Client CRM & WhatsApp Integration
**As a** Staff member  
**I want to** manage clients and receive leads directly from WhatsApp  
**So that** I can maintain a central database of prospects and customers

**Acceptance Criteria:**
- [ ] CRM allows manual entry of: Name, Phone, Email, CPF/CNPJ, and Address.
- [ ] Integration captures leads from a WhatsApp link/API and creates a record in the funnel.
- [ ] Funnel view allows dragging clients through prospecion stages.
- [ ] Records support SoftDelete.

**Expected Result:** All client interactions and data are centralized and easily accessible.

---

### US-3.2: Employee & Role Management
**As a** Tenant Owner  
**I want to** register employees and define their salaries and roles  
**So that** I can manage my workforce and their associated costs

**Acceptance Criteria:**
- [ ] Form collects: Name, Phone, Email, CPF/CNPJ, Role, Salary, Admission/Dismissal dates.
- [ ] System allows assigning permissions based on the role.

**Expected Result:** Employee data is stored and can be linked to other modules (like Sales commissions).

---

## 4. Inventory & Products

### US-4.1: Product & Stock Management
**As a** Staff member  
**I want to** manage a catalog of products with automatic price updates  
**So that** I can keep my inventory and costs accurate

**Acceptance Criteria:**
- [ ] Product identified by Slug + Brand + Supplier.
- [ ] Stores Purchase Price and Suggested Selling Price.
- [ ] System tracks stock levels (In/Out) with immutable logs.
- [ ] Alerts are sent when stock reaches a minimum threshold.
- [ ] SoftDelete enabled for products.

**Expected Result:** Accurate inventory tracking and cost management.

---

### US-4.2: XML (NFe) Import
**As a** Shop Manager  
**I want to** import XML files from invoices (NFe)  
**So that** I can update stock and accounts payable automatically

**Acceptance Criteria:**
- [ ] User can upload an NFe XML file.
- [ ] System maps XML items to existing products or creates new ones (De-Para).
- [ ] Stock levels are updated and a corresponding "Account Payable" is created.

**Expected Result:** Significant reduction in manual data entry for stock and finance.

---

### US-4.3: Remnants (Offcuts) Management
**As a** Production Staff  
**I want to** register usable offcuts (*sobras*) with their dimensions  
**So that** I can reuse materials and reduce waste

**Acceptance Criteria:**
- [ ] Ability to register materials with Width x Length x Thickness.
- [ ] Searchable database of available remnants for new projects.

**Expected Result:** Improved material utilization and waste reduction.

---

## 5. Projects & Sales

### US-5.1: Project Versioning & Kanban
**As a** Designer  
**I want to** create multiple versions of a project and manage them visually  
**So that** I can iterate with the client without losing previous history

**Acceptance Criteria:**
- [ ] Ability to create "v1, v2, v3" of the same project.
- [ ] Kanban stages: Measurement ➡️ Drawing ➡️ Presentation ➡️ Revision ➡️ Approved ➡️ Canceled.
- [ ] Each project contains a list of products, environments (rooms), and preview images.

**Expected Result:** Visual and structured management of the design process.

---

### US-5.2: Sale Generation & Document Views
**As a** Staff member  
**I want to** convert an approved project into a sale and generate appropriate documents  
**So that** I can finalize the transaction and provide professional documentation

**Acceptance Criteria:**
- [ ] Approved projects can be converted to Sales with one click.
- [ ] Support for manual (itemized) sales without a linked project.
- [ ] **Internal View:** Shows full breakdown (costs, hardware, etc.).
- [ ] **Client View:** "Clean" commercial description without manufacturing details.

**Expected Result:** Professional sales documentation and streamlined transition from design to contract.

---

## 6. Financial Management

### US-6.1: Accounts Payable & Receivable
**As a** Tenant Owner / Accountant  
**I want to** track all financial obligations and income  
**So that** I can maintain a healthy cash flow

**Acceptance Criteria:**
- [ ] Modules for Payable (Expenses, Suppliers, Payroll) and Receivable (Sales, Installments).
- [ ] Supports installment tracking with Due Date, Payment Date, and Status.
- [ ] Integration for generating payment links for clients.

**Expected Result:** Full visibility into the company's financial state.

---

### US-6.2: Check Tracking & DRE
**As a** Tenant Owner  
**I want to** track physical checks and view a DRE report  
**So that** I can ensure financial accountability and profitability analysis

**Acceptance Criteria:**
- [ ] Check registry stores: Origin, Maturity, and Destination/Transfer status.
- [ ] DRE (Income Statement) report adapted for small manufacturing/carpentry businesses.
- [ ] Cash Flow view (Daily/Monthly).

**Expected Result:** Advanced financial control and reporting for business sustainability.

---

## 7. Operations & Integrations

### US-7.1: Google Calendar Integration
**As a** Staff member  
**I want to** sync project milestones with Google Calendar  
**So that** I can manage site visits, presentations, and installations effectively

**Acceptance Criteria:**
- [ ] Bidirectional sync for events.
- [ ] Events created in the ERP (e.g., "Installation Date") appear in Google Calendar.

**Expected Result:** Unified schedule for the team.

---

### US-7.2: Service Order (OS) for Installation
**As a** Shop Manager  
**I want to** generate Service Orders from approved projects  
**So that** I can delegate installation tasks to field staff

**Acceptance Criteria:**
- [ ] Module generates an OS linked to the Kanban "Approved" stage.
- [ ] Assigns specific employees to the OS.
- [ ] Links back to the scheduled date in the calendar.

**Expected Result:** Clear delegation and tracking of field operations.

---

## Appendix: User Story Status

| ID | Story | Priority | Status |
|----|-------|----------|--------|
| US-1.1 | Tenant Registration | High | Pending |
| US-1.2 | Magic Link Login | Medium | Pending |
| US-2.1 | Customizable Dashboard | Medium | Pending |
| US-3.1 | CRM & WhatsApp Integration | High | Pending |
| US-4.2 | XML (NFe) Import | High | Pending |
| US-5.1 | Project Versioning & Kanban | High | Pending |
| US-5.2 | Sale Generation & Documents | High | Pending |
| US-6.1 | Accounts Payable & Receivable | High | Pending |
| US-7.1 | Google Calendar Sync | Medium | Pending |
| US-7.2 | Service Order Generation | Medium | Pending |
