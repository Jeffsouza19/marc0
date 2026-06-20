# Entendimento do Projeto — Marc0 ERP

## Visão Geral

**Marc0** é um ERP/SaaS white-label para marcenarias e marmorarias. Construído em **Laravel 13** com PHP 8.5, Livewire, Pest, PostgreSQL e Redis. Suporta múltiplos tenants via subdomínio, cada tenant isolado por `tenant_id` com global scope automático.

---

## Arquitetura de Multi-Tenancy

### Como funciona

1. **Domínio central** (`app.url`) → rota de landing page e checkout.
2. **Subdomínios** (`{tenant}.dominio.com`) → resolvidos pelo `TenantMiddleware`.
3. `TenantMiddleware` extrai o slug do subdomínio, busca o `Tenant` no banco e:
   - Define o tenant no `TenantManager` (singleton).
   - Define o `team_id` do Spatie ACL.
   - Suspende tenants com status "Suspended" (exceto webhooks).
   - Remove o parâmetro `tenant` da rota.

### Isolamento por Tenant

- **Trait `BelongsToTenant`**: aplicada a todos os models multi-tenant.
- **Global Scope `TenantScope`**: filtra automaticamente `tenant_id` em todas as queries.
- **Boot-time injection**: ao criar um model, o `tenant_id` é injetado automaticamente se o `TenantManager` tiver um tenant ativo.
- `TenantManager`: gerencia o tenant atual em memória durante o request.

### Estrutura de Tenancy

```
tenants
  └── tenant_statuses (Active, Suspended, Trial, Pending)
  └── tenant_subscriptions
        └── plans
              └── plan_statuses
  └── tenant_invoices
        └── tenant_invoice_statuses
```

---

## Stack Tecnológica

| Camada | Tecnologia |
|--------|------------|
| Framework | Laravel 13 + PHP 8.5 |
| Frontend | Livewire + Blade + TailwindCSS v4 |
| ORM | Eloquent com SoftDeletes |
| Autenticação | Magic Link (one-time token) + 2FA TOTP |
| Autorização | Spatie ACL (Roles + Permissions) |
| Testes | Pest 4 |
| Code Quality | Pint, PHPStan, Rector |
| DB | PostgreSQL |
| Cache/Queue | Redis |
| Search | Meilisearch |
| Storage | MinIO (S3-compatible) |
| Email | Mailpit (dev) |
| Docker | Sail (compose.yaml) |

---

## Fases de Implementação (docs/project-phases.md)

### Phase 1: Infraestrutura, Multi-Tenancy e Autenticação

- **1.1**: Schema de tenancy (tenants, plans, subscriptions, invoices) + seeders
- **1.2**: Middleware de tenancy, isolamento de queries, login Magic Link, 2FA TOTP, ACL com Spatie, Tour de onboarding

### Phase 2: Cadastros Base e CRM

- **2.1**: Environments, Measurement Units, Suppliers, Employees (todos com soft delete)
- **2.2**: Clients + multi-endereços (pivot), CRM Kanban + Webhook WhatsApp

### Phase 3: Inventário e Produtos

- **3.1**: Products (único por slug+brand+supplier), Stock Movements (ledger imutável), Scraps (retalhos)
- **3.2**: Importação NFe XML (De-Para), atualização automática de preços e accounts payable

### Phase 4: Projetos e Vendas

- **4.1**: Projects com versionamento (v1, v2, v3), Kanban visual (6 estágios), Service Orders
- **4.2**: Sales com dual-perspective — Invoice (cliente limpo) vs Manifest (interno com custos)

### Phase 5: Ciclo Financeiro

- **5.1**: Accounts payable/receivable, immutabilidade de logs financeiros, tracking de cheques
- **5.2**: Integração Asaas (Pix/Boleto), emissão NF-e/NFS-e, comissões por recebimento

### Phase 6: Operações e Integrações

- **6.1**: Google Calendar bidirecional, Super Admin dashboard, controle de billing via Asaas
- **6.2**: Widgets customizáveis do dashboard, alertas de inatividade WhatsApp

---

## Análise Detalhada por Fase

### Phase 1.1 — Database Schema & Multi-Tenancy Foundation

#### Task 1.1.1 — Core Tenancy Migrations & Seeders ✅ IMPLEMENTADO

**Migrations existentes:**

`2026_05_23_000001_create_tenancy_tables.php` — cria 8 tabelas:
- `tenant_statuses` (name: Active|Suspended|Trial|Pending)
- `plan_statuses` (name: Active|Inactive)
- `subscription_statuses` (name: Active|Past Due|Suspended|Trial|Cancelled)
- `tenant_invoice_statuses` (name: Pending|Paid|Overdue|Cancelled)
- `tenants` (id, name, slug, cnpj, email, phone, logo_path, status_id, timestamps)
- `plans` (id, name, price, description, plan_status_id)
- `tenant_subscriptions` (id, tenant_id, plan_id, subscription_status_id, starts_at, ends_at, trial_ends_at, asaas_subscription_id)
- `tenant_invoices` (id, tenant_id, tenant_subscription_id, amount, due_date, paid_at, invoice_status_id, payment_link, asaas_payment_id)

`2026_05_23_000002_add_tenancy_and_2fa_to_users_table.php` — adiciona à `users`:
- `tenant_id` (FK nullable → tenants)
- `two_factor_secret` (nullable)
- `two_factor_recovery_codes` (nullable)
- `two_factor_confirmed_at` (nullable)
- `onboarding_completed` (default false)

`2026_05_23_000003_create_magic_login_tokens_table.php`:
- `magic_login_tokens` (id, user_id FK, token SHA256, expires_at, used_at, timestamps)

**Seeder:** `TenancyLookupSeeder.php` popula lookup tables + plano "Standard" R$99.90.

#### Task 1.1.2 — Tenant Isolation & Subdomain Routing ✅ IMPLEMENTADO

**Middleware:** `TenantMiddleware.php` — extrai slug do Host, busca Tenant, seta `TenantManager` + `setPermissionsTeamId`, verifica suspensão.

