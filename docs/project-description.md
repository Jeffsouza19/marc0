# Project Description - Marc0

## Overview
**Marc0** is a specialized white-label ERP/SaaS platform designed specifically for the woodworking (marcenarias) and stonework (marmorarias) industries. It provides an end-to-end management solution that covers the entire business lifecycle: from initial lead acquisition (CRM) and project design iterations to production, inventory control, and financial settlement. 

The system aims to solve the complexity of custom manufacturing by offering robust project versioning via Kanban, precise stock management (including material offcuts/scraps), and a streamlined financial module adapted for small-scale industrial operations.

## Key Concepts
- **Multi-tenant White-label SaaS:** Built to support multiple organizations with automated tenant provisioning and customizable branding.
- **Versioned Project Kanban:** A specialized workflow that allows multiple design versions (v1, v2, v3) for a single client, managed through visual stages: *Measurement ➡️ Design ➡️ Presentation ➡️ Revision ➡️ Approved*.
- **Intelligent Stock & Scrap Management:** Real-time inventory tracking that differentiates between raw materials and usable offcuts (scraps), featuring automated cost updates via NFe (XML) imports.
- **Dual-Perspective Sales:** Segregated billing views—detailed Internal Manifests (bill of materials/costs) versus clean, high-level Client Invoices.
- **Immutable Financial Logs:** A core accounting principle ensuring all inventory movements and financial transactions are logged as immutable records for auditability and accurate P&L (DRE) reporting.

## Tech Stack
- **Language:** PHP 8.5+ (utilizing the latest performance and type-safety features).
- **Framework:** Laravel 13 (leveraging advanced Eloquent features and modern Vite/Livewire integration).
- **API Specification:** OpenApi / Swagger (for standardized, self-documenting RESTful endpoints).
- **Testing:** Pest 4 (ensuring high code coverage with a modern, expressive testing suite).
- **Code Quality:** Rector, Pint and PHPStan
- **Observability:** Grafana & Prometheus (for real-time application health and performance monitoring).

## Core Workflows
1. **Acquisition & Onboarding:**
   - Lead captures via Landing Page ➡️ Automatic Tenant creation ➡️ Passwordless Authentication (Magic Link) ➡️ Guided Tour.
2. **The "Lead-to-Project" Loop:**
   - WhatsApp CRM integration ➡️ Lead Qualification ➡️ Room/Environment Definition ➡️ Project Design & Versioning in Kanban.
3. **Procurement & Inventory:**
   - NFe XML Import ➡️ Automated Stock feeding ➡️ Automatic Update of Purchase Prices ➡️ Generation of Accounts Payable.
4. **Execution & Fulfillment:**
   - Project Approval ➡️ Automatic Stock Deduction ➡️ Service Order (OS) Generation ➡️ Installation Scheduling (Google Calendar Sync).
5. **Financial Lifecycle:**
   - Sale Closure ➡️ Installment Generation (Boleto/Link) ➡️ Bank Reconciliation ➡️ Commission Calculation ➡️ P&L (DRE) Analysis.
