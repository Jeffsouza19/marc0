# Professional Documentation - Phase 1

## Summary
This document outlines the business value, user flows, and high-level structure of the multi-tenancy, authentication, and security system (Phase 1) implemented for the Marc0 ERP platform.

## Introduction
The Marc0 ERP platform is designed as a secure, scalable multi-tenant software service. This documentation describes the tenant onboarding experience, authentication security, role assignment, and platform operation for managers, tenant owners, and non-technical stakeholders.

## Task Description
Implement the core platform architecture to support:
1. **Multi-Tenant Isolation**: Ensuring customer data is completely isolated, preventing cross-tenant data leaks.
2. **Subdomain Workspaces**: Directing each tenant organization to their custom workspace URL (e.g., `company.marc0.test`).
3. **Passwordless Onboarding**: Elevating sign-in security with magic links instead of easily compromised traditional passwords.
4. **Two-Factor Authentication (2FA)**: Enabling strong verification for accounts handling financial, inventory, and CRM data.
5. **Role-Based Workplaces**: Restricting employees to specific business actions (e.g., viewing financial records vs managing stock).
6. **Guided First Steps**: Onboarding new tenant owners with a step-by-step interactive overlay tour.

---

## User Flow Overview

### 1. Registration & Provisioning
- The visitor registers on the central website with their company name, email, CNPJ, and sub-domain preference.
- Upon form submission, they complete a checkout simulator.
- The system automatically provisions the new tenant, seeds default lookups, creates the tenant owner user account, and emails a magic link credential.

### 2. Magic Link Sign-In
- To access their dashboard, the user enters their email address.
- A one-time, secure magic link valid for 15 minutes is sent to their inbox.
- Clicking the link logs the user in immediately, without requiring a password.

### 3. Setting up 2FA (Multi-Factor Security)
- From the "Perfil do Usuário" page, the tenant owner can toggle Two-Factor Authentication.
- A QR code is generated, which can be scanned using standard authenticator applications (Google Authenticator, Microsoft Authenticator, 1Password, etc.).
- Verifying the 6-digit code secures the account and displays recovery codes.

### 4. Interactive Onboarding
- When a new tenant owner logs in for the first time, a guided tour overlay steps them through the dashboard layout, settings, and team configuration.
- The tour can be completed or skipped, saving the status to prevent recurring prompts.

---

## Usage Examples

### Signing Up a New Business
1. Visit the landing page at the central domain.
2. Complete the registration form with a valid company registration number (CNPJ).
3. Proceed with the checkout steps.
4. Open the welcome email to retrieve your access magic link.
5. You will be automatically directed to your sub-domain dashboard and greeted by the onboarding tour.

### Activating 2FA for an Employee
1. Navigate to the top-right user menu and select **Perfil**.
2. Click **Habilitar 2FA**.
3. Scan the QR code with your mobile authenticator application.
4. Enter the current 6-digit token shown in the app to confirm.
5. Copy and store the 8 recovery codes displayed in a secure location.

---

## References
- Marc0 ERP Product Requirements Document (PRD)
- ISO/IEC 27001 Security Management Principles
- Brazilian CNPJ Validation Standards (Receita Federal)