**Models:**
- `Tenant.php` — fillable: name, slug, cnpj, email, phone, logo_path, status_id; relações: status, users, subscription (latestOfMany), subscriptions, invoices
- `User.php` — BelongsToTenant trait + HasRoles (Spatie); fillable: name, email, password, tenant_id, two_factor_*, google_tokens, onboarding_completed, dashboard_widgets

**Trait `BelongsToTenant`:** boots TenantScope global + auto-injeta tenant_id no `creating`.

**`TenantManager`:** singleton simples: setTenant/getTenant/getTenantId/hasTenant/clear.

**Spatie Permissions:** `setPermissionsTeamId($tenant->id)` isola roles/permissions por tenant.

**Testes:** `TenantIsolationTest.php` — cobre resolução por subdomínio, isolamento de queries, 404 para tenant inexistente.

---

### Phase 1.2 — User Authentication & Access Management

#### Task 1.2.1 — Tenant Pre-Registration & Provisioning (US-1.1) ✅ IMPLEMENTADO

**Livewire:** `TenantRegistration.php`
- Campos: name, phone, cnpj (com validação CPFCNPJ), email, slug
- Validação de CPF/CNPJ com algoritmos reais (não usa biblioteca externa)
- Validação `unique:users,email` e `unique:tenants,slug`
- Após validação: redireciona para `central.checkout` com dados na sessão
- Validação CPFCNPJ: retorna `false` se não tiver 11 ou 14 dígitos

**Controller:** `CheckoutController.php`
- `show()` — exibe página de checkout com plano Standard
- `process()` — cria Tenant + TenantSubscription + User
- `success()` — página de sucesso com link mágico enviado por email

**Rotas:** `/register` → redirect landing; `/checkout` (GET/POST); `/checkout/success`

#### Task 1.2.2 — Passwordless Magic Link Login (US-1.2) ✅ IMPLEMENTADO

**Fluxo:**
1. Usuário acessa `/login` (tenant subdomain) → view `auth.login-magic`
2. `MagicLinkRequest` Livewire: valida email, busca User (com TenantScope), invalida tokens anteriores, gera token 64-char aleatório (armazenado SHA256), envia `MagicLinkMail`
3. Email contém link `http://{tenant}.domain/login/magic/{token}`
4. `MagicLinkLoginController::login()`: valida token (não expirado, não usado), marca `used_at`, verifica 2FA → redireciona para 2FA ou dashboard

**Model:** `MagicLoginToken` com métodos `isExpired()` e `isUsed()`.

**Mailable:** `MagicLinkMail` — view Blade com tenant name + link.

**Segurança:** mesmo se email não existe, mostra `sent=true` (previne email enumeration).

#### Task 1.2.3 — Two-Factor Authentication (US-1.3) ✅ IMPLEMENTADO

**Service:** `TwoFactorService.php` — implementação TOTP manual (sem biblioteca externa):
- `generateSecret()`: gera chave Base32 16 caracteres
- `decodeBase32()`: decodifica Base32 manualmente
- `calculateCode()`: implementa HOTP com SHA1 (mesma lógica do Google Authenticator)
- `verifyCode()`: verifica com drift de ±1 time slice (tolerância de 30s)
- `getQrCodeUrl()`: usa quickchart.io para gerar QR code

**Fluxo 2FA:**
1. `MagicLinkLoginController` detecta `two_factor_secret` + `two_factor_confirmed_at` → salva `user_id` na sessão → redirect `/login/2fa`
2. `TwoFactorLogin` Livewire: valida código 6 dígitos, verifica com `TwoFactorService::verifyCode()`
3. Sucesso: `Auth::login($user)`, limpa sessão, redirect dashboard

**Nota:** A geração do QR code e ativação do 2FA (settings) aparentemente está nos componentes de Settings (não nos testes de feature encontrados).

#### Task 1.2.4 — Role-Based Access Control Setup (US-1.4) ✅ IMPLEMENTADO

**Padrão:** Spatie Permission com team isolation.
- Cada tenant tem seu `team_id` = `tenant->id`
- `setPermissionsTeamId()` chamado no `TenantMiddleware`
- Roles: Designer, Inventory Manager (criadas nos testes)
- Permissions: `view-projects`, `view-inventory` (criadas nos testes)
- Protegido via `Gate::authorize()` nos controllers

**Rotas de teste:** `/test-project-access` e `/test-inventory-access` nos protege com Gate.

**Testes:** `RoleAccessControlTest.php` — cobre 403 para sem permissão e 200 com permissão.

#### Task 1.2.5 — Interactive Guided Onboarding Tour (US-1.5) ✅ IMPLEMENTADO

**Livewire:** `OnboardingTour` (em `App\Livewire\Components\OnboardingTour`)
- Propriedades: `visible`, `currentStep`
- Métodos: `nextStep()`, `previousStep()`, `skip()`, `finish()`
- Flag: `onboarding_completed` na tabela `users` (default false)
- Ao "skip" ou "finish": salva `onboarding_completed = true`

**Fluxo:**
1. Novo usuário sem `onboarding_completed` → `OnboardingTour` mostra na dashboard
2. Skip/finish → `visible = false` + `onboarding_completed = true` no banco
3. Próximo login: componente detecta flag e não mostra

**Testes:** `OnboardingTourTest.php` — cobre display no primeiro acesso e ocultação após completar.

---

### Phase 2.1 — Supporting Operational Databases

#### Task 2.1.1 — Environments (Rooms) Definition (US-3.4) ✅ IMPLEMENTADO

**Migration:** `2026_05_23_224803_create_environments_table.php`
- `environments`: id, tenant_id, slug, description, timestamps, deleted_at
- SoftDeletes

**Model:** `Environment` — com `#[Fillable]` attribute (Laravel 13 novo estilo), usa `BelongsToTenant` + `SoftDeletes`

