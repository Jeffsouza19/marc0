# Database Schema - Marc0 ERP

This document describes the suggested database schema for **Marc0**, an ERP/SaaS platform specialized for woodworking and stonework operations. It uses standard Database Markup Language (DBML) notation and follows Laravel 13 conventions and best practices.

## Guidelines Implemented
- **No Database Enums:** Predefined values (statuses, stages, units, payment categories) utilize explicit lookup/auxiliary tables with foreign keys.
- **File/Image Upload Paths:** File upload fields use a string column directly on the target table, named with the `_path` suffix (e.g., `logo_path`, `preview_image_path`, `pdf_path`, `xml_path`).
- **Laravel Naming Conventions:** Plural table names, `id` (BigInt) primary keys, `created_at` and `updated_at` timestamps, and `deleted_at` for SoftDeletes.
- **Multi-Tenancy:** Key entity tables contain a `tenant_id` column to support single-database tenant isolation.

---

## DBML Schema Specification

```dbml
// ==========================================
// 1. TENANCY & WORKSPACE CONFIGURATION
// ==========================================

Table tenants {
  id bigint [pk, increment]
  name varchar [note: 'Business name']
  slug varchar [unique, note: 'Tenant subdomain/slug']
  cnpj varchar [unique]
  email varchar
  phone varchar
  logo_path varchar [nullable, note: 'Store path to company logo image']
  status_id bigint
  created_at timestamp
  updated_at timestamp
}

Table tenant_statuses {
  id bigint [pk, increment]
  name varchar [unique, note: 'Active, Suspended, Trial, Pending']
  created_at timestamp
  updated_at timestamp
}

// ==========================================
// 1b. TENANT SUBSCRIPTIONS & PLATFORM BILLING
// ==========================================

Table plans {
  id bigint [pk, increment]
  name varchar [note: 'Plan name (e.g. Basic, Premium, Enterprise)']
  price decimal [precision: 10, scale: 2]
  description text [nullable]
  plan_status_id bigint
  created_at timestamp
  updated_at timestamp
}

Table plan_statuses {
  id bigint [pk, increment]
  name varchar [unique, note: 'Active, Inactive']
  created_at timestamp
  updated_at timestamp
}

Table tenant_subscriptions {
  id bigint [pk, increment]
  tenant_id bigint
  plan_id bigint
  subscription_status_id bigint
  starts_at date
  ends_at date [nullable]
  trial_ends_at date [nullable]
  asaas_subscription_id varchar [nullable, note: 'Subscription ID in Asaas gateway']
  created_at timestamp
  updated_at timestamp
}

Table subscription_statuses {
  id bigint [pk, increment]
  name varchar [unique, note: 'Active, Past Due, Suspended, Trial, Cancelled']
  created_at timestamp
  updated_at timestamp
}

Table tenant_invoices {
  id bigint [pk, increment]
  tenant_id bigint
  tenant_subscription_id bigint
  amount decimal [precision: 10, scale: 2]
  due_date date
  paid_at timestamp [nullable]
  invoice_status_id bigint
  payment_link varchar [nullable]
  asaas_payment_id varchar [nullable, note: 'Payment ID in Asaas gateway']
  created_at timestamp
  updated_at timestamp
}

Table tenant_invoice_statuses {
  id bigint [pk, increment]
  name varchar [unique, note: 'Pending, Paid, Overdue, Cancelled']
  created_at timestamp
  updated_at timestamp
}

// ==========================================
// 2. AUTHENTICATION & ACCESS CONTROL (Spatie ACL)
// ==========================================

Table users {
  id bigint [pk, increment]
  tenant_id bigint
  name varchar
  email varchar [unique]
  email_verified_at timestamp [nullable]
  password varchar
  two_factor_secret varchar [nullable]
  two_factor_recovery_codes text [nullable]
  two_factor_confirmed_at timestamp [nullable]
  remember_token varchar [nullable]
  created_at timestamp
  updated_at timestamp
}

Table roles {
  id bigint [pk, increment]
  tenant_id bigint [nullable, note: 'Global roles have null tenant_id']
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table permissions {
  id bigint [pk, increment]
  name varchar
  guard_name varchar
  created_at timestamp
  updated_at timestamp
}

Table role_has_permissions {
  role_id bigint
  permission_id bigint
}

Table model_has_roles {
  role_id bigint
  model_type varchar
  model_id bigint
}

Table model_has_permissions {
  permission_id bigint
  model_type varchar
  model_id bigint
}

// ==========================================
// 3. CORE REGISTERS & CRM
// ==========================================

Table clients {
  id bigint [pk, increment]
  tenant_id bigint
  name varchar
  phone varchar
  email varchar [nullable]
  cpf_cnpj varchar
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table addresses {
  id bigint [pk, increment]
  tenant_id bigint
  street varchar
  neighborhood varchar
  city varchar
  state varchar
  zip_code varchar
  created_at timestamp
  updated_at timestamp
}

Table addresses_clients {
  client_id bigint 
  address_id bigint
  number varchar
  complement varchar [nullable]  
}

Table addresses_suppliers {
  supplier_id bigint 
  address_id bigint
  number varchar
  complement varchar [nullable]  
}

Table crm_leads {
  id bigint [pk, increment]
  tenant_id bigint
  client_id bigint
  stage_id bigint
  value_estimate decimal [precision: 12, scale: 2]
  notes text [nullable]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table crm_pipeline_stages {
  id bigint [pk, increment]
  name varchar [note: 'Lead, Contacted, Quoted, Won, Lost']
  order integer
  created_at timestamp
  updated_at timestamp
}

Table suppliers {
  id bigint [pk, increment]
  tenant_id bigint
  name varchar
  phone varchar
  email varchar [nullable]
  cpf_cnpj varchar
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table employees {
  id bigint [pk, increment]
  tenant_id bigint
  user_id bigint [nullable, note: 'Linked login account']
  name varchar
  phone varchar
  email varchar
  cpf_cnpj varchar
  role_description varchar
  salary decimal [precision: 10, scale: 2]
  admission_date date
  dismissal_date date [nullable]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table environments {
  id bigint [pk, increment]
  tenant_id bigint
  slug varchar [note: 'cozinha, sala, etc']
  description varchar
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table measurement_units {
  id bigint [pk, increment]
  tenant_id bigint
  name varchar [note: 'Chapa, Metro Quadrado, Quilo, Caixa, Unidade']
  slug varchar [note: 'kg, m, cx, un]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

// ==========================================
// 4. INVENTORY & PRODUCTS
// ==========================================

Table products {
  id bigint [pk, increment]
  tenant_id bigint
  slug varchar [note: 'Uniquely identifies item together with brand/supplier']
  brand varchar
  purchase_price decimal [precision: 10, scale: 2]
  suggested_sale_price decimal [precision: 10, scale: 2]
  measurement_unit_id bigint
  supplier_id bigint
  min_stock decimal [precision: 10, scale: 3, default: 0]
  current_stock decimal [precision: 10, scale: 3, default: 0, note: 'Consolidated field']
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table stock_movements {
  id bigint [pk, increment]
  tenant_id bigint
  product_id bigint
  movement_type_id bigint
  quantity decimal [precision: 10, scale: 3]
  purchase_price_at_date decimal [precision: 10, scale: 2]
  sale_price_at_date decimal [precision: 10, scale: 2]
  total_value decimal [precision: 12, scale: 2, note: 'Pre-calculated quantity * purchase_price']
  reference_type varchar [nullable, note: 'sale, nfe_import, manual_adjustment']
  reference_id bigint [nullable]
  created_at timestamp
  updated_at timestamp
}

Table stock_movement_types {
  id bigint [pk, increment]
  name varchar [note: 'Entry, Exit, Adjust, Loss']
  created_at timestamp
  updated_at timestamp
}

Table scraps {
  id bigint [pk, increment]
  tenant_id bigint
  material_name varchar
  width decimal [precision: 8, scale: 2, note: 'Dimensions in mm']
  length decimal [precision: 8, scale: 2]
  thickness decimal [precision: 6, scale: 2]
  scrap_status_id bigint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table scrap_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Available, Reserved, Consumed']
  created_at timestamp
  updated_at timestamp
}

// ==========================================
// 5. PROJECTS & VISUAL KANBAN
// ==========================================

Table projects {
  id bigint [pk, increment]
  tenant_id bigint
  client_id bigint
  environment_id bigint
  name varchar
  kanban_stage_id bigint
  order integer [note: vertical order in kanban]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table kanban_stages {
  id bigint [pk, increment]
  name varchar [note: 'Medicao, Desenho, Apresentacao, Revisando, Aprovado, Cancelado']
  order integer [note: horizontal order in kanban]
  created_at timestamp
  updated_at timestamp
}

Table project_versions {
  id bigint [pk, increment]
  project_id bigint
  version_number integer [note: '1, 2, 3...']
  estimated_value decimal [precision: 12, scale: 2]
  delivery_time_days integer [note: 'Days after sale approval']
  preview_image_path varchar [nullable, note: 'Store path to preview rendering image']
  is_approved boolean [default: false]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table project_items {
  id bigint [pk, increment]
  project_version_id bigint
  product_id bigint
  quantity decimal [precision: 10, scale: 3]
  notes varchar [nullable]
  created_at timestamp
  updated_at timestamp
}

Table service_orders {
  id bigint [pk, increment]
  tenant_id bigint
  project_id bigint
  scheduled_date date
  os_status_id bigint
  created_at timestamp
  updated_at timestamp
}

Table os_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Draft, Scheduled, In Progress, Completed, Cancelled']
  created_at timestamp
  updated_at timestamp
}

Table service_order_employee {
  service_order_id bigint
  employee_id bigint
}

// ==========================================
// 6. SALES & FINANCIALS
// ==========================================

Table sales {
  id bigint [pk, increment]
  tenant_id bigint
  client_id bigint
  project_id bigint [nullable]
  sale_status_id bigint
  total_value decimal [precision: 12, scale: 2]
  sale_date date
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table sale_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Pending, Paid, Cancelled']
  created_at timestamp
  updated_at timestamp
}

Table sale_items {
  id bigint [pk, increment]
  sale_id bigint
  product_id bigint [nullable]
  commercial_description varchar [note: 'Clean client perspective: e.g. Armario Cozinha Planejada']
  internal_description varchar [note: 'Detailed internal perspective: e.g. MDF 15mm + Ferragens Blum']
  quantity decimal [precision: 10, scale: 3]
  unit_price decimal [precision: 10, scale: 2]
  total_price decimal [precision: 12, scale: 2]
  created_at timestamp
  updated_at timestamp
}

Table installments {
  id bigint [pk, increment]
  sale_id bigint
  installment_number integer
  value decimal [precision: 12, scale: 2]
  due_date date
  payment_date date [nullable]
  value_paid decimal [precision: 12, scale: 2, default: 0]
  installment_status_id bigint
  payment_link varchar [nullable]
  asaas_payment_id varchar [nullable]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp [nullable]
}

Table installment_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Pending, Paid, Overdue, Cancelled']
  created_at timestamp
  updated_at timestamp
}

Table accounts_payable {
  id bigint [pk, increment]
  tenant_id bigint
  supplier_id bigint [nullable]
  employee_id bigint [nullable, note: 'For salaries/commissions']
  description varchar
  value decimal [precision: 12, scale: 2]
  due_date date
  payment_date date [nullable]
  payable_status_id bigint
  created_at timestamp
  updated_at timestamp
}

Table payable_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Pending, Paid, Overdue, Cancelled']
  created_at timestamp
  updated_at timestamp
}

Table checks {
  id bigint [pk, increment]
  tenant_id bigint
  check_number varchar
  bank_name varchar
  origin_client_id bigint [nullable]
  value decimal [precision: 12, scale: 2]
  maturity_date date
  check_status_id bigint
  current_holder varchar [nullable, note: 'Safe, Bank, Passed to Supplier X']
  created_at timestamp
  updated_at timestamp
}

Table check_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Received, Deposited, Compensated, Returned, Transferred']
  created_at timestamp
  updated_at timestamp
}

Table commissions {
  id bigint [pk, increment]
  tenant_id bigint
  employee_id bigint
  sale_id bigint
  installment_id bigint
  percentage decimal [precision: 5, scale: 2]
  value decimal [precision: 10, scale: 2]
  commission_status_id bigint
  created_at timestamp
  updated_at timestamp
}

Table commission_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Pending (unpaid installment), Available, Paid']
  created_at timestamp
  updated_at timestamp
}

// ==========================================
// 7. INVOICING & DOCUMENT LOGS
// ==========================================

Table invoices {
  id bigint [pk, increment]
  tenant_id bigint
  sale_id bigint
  invoice_number varchar
  xml_path varchar [nullable, note: 'Store path to NF-e/NFS-e XML file']
  pdf_path varchar [nullable, note: 'Store path to NF-e/NFS-e PDF document']
  issued_at timestamp [nullable]
  invoice_status_id bigint
  created_at timestamp
  updated_at timestamp
}

Table invoice_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Processing, Issued, Cancelled, Failed']
  created_at timestamp
  updated_at timestamp
}

Table nfe_imports {
  id bigint [pk, increment]
  tenant_id bigint
  supplier_id bigint
  invoice_number varchar
  xml_path varchar [note: 'Store path to parsed XML source file']
  total_value decimal [precision: 12, scale: 2]
  imported_at timestamp
  created_at timestamp
  updated_at timestamp
}

// ==========================================
// 8. CHATS & WHATSAPP LOGGER
// ==========================================

Table whatsapp_chats {
  id bigint [pk, increment]
  tenant_id bigint
  client_id bigint
  whatsapp_phone varchar
  last_message_at timestamp
  chat_status_id bigint
  created_at timestamp
  updated_at timestamp
}

Table chat_statuses {
  id bigint [pk, increment]
  name varchar [note: 'Active, Pending Answer, Finished']
  created_at timestamp
  updated_at timestamp
}

Table whatsapp_messages {
  id bigint [pk, increment]
  whatsapp_chat_id bigint
  sender_type varchar [note: 'client, employee, system']
  message_body text
  attachment_path varchar [nullable, note: 'Store path to media file']
  is_read boolean [default: false]
  created_at timestamp
  updated_at timestamp
}

// ==========================================
// 9. OPERATIONS AGENDA
// ==========================================

Table calendar_events {
  id bigint [pk, increment]
  tenant_id bigint
  title varchar
  description text [nullable]
  start_time timestamp
  end_time timestamp
  google_calendar_event_id varchar [nullable]
  event_type_id bigint
  created_at timestamp
  updated_at timestamp
}

Table calendar_event_types {
  id bigint [pk, increment]
  name varchar [note: 'Measurement, Presentation, Installation']
  created_at timestamp
  updated_at timestamp
}

// ==========================================
// REFERENCES (Relationships)
// ==========================================

Ref: tenants.status_id > tenant_statuses.id
Ref: users.tenant_id > tenants.id
Ref: roles.tenant_id > tenants.id
Ref: role_has_permissions.role_id > roles.id
Ref: role_has_permissions.permission_id > permissions.id
Ref: model_has_roles.role_id > roles.id
Ref: model_has_permissions.permission_id > permissions.id
Ref: clients.tenant_id > tenants.id
Ref: addresses.tenant_id > tenants.id
Ref: addresses.client_id > clients.id
Ref: addresses.supplier_id > suppliers.id
Ref: crm_leads.tenant_id > tenants.id
Ref: crm_leads.client_id > clients.id
Ref: crm_leads.stage_id > crm_pipeline_stages.id
Ref: suppliers.tenant_id > tenants.id
Ref: employees.tenant_id > tenants.id
Ref: employees.user_id > users.id
Ref: environments.tenant_id > tenants.id
Ref: measurement_units.tenant_id > tenants.id
Ref: products.tenant_id > tenants.id
Ref: products.measurement_unit_id > measurement_units.id
Ref: products.supplier_id > suppliers.id
Ref: stock_movements.tenant_id > tenants.id
Ref: stock_movements.product_id > products.id
Ref: stock_movements.movement_type_id > stock_movement_types.id
Ref: scraps.tenant_id > tenants.id
Ref: scraps.scrap_status_id > scrap_statuses.id
Ref: projects.tenant_id > tenants.id
Ref: projects.client_id > clients.id
Ref: projects.environment_id > environments.id
Ref: projects.kanban_stage_id > kanban_stages.id
Ref: project_versions.project_id > projects.id
Ref: project_items.project_version_id > project_versions.id
Ref: project_items.product_id > products.id
Ref: service_orders.tenant_id > tenants.id
Ref: service_orders.project_id > projects.id
Ref: service_orders.os_status_id > os_statuses.id
Ref: service_order_employee.service_order_id > service_orders.id
Ref: service_order_employee.employee_id > employees.id
Ref: sales.tenant_id > tenants.id
Ref: sales.client_id > clients.id
Ref: sales.project_id > projects.id
Ref: sales.sale_status_id > sale_statuses.id
Ref: sale_items.sale_id > sales.id
Ref: sale_items.product_id > products.id
Ref: installments.sale_id > sales.id
Ref: installments.installment_status_id > installment_statuses.id
Ref: accounts_payable.tenant_id > tenants.id
Ref: accounts_payable.supplier_id > suppliers.id
Ref: accounts_payable.employee_id > employees.id
Ref: accounts_payable.payable_status_id > payable_statuses.id
Ref: checks.tenant_id > tenants.id
Ref: checks.origin_client_id > clients.id
Ref: checks.check_status_id > check_statuses.id
Ref: commissions.tenant_id > tenants.id
Ref: commissions.employee_id > employees.id
Ref: commissions.sale_id > sales.id
Ref: commissions.installment_id > installments.id
Ref: commissions.commission_status_id > commission_statuses.id
Ref: invoices.tenant_id > tenants.id
Ref: invoices.sale_id > sales.id
Ref: invoices.invoice_status_id > invoice_statuses.id
Ref: nfe_imports.tenant_id > tenants.id
Ref: nfe_imports.supplier_id > suppliers.id
Ref: whatsapp_chats.tenant_id > tenants.id
Ref: whatsapp_chats.client_id > clients.id
Ref: whatsapp_chats.chat_status_id > chat_statuses.id
Ref: whatsapp_messages.whatsapp_chat_id > whatsapp_chats.id
Ref: calendar_events.tenant_id > tenants.id
Ref: calendar_events.event_type_id > calendar_event_types.id

Ref: plans.plan_status_id > plan_statuses.id
Ref: tenant_subscriptions.tenant_id > tenants.id
Ref: tenant_subscriptions.plan_id > plans.id
Ref: tenant_subscriptions.subscription_status_id > subscription_statuses.id
Ref: tenant_invoices.tenant_id > tenants.id
Ref: tenant_invoices.tenant_subscription_id > tenant_subscriptions.id
Ref: tenant_invoices.invoice_status_id > tenant_invoice_statuses.id
```