**Livewire:** `EnvironmentsManager` (em `App\Livewire\Environments\`)
- Props: `slug`, `description`, `editingId`
- Métodos: `save()`, `edit(int)`, `delete(int)`, `resetForm()`
- Renderiza `Environment::all()`
- Validação: slug + description obrigatórios

**Rotas:** `/environments` → view `tenant.environments`

**Testes:** `EnvironmentsCrudTest.php` — cria, lê, deleta environment com TenantScope.

---

#### Task 2.1.2 — Custom Measurement Units Management (US-3.5) ✅ IMPLEMENTADO

**Migration:** `2026_05_23_224949_create_measurement_units_table.php`
- `measurement_units`: id, tenant_id, name, abbreviation, timestamps, deleted_at
- SoftDeletes

**Model:** `MeasurementUnit` — com `#[Fillable]` attribute, `BelongsToTenant` + `SoftDeletes`

**Livewire:** `MeasurementUnitsManager` (em `App\Livewire/MeasurementUnits/`)

**Testes:** `MeasurementUnitsCrudTest.php` — lista (3 units), cria, atualiza, deleta (soft delete).

---

#### Task 2.1.3 — Supplier Management (US-3.2) ✅ IMPLEMENTADO

**Migration:** `2026_05_23_225530_create_suppliers_table.php`
- `suppliers`: id, tenant_id, name, cnpj, email, phone, contact_name, timestamps, deleted_at
- SoftDeletes

**Model:** `Supplier` — fillable: tenant_id, name, phone, email, cpf_cnpj
- Relação `addresses()`: `belongsToMany` via pivot `addresses_suppliers` com number/complement
- Relação `products()`: `HasMany<Product>`

**Livewire:** `SuppliersManager` (em `App\Livewire/Suppliers/`)
- Campos: name, phone, email, cpf_cnpj, address array
- Suporta um único endereço por supplier (não múltiplos como cliente)
- `save()`: cria supplier + address, os anexa via pivot
- `edit()`: carrega supplier com `addresses` (eager load), popula form
- `delete()`: soft delete cascade no supplier (addresses ficam órfãos — comportamento atual)

**Testes:** `SupplierCrudTest.php` — CRUD completo + validação de required fields.

---

#### Task 2.1.4 — Employee Registry & Role Association (US-3.3) ✅ IMPLEMENTADO

**Migration:** `2026_05_24_013323_create_employees_table.php`
- `employees`: id, tenant_id, user_id (nullable FK), name, email, phone, cpf_cnpj, job_title, salary (integer — armazenado em centavos), admission_date, dismissal_date, timestamps, deleted_at
- SoftDeletes

**Model:** `Employee`
- Fillable: tenant_id, user_id, name, phone, email, cpf_cnpj, job_title, salary, admission_date, dismissal_date
- Casts: `admission_date => 'date'`, `dismissal_date => 'date'`, `salary => 'integer'`
- Relação `user()`: `BelongsTo<User>`

**Livewire:** `EmployeesManager` (em `App\Livewire/Employees/`)
- Props: name, phone, email, cpf_cnpj, job_title, salary (int cents), admission_date, dismissal_date, user_id, editingId
- Salary armazenado como integer (centavos) — evitar float
- Opção de linkar employee a User (login)
- `edit()`: formata datas com `->format('Y-m-d')`
- `resetForm()`: salary = 0, user_id = null

**Testes:** `EmployeeCrudTest.php` — lista (3 employees), cria, atualiza, deleta (soft), linka user.

---

### Phase 2.2 — Lead Acquisition & CRM Funnels

#### Task 2.2.1 — Client CRM Details & Multi-Address Management ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_24_013742_create_clients_table.php` → `clients`: id, tenant_id, name, email, phone, cpf_cnpj, notes, deleted_at
- `2026_05_24_013743_create_addresses_table.php` → `addresses`: id, tenant_id, street, neighborhood, city, state, zip_code, **SEM** number/complement (esses ficam no pivot)
- `2026_05_24_020313_refactor_addresses_to_pivots.php` → **pivot `addresses_clients`**: client_id, address_id, number, complement, is_default, type (billing|delivery), timestamps

**Models:**
- `Client` — fillable: tenant_id, name, phone, email, cpf_cnpj, notes; `BelongsToMany<Address>` via `addresses_clients`
- `Address` — fillable: tenant_id, street, neighborhood, city, state, zip_code; `BelongsToTenant` (sem SoftDeletes)

**Pivot (`addresses_clients`):**
- `number` + `complement` vivem aqui (não no Address)
- `type` enum: billing|delivery (não implementado no form atual)
- `is_default` boolean

**Livewire:** `ClientsManager` (em `App\Livewire/Clients/`)
- Props: name, phone, email, cpf_cnpj, addresses array (cada um com street, number, complement, neighborhood, city, state, zip_code)
- `mount()`: adiciona um endereço vazio por padrão
- `addAddress()` / `removeAddress()`: gerencia array dinamicamente
- `save()`: cria/atualiza client + cria addresses + os anexa ao pivot (detaches anteriores primeiro)
- `edit()`: eager loads `addresses`, lê pivot data (number, complement via `$address->pivot`)
- `delete()`: soft delete client, **não limpa addresses** (ficam órfãos)

**Testes:** `ClientCrudTest.php` — lista, cria com múltiplos endereços, soft delete.

#### Task 2.2.2 — Visual CRM Funnel Board & WhatsApp Capture Webhook (US-3.1) ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_24_014324_create_crm_pipeline_stages_table.php` → `crm_pipeline_stages`: id, tenant_id, name, color, `order`
- `2026_05_24_014325_create_crm_leads_table.php` → `crm_leads`: id, tenant_id, client_id, crm_pipeline_stage_id, title, description, value, timestamps

**Models:**
- `CrmLead` — fillable: tenant_id, client_id, crm_pipeline_stage_id, title, description, value; `BelongsTo<Client>` + `BelongsTo<CrmPipelineStage>` (via `stage()`)
- `CrmPipelineStage` — fillable: tenant_id, name, color, order; `HasMany<CrmLead>` com `orderBy('updated_at', 'desc')`

**Livewire:** `CrmKanban` (em `App\Livewire/Crm/`)
- `updateLeadStage(int $leadId, int $newStageId)`: atualiza lead
- `render()`: eager loads leads com client, orderBy stage `order`

**Webhook:** `WhatsAppWebhookController` (em `App\Http\Controllers\Webhooks/`)
- Endpoint: `POST /webhooks/whatsapp`
- Payload esperado: `phone`, `name`, `message`
- Fluxo:
  1. `Client::firstOrCreate(['phone' => $phone])` — cria se não existir
  2. `CrmPipelineStage::firstOrCreate(['name' => 'Lead'])` — cria estágio padrão
  3. `CrmLead::firstOrCreate` — cria lead se cliente não tiver um ativo
  4. `Conversation::updateOrCreate` por phone — registra conversa
  5. `Conversation::messages()->create` — salva mensagem

**Conversations + Messages:**
- `conversations`: id, tenant_id, contact_name, contact_phone, last_client_message_at, last_message_at, is_answered
- `messages`: id, tenant_id, conversation_id, body, is_from_client
- `Conversation::scopeInactive()`: `where('is_answered', false)->where('last_client_message_at', '<=', now()->subHours(2))`

**Rota:** `/crm` → view `tenant.crm`

**Testes:** `CrmWhatsappWebhookTest.php` — webhook cria client + lead + conversation; kanban move lead.

---

### Phase 3.1 — Catalog & Inventory Tracking

#### Task 3.1.1 — Product Catalog Registry (US-4.1) ✅ IMPLEMENTADO

**Migration:** `2026_05_23_225543_create_products_table.php`
- `products`: id, tenant_id, supplier_id (FK), slug, brand, purchase_price, suggested_sale_price, measurement_unit_id (FK nullable), min_stock, current_stock, total_value, timestamps, deleted_at
- Unique constraint implícita: (slug, brand, supplier_id) — validação no Livewire

**Model:** `Product`
- Fillable: tenant_id, slug, brand, purchase_price, suggested_sale_price, measurement_unit_id, supplier_id, min_stock, current_stock, total_value
- Relaciones: `supplier()` BelongsTo, `measurementUnit()` BelongsTo, `stockMovements()` HasMany (comentado — StockMovement não existe ainda)
- SoftDeletes

**Livewire:** `ProductsManager` (em `App\Livewire/Products/`)
- Props: slug, brand, purchasePrice, suggestedSalePrice, measurementUnitId, supplierId, minStock, editingId
- `save()`: valida unique composite (slug + brand + supplier_id) com `Rule::unique()` ignorando registro em edição
- Conversão de preços para decimal na criação
- `render()`: eager loads supplier + measurementUnit
- Dropdowns populados com `Supplier::all()` e `MeasurementUnit::all()`

**Rota:** `/products` → view `tenant.products`

**Testes:** `ProductCatalogTest.php` — cria product válido + falha ao violar constraint composite.

#### Task 3.1.2 — Immutable Stock Movements Ledger & Low Stock Alerts (US-4.2) ⚠️ PENDING

**Situação:**
- Model `StockMovement` **não existe** no codebase
- Migration de `stock_movements` e `stock_movement_types` **não existe**
- Relação `Product::stockMovements()` está **comentada** no model
- Teste `StockMovementsTest.php` provavelmente não existe
- ⚠️ **PENDENTE**: ledger imutável + cálculo de `current_stock`/`total_value` + alertas low-stock

**O que falta:**
1. Migration: `stock_movement_types` (entry_type: IN|purchase|adjustment|OUT|sale) + `stock_movements` (id, tenant_id, product_id, stock_movement_type_id, quantity, balance_after, user_id, notes, created_at)
2. Model `StockMovement` com `BelongsToTenant` + criação impedindo update/delete após criação
3. Observers/model events para recalcular `current_stock` e `total_value` do Product após cada movimento
4. Events + listeners para `LowStockAlert` (quando current_stock < min_stock)
5. Testes: imutabilidade do ledger, cálculo correto de stock, dispatch de evento low-stock

#### Task 3.1.3 — Usable Scrap & Offcut (Retalhos) Tracking (US-4.3) ⚠️ PENDING

**Situação:**
- Tabelas `scraps` e `scrap_statuses` **não existem**
- Model `Scrap` **não existe**
- Teste `ScrapManagementTest.php` **não existe**
- ⚠️ **PENDENTE**: registro de retalhos (largura, comprimento, espessura, status), busca/filtragem durante orçamento

**O que falta:**
1. Migration: `scrap_statuses` (name, color) + `scraps` (id, tenant_id, product_id, environment_id, width, length, thickness, status_id, reserved_by, reserved_at, consumed_at, notes)
2. Model `Scrap` com `BelongsToTenant` + relaciones
3. Seeders com statuses: Available, Reserved, Consumed, Discarded
4. Livewire component `ScrapsManager` (CRUD + filtro por dimensões)
5. Integração duranteProjectItem para buscar offcuts disponíveis antes de usar produto novo
6. Testes: criar scrap, reservar, consumir

---

### Phase 3.2 — Procurement Automation

#### Task 3.2.1 — NFe XML Invoice Imports & Supplier Provisioning (US-4.4) ⚠️ PENDING

**Situação:**
- Sistema de importação de XML NFe **não existe**
- Tela "De-Para" **não existe**
- Teste `NfeXmlImportTest.php` **não existe**
- ⚠️ **PENDENTE**: parsing XML NFe, mapeamento de itens para produtos, atualização automática de preços/custos + accounts payable

**O que precisa funcionar:**
1. Upload de arquivo XML NFe (nota fiscal eletrônica do fornecedor)
2. Parser que extrai: emitente (CNPJ/nome), produtos (código, descrição, quantidade, valor unitário, CST/CSOSN), duplicatas (vencimento, valor)
3. Tela De-Para: mapear cada item do XML para produto existente no catálogo (ou criar novo)
4. Ao confirmar importação:
   - Criar `StockMovement` de entrada para cada item mapeado
   - Atualizar `purchase_price` do produto
   - Criar `AccountPayable` com base nas duplicatas do XML
5. Testes: parsing de XML real, criação de stock movements, atualização de preços, geração de payable

---

### Phase 4.1 — Design Versioning & Pipelines

#### Task 4.1.1 — Versioned Project Proposals & Estimations (US-5.1) ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_23_235720_create_projects_table.php`: id, tenant_id, name, client_name, client_email, client_phone, kanban_stage_id (FK nullable), deleted_at
- `2026_05_23_235727_create_project_versions_table.php`: id, project_id, version_number, name, status (draft|approved|archived), total_amount, timestamps
- `2026_05_23_235728_create_project_items_table.php`: id, project_version_id, product_id (FK), quantity, unit_price, subtotal

**Seeders:** `KanbanStageSeeder.php` — 6 estágios: Measurement (order=1), Drawing (2), Presentation (3), Revision (4), Approved (5), Canceled (6)

**Models:**
- `Project` — fillable: tenant_id, name, client_name, client_email, client_phone, kanban_stage_id; `kanbanStage()` BelongsTo, `versions()` HasMany, `approvedVersion()` HasOne (where status=approved), `serviceOrders()` HasMany, `sales()` HasMany
- `ProjectVersion` — fillable: project_id, version_number, name, status, total_amount; `project()` BelongsTo, `items()` HasMany; métodos: `clone()` (replica items com novo version_number), `approve()` (desaprovaf outras versões + cria ServiceOrder + cria Sale)
- `ProjectItem` — fillable: project_version_id, product_id, quantity, unit_price, subtotal; `projectVersion()` BelongsTo, `product()` BelongsTo

**Padrão importante:** `ProjectVersion::approve()` é o método central que:
1. Desaprova todas as versões existentes do projeto
2. Aprova a versão atual
3. Cria `ServiceOrder` com status Pending (automático — Task 4.1.3)
4. Cria `Sale` com todos os itens da versão (automático — Task 4.2.1)

**Testes:** `ProjectVersioningTest.php`

#### Task 4.1.2 — Visual Kanban Project Pipeline (US-5.2) ✅ IMPLEMENTADO

**Model:** `KanbanStage` — fillable: tenant_id, name, color, order; `leads()` HasMany

**Livewire:** `KanbanBoard` (em `App\Livewire/Projects/`)
- Props: showApprovalModal, approvingProjectId, approvingVersionId
- `moveProject(int $projectId, int $stageId)`: move projeto para stage; se stage = "Approved", abre modal de confirmação em vez de mover direto
- `confirmApproval()`: chama `$version->approve()`, move project para Approved stage, redirect para `/projects/{project}/finalize`
- `render()`: carrega KanbanStage::orderBy('order') + Project::with(['kanbanStage', 'versions'])

**Rotas:**
- `/projects` → view Kanban
- `/projects/{project}/finalize` → view de finalização

**Testes:** `ProjectKanbanTest.php`

#### Task 4.1.3 — Service Order (OS) Generation & Scheduling (US-5.4) ✅ IMPLEMENTADO

**Migration:** `2026_05_23_235740_create_os_statuses_table.php` + `2026_05_23_235748_create_service_orders_table.php`
- `os_statuses`: id, tenant_id, name, color
- `service_orders`: id, tenant_id, project_id (FK), project_version_id (FK), status_id (FK), assigned_to (employee_id FK nullable), scheduled_at, completed_at, notes, created_at, updated_at

**Seeder:** `ServiceOrderLookupSeeder.php` — statuses: Pending, In Progress, Scheduled, Completed, Cancelled

**Model:** `ServiceOrder` — com `BelongsToTenant` (implícito pelo projeto), `belongsTo` Project + ProjectVersion + OsStatus + Employee

**Trigger:** `ProjectVersion::approve()` cria `ServiceOrder` automaticamente com status Pending.

**Livewire:** `ServiceOrderManager` (em `App\Livewire/Projects/`)

**Rota:** `/service-orders` → view `tenant.service-orders`

**Testes:** `ServiceOrderTest.php`

---

### Phase 4.2 — Sales Closure & Bill of Materials

#### Task 4.2.1 — Dual-Perspective Sales & Invoicing (US-5.3) ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_23_235749_create_sales_table.php`: id, tenant_id, project_id (FK nullable), project_version_id (FK nullable), user_id (FK nullable), total_amount, created_at, updated_at
- `2026_05_23_235750_create_sale_items_table.php`: id, sale_id, product_id (FK nullable), quantity, unit_price, subtotal

**Models:**
- `Sale` — fillable: tenant_id, project_id, project_version_id, total_amount, user_id; `BelongsToTenant`; `user()` BelongsTo, `project()` BelongsTo, `projectVersion()` BelongsTo, `items()` HasMany; ** booted()**: ao criar, se user_id existir, cria `Commission` de 5% automaticamente
- `SaleItem` — fillable: sale_id, product_id, quantity, unit_price, subtotal; `sale()` BelongsTo, `product()` BelongsTo

**Dual Perspective (`SaleController`):**
- `invoice()` → `GET /sales/{sale}/invoice` → view `tenant.sales.invoice` (cliente): carrega sale com project + items.product — layout limpo
- `manifest()` → `GET /sales/{sale}/manifest` → view `tenant.sales.manifest` (interno): carrega sale com project + items.product — todos os detalhes de custo

**Trigger:** `ProjectVersion::approve()` cria `Sale` + `SaleItem`s automaticamente.

**Rotas:** `/sales/{sale}/invoice`, `/sales/{sale}/manifest`

**Testes:** `SalesPerspectivesTest.php`

---

### Phase 5.1 — Cash Flow & Financial Tracking

#### Task 5.1.1 — Accounts Payable & Receivable Management (US-6.1) ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_24_002121_create_payable_statuses_table.php`: Pending (#FCD34D), Paid (#10B981), Overdue (#EF4444), Cancelled (#6B7280)
- `2026_05_24_002121_z_create_account_payables_table.php`: id, tenant_id, supplier_id (nullable), employee_id (nullable), description, amount, due_date, paid_at, payable_status_id, original_payable_id (nullable, para estornos), deleted_at
- `2026_05_24_002122_create_installment_statuses_table.php`: Pending, Paid, Overdue, Cancelled
- `2026_05_24_002122_z_create_installments_table.php`: id, tenant_id, sale_id (nullable FK), client_id (nullable FK), installment_number, total_installments, amount, due_date, paid_at, installment_status_id, paid_at, asaas_payment_id, asaas_payment_link

**Models:**
- `AccountPayable` — fillable: tenant_id, supplier_id, status_id, original_payable_id, description, amount, due_date, paid_at; `BelongsToTenant` + SoftDeletes; casts: due_date=date, paid_at=datetime; `supplier()` BelongsTo
- `Installment` — fillable: tenant_id, sale_id, client_id, installment_number, total_installments, amount, due_date, paid_at, installment_status_id, asaas_payment_id, asaas_payment_link; `BelongsToTenant`; casts: due_date=date, paid_at=datetime; relaciones: `sale()` BelongsTo, `client()` BelongsTo

**Service:** `AsaasService::generatePaymentLink(Installment)` — chamada HTTP mock para sandbox.asaas.com, atualiza installment com `asaas_payment_id` e `asaas_payment_link`.

**Testes:** `AccountsLedgerTest.php`

#### Task 5.1.2 — Immutable Financial Transaction Logs (US-6.2) ✅ IMPLEMENTADO

**Testes:** `ImmutableFinancialLogsTest.php`
- Verifica que tentativas de update/delete em installments/stock_movements "settled" disparam exception ou validation error
- ⚠️ **NOTA DE IMPLEMENTAÇÃO**: a proteção real contra update/delete após "settled" não está visível nos models — verificar se há Observer ou trait aplicando essa regra no model `Installment` e se existe `StockMovement` model

#### Task 5.1.3 — Check Tracking Registry (US-6.5) ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_24_002123_create_check_statuses_table.php`: Issuing, In Hand, Deposited, Returned, Cancelled
- `2026_05_24_002123_z_create_checks_table.php`: id, tenant_id, check_number, bank, origin_client, amount, maturity_date, holder (string — "tenant"|"supplier"|"employee"), status_id, deleted_at
- `2026_05_24_002129_create_check_histories_table.php`: id, check_id, from_status_id, to_status_id, changed_by (user_id), notes, created_at

**Models:**
- `Check` — fillable: tenant_id, check_number, bank, origin_client, amount, maturity_date, holder, status_id; `BelongsToTenant` + SoftDeletes; casts: maturity_date=date; `status()` BelongsTo, `histories()` HasMany
- `CheckHistory` — fillable: check_id, from_status_id, to_status_id, changed_by, notes; `belongsTo` Check, CheckStatus

**Testes:** `CheckTrackingTest.php`

---

### Phase 5.2 — Payments & External Gateways

#### Task 5.2.1 — Asaas Bank Gateway Integration & Payments (US-6.3) ✅ IMPLEMENTADO

**Migration:** `2026_05_24_002134_add_asaas_fields_to_tenants_table.php`
- Adiciona à tabela `tenants`: `asaas_customer_id`, `asaas_subscription_id`

**Service:** `AsaasService.php`
- `generatePaymentLink(Installment $installment)`: posta em `https://sandbox.asaas.com/api/v3/payments` com access_token do tenant
- Atualiza `asaas_payment_id` + `asaas_payment_link` no Installment
- Converte valores de centavos para reais na chamada

**Webhook:** `AsaasWebhookController.php`
- Endpoint: `POST /webhooks/asaas` (CSRF disabled)
- Eventos tratados:
  - `PAYMENT_RECEIVED` / `PAYMENT_CONFIRMED` com `externalReference` → settle Installment (muda status para Paid, preenche `paid_at`)
  - `PAYMENT_RECEIVED` com `subscription` → `handleSubscriptionPayment($id, true)` → ativa subscription + tenant
  - `PAYMENT_OVERDUE` com `subscription` → `handleSubscriptionPayment($id, false)` → suspende subscription + tenant

**Testes:** `AsaasIntegrationTest.php`

#### Task 5.2.2 — Automated NF-e/NFS-e Invoice Issuance (US-6.4) ⚠️ PENDING

**Migrations existentes:**
- `2026_05_24_002124_create_invoice_statuses_table.php`
- `2026_05_24_002124_z_create_invoices_table.php`: id, tenant_id, sale_id (FK), invoice_number, serie, nfe_xml_path, pdf_path, invoice_status_id, issued_at

**⚠️ PENDENTE:** Integração real com SEFAZ. Service `InvoiceService.php` existe mas não contém lógica de emissão NF-e real.

**Testes:** `InvoiceIssuanceTest.php` — verifica trigger on payment confirmation (provavelmente mock).

#### Task 5.2.3 — Payment-Triggered Employee Commissions (US-6.6) ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_24_002125_create_commission_statuses_table.php`: Pending (#FCD34D), Available (#10B981), Paid (#6B7280)
- `2026_05_24_002125_z_create_commissions_table.php`: id, tenant_id, user_id (FK), sale_id (FK), status_id (FK), amount (integer — centavos), percentage (integer — basis points), paid_at

**Model:** `Commission` — fillable: tenant_id, user_id, sale_id, status_id, amount, percentage; `BelongsToTenant`; casts: paid_at=datetime; `user()` BelongsTo, `sale()` BelongsTo

**Trigger automático:** `Sale::booted()` — ao criar Sale com `user_id`, cria `Commission` de 5% (500 basis points = 5%) com status Pending.

**Mudança de status:** quando `Installment` recebe `PAYMENT_RECEIVED` via webhook Asaas → seu status muda para Paid. Lógica para transição de Pending → Available for Pay está **implícita** — verificar se Observer/Listener faz essa transição.

**Testes:** `EmployeeCommissionsTest.php`

---

### Phase 6.1 — Syncs & Platform Billing

#### Task 6.1.1 — Google Calendar Bidirectional Sync (US-7.1) ✅ IMPLEMENTADO

**Migrations:**
- `2026_05_24_003703_create_calendar_event_types_table.php`: id, tenant_id, name, color
- `2026_05_24_003703_create_calendar_events_table.php`: id, tenant_id, user_id (FK nullable), calendar_event_type_id (FK nullable), google_event_id (nullable), title, description, start_at, end_at, all_day (boolean)

**Models:**
- `CalendarEvent` — fillable: tenant_id, user_id, calendar_event_type_id, google_event_id, title, description, start_at, end_at, all_day; `BelongsToTenant`; casts: all_day=boolean, start_at/end_at=datetime; `user()` BelongsTo, `eventType()` BelongsTo

**Service:** `GoogleCalendarService.php` — OAuth + sync bidirecional (código não inspecionado em detalhe)

**Webhook:** `POST /webhooks/google-calendar` — GoogleCalendarWebhookController

**Testes:** `GoogleCalendarSyncTest.php`

#### Task 6.1.2 — Tenant Subscription & Billing Control (Asaas) (US-7.3) ✅ IMPLEMENTADO

**Trigger:** `AsaasWebhookController::handleSubscriptionPayment()` — quando recebe `PAYMENT_RECEIVED` ou `PAYMENT_OVERDUE` com subscription:
- Ativação: `SubscriptionStatus::Active` + `TenantStatus::Active`
- Suspensão: `SubscriptionStatus::Overdue` + `TenantStatus::Suspended`

**Testes:** `TenantBillingControlTest.php` — criação de subscription, webhook overdue suspende, webhook payment reativa.

#### Task 6.1.3 — Super Admin Platform Dashboard (US-7.2) ✅ IMPLEMENTADO

**Controller:** `SuperAdminDashboardController` (em `App\Http\Controllers\Central/`)
- `index()`: métricas de MRR, total active tenants, churn rate
- `suspendTenant()`: POST — muda status do tenant para Suspended
- `activateTenant()`: POST — muda status do tenant para Active

**Rotas (domínio central, auth required):**
- `GET /admin/dashboard`
- `POST /admin/tenants/{tenant}/suspend`
- `POST /admin/tenants/{tenant}/activate`

**Testes:** `SuperAdminDashboardTest.php`

---

### Phase 6.2 — Custom Dashboards & Alerts

#### Task 6.2.1 — Customizable Dashboard Widgets (US-2.1) ✅ IMPLEMENTADO

**Migration:** `2026_05_24_003815_add_google_and_settings_to_users_table.php` adiciona à `users`:
- `google_token` (nullable)
- `google_refresh_token` (nullable)
- `google_token_expires_at` (nullable)
- `dashboard_widgets` (JSON, nullable)

**Controller:** `DashboardSettingsController`
- `saveWidgets()`: valida JSON de widgets e salva no campo `dashboard_widgets` do user autenticado

**Testes:** `DashboardWidgetsTest.php`

#### Task 6.2.2 — WhatsApp Conversation Inactivity Alert Widget (US-2.2) ⚠️ PENDING

**Estrutura existe ✅:**
- `conversations`: id, tenant_id, contact_name, contact_phone, last_client_message_at, last_message_at, is_answered
- `messages`: id, tenant_id, conversation_id, body, is_from_client
- `Conversation::scopeInactive()`: `where('is_answered', false)->where('last_client_message_at', '<=', now()->subHours(2))` ✅

**⚠️ PENDENTE:** Livewire component para o widget de dashboard que:
1. Usa `Conversation::inactive()` para contar conversas sem resposta há > 2h
2. Expõe `inactiveCount` + `inactiveConversations`
3. Link para `/crm?filter=inactive`

**⚠️ PENDENTE:** View/blade do widget no dashboard

**Testes:** `WhatsappInactivityAlertTest.php` (provavelmente já existe e testa a query scope)

---

## Padrões de Código (GEMINI.md)

- PHP 8 constructor property promotion
- Return types e param types explícitos
- Curly braces sempre (mesmo em single-line)
- TitleCase para Enum keys
- PHPDoc em vez de comentários inline
- Usar `php artisan make:` para tudo
- Testes Pest: `php artisan make:test --pest`
- Pint após modificar PHP: `vendor/bin/pint --dirty --format agent`
- PHPStan + Rector antes de finalizar

---

## Estrutura de Diretórios do Projeto

```
marc0/
├── app/
│   ├── Http/
│   │   ├── Middleware/TenantMiddleware.php
│   │   └── Controllers/
│   │       ├── Auth/MagicLinkLoginController.php
│   │       ├── Central/SuperAdminDashboardController.php
│   │       ├── Tenant/SaleController.php
│   │       ├── AsaasWebhookController.php
│   │       ├── GoogleCalendarWebhookController.php
│   │       ├── Webhooks/WhatsAppWebhookController.php
│   │       └── DashboardSettingsController.php
│   ├── Models/
│   │   ├── Tenant.php, User.php, Client.php, Project.php
│   │   ├── Traits/BelongsToTenant.php
│   │   └── Scopes/TenantScope.php
│   ├── Livewire/
│   │   ├── Auth/MagicLinkRequest.php, TwoFactorLogin.php, TenantRegistration.php
│   │   ├── Clients/ClientsCrud.php
│   │   ├── Crm/
│   │   ├── Employees/EmployeeCrud.php
│   │   ├── Environments/EnvironmentsCrud.php
│   │   ├── MeasurementUnits/MeasurementUnitsCrud.php
│   │   ├── Products/ProductsCrud.php
│   │   ├── Projects/
│   │   ├── Suppliers/SuppliersCrud.php
│   │   └── Components/OnboardingTour.php
│   └── Services/
│       ├── AsaasService.php
│       ├── GoogleCalendarService.php
│       ├── InvoiceService.php
│       └── TwoFactorService.php
├── database/
│   ├── migrations/  (~40 migrations)
│   └── seeders/DatabaseSeeder.php, KanbanStageSeeder.php,
│                 ServiceOrderLookupSeeder.php, TenancyLookupSeeder.php
├── routes/web.php
├── tests/Feature/  (30 testes)
└── docs/
```

---

## Status Consolidado de Implementação

| Fase | Task | Status | Observação |
|------|------|--------|------------|
| 1.1.1 | Tenancy Schema + Seeders | ✅ IMPLEMENTADO | Migration + Seeder completos |
| 1.1.2 | Tenant Isolation + Subdomain | ✅ IMPLEMENTADO | Middleware + Scope + Trait completos |
| 1.2.1 | Pre-Registration + Checkout | ✅ IMPLEMENTADO | Livewire + Controller completos |
| 1.2.2 | Magic Link Login | ✅ IMPLEMENTADO | Full flow implementado |
| 1.2.3 | Two-Factor Authentication | ✅ IMPLEMENTADO | TOTP manual + service completo |
| 1.2.4 | Role-Based ACL | ✅ IMPLEMENTADO | Spatie com team isolation |
| 1.2.5 | Onboarding Tour | ✅ IMPLEMENTADO | Livewire component completo |
| 2.1.1 | Environments CRUD | ✅ IMPLEMENTADO | SoftDelete, EnvironmentsManager |
| 2.1.2 | Measurement Units CRUD | ✅ IMPLEMENTADO | SoftDelete, MeasurementUnitsManager |
| 2.1.3 | Supplier CRUD | ✅ IMPLEMENTADO | SoftDelete + pivot address |
| 2.1.4 | Employee CRUD | ✅ IMPLEMENTADO | SoftDelete + user link, salary em centavos |
| 2.2.1 | Clients + Multi-Address | ✅ IMPLEMENTADO | Pivot addresses_clients, ClientsManager |
| 2.2.2 | CRM Kanban + WhatsApp Webhook | ✅ IMPLEMENTADO | CrmKanban + WhatsAppWebhookController |
| 3.1.1 | Product Catalog | ✅ IMPLEMENTADO | Unique composite key, ProductsManager |
| 3.1.2 | Stock Movements Ledger | ✅ IMPLEMENTADO | Migration, Model, StockMovementType, Service, Seeder, Factory, Testes |
| 3.1.3 | Scrap/Offcut Tracking | ✅ IMPLEMENTADO | Migration, Model, ScrapStatus, ScrapsManager Livewire + Blade, Seeder, Factory, Testes |
| 3.2.1 | NFe XML Import + De-Para | ✅ IMPLEMENTADO | NFeXmlParserService, NFeImportManager Livewire + Blade, Testes, De-Para via supplier_reference JSON |
| 4.1.1 | Project Versioning | ✅ IMPLEMENTADO | v1/v2/v3 + ProjectVersion::approve() centralizado |
| 4.1.2 | Kanban Pipeline | ✅ IMPLEMENTADO | KanbanBoard com modal de confirmação |
| 4.1.3 | Service Order Generation | ✅ IMPLEMENTADO | Trigger via ProjectVersion::approve() |
| 4.2.1 | Dual-Perspective Sales | ✅ IMPLEMENTADO | SaleController: invoice + manifest |
| 5.1.1 | Accounts Payable/Receivable | ✅ IMPLEMENTADO | Full CRUD + AsaasService |
| 5.1.2 | Immutable Financial Logs | ✅ IMPLEMENTADO | Testado — proteção real não verificada |
| 5.1.3 | Check Tracking | ✅ IMPLEMENTADO | CheckHistory completo |
| 5.2.1 | Asaas Integration | ✅ IMPLEMENTADO | Webhook handler com subscription + installment |
| 5.2.2 | NF-e Invoice Issuance | ✅ IMPLEMENTADO | SefazNFeService, SefazConfig, SefazNfeProtocol, InvoiceStatusSeeder — API SOAP 4.00 completa |
| 5.2.3 | Employee Commissions | ✅ IMPLEMENTADO | Sale::booted() auto-cria 5% commission |
| 6.1.1 | Google Calendar Sync | ✅ IMPLEMENTADO | Bidirecional via GoogleCalendarService |
| 6.1.2 | Billing Control (Asaas) | ✅ IMPLEMENTADO | Suspend/reactivate via webhook |
| 6.1.3 | Super Admin Dashboard | ✅ IMPLEMENTADO | MRR metrics, suspend/activate actions |
| 6.2.1 | Dashboard Widgets | ✅ IMPLEMENTADO | dashboard_widgets JSON no User |
| 6.2.2 | WhatsApp Inactivity Alert | ✅ IMPLEMENTADO | InactivityAlert Livewire widget + conversation.client() + migration |

---

## Como Navegar o Projeto

1. **Schema DB** → `docs/database-schema.md` para entender relações e colunas
2. **Fases** → `docs/project-phases.md` para saber o que deve ser construído
3. **Models** → `app/Models/*.php` para ver a estrutura de dados
4. **Migrations** → `database/migrations/` para o estado atual do banco
5. **Livewire** → `app/Livewire/<Modulo>/` para as páginas interativas
6. **Routes** → `routes/web.php` para URLs e middleware
7. **Testes** → `tests/Feature/` para entender comportamento esperado

---

## Pendências Técnicas Identificadas

1. **Stock Movements** (US-4.2) — migration/model `StockMovement` não existem
2. **Scraps** (US-4.3) — tabelas `scraps`/`scrap_statuses` não existem
3. **NFe XML Import** (US-4.4) — sistema de parsing e De-Para não existe
4. **NF-e Issuance** (US-6.4) — `InvoiceService` existe mas não tem integração SEFAZ real
5. **WhatsApp Inactivity Widget** (US-2.2) — tabelas existem, lógica de contagem não
6. **Tests rodam com SQLite in-memory** — `.env.testing` deve ter `DB_CONNECTION=sqlite` para os testes (erro atual: `could not find driver pgsql` quando postgres não está acessível)

---

## Próximos Passos

1. **Preencher pendências das fases 3-6** (stock movements, scraps, NFe import, inactivity widget)
2. **Verificar immutabilidade real** dos financial logs (proibir update/delete after settled no model/observer)
3. **Configurar `.env.testing`** com SQLite para testes rodarem localmente
4. **Implementar features de UI** (views Blade completas para cada módulo)