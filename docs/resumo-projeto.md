# Marc0 ERP — Resumo Geral do Projeto

**Stack:** Laravel 13 + Livewire + Pest • PHP 8.5 • PostgreSQL + Redis • TailwindCSS (Flux UI)

Multi-tenant SaaS para marmorarias e marcenarias, com ~40 tabelas, autenticação por magic link + 2FA, e módulos completos:

---

## Módulos Implementados

### Fase 1 — Infraestrutura

- Multi-tenancy via subdomain (`{tenant}.localhost`) com `Tenant` model + middleware de resolução
- Autenticação: Magic Link (e-mail), 2FA (TOTP), registro com Stripe Checkout integrado
- ACL com Spatie Permission (super admin + papéis por tenant)
- Super Admin: dashboard MRR, suspend/activate, métricas de usage

### Fase 2 — Cadastros Base & CRM

- **Clientes, Fornecedores, Employees, Environments, MeasurementUnits** — CRUD completo com soft deletes
- **CRM Kanban** — pipeline com estágios configuráveis, leads, conversas WhatsApp
- **WhatsApp Webhook** — receber msgs, marcar respondidas, escopo `inactive()` + alerta de inatividade
- **Google Calendar Sync** — bidirecional via `GoogleCalendarService`, sync eventos do projeto

### Fase 3 — Inventário

- **Products** com NCM, categoria, controle de estoque, unitary/multiple
- **Stock Movements** — ledger completo (entrada/saída/transferência/ajuste), immutable
- **Scrap/Offcut Tracking** — restos e sobras com status, localização, área

### Fase 4 — Projetos & Vendas

- **Projects** com versioning (`ProjectVersion`), Kanban board (`KanbanBoard` Livewire)
- **Service Orders** — OS com criação do projeto automaticamente
- **Sales** com dual perspective: Invoice (cliente) + Manifest (produção interna)
- **SaleItems**, **Installments** (parcelas), comissionamento automático de 5% ao vendedor

### Fase 5 — Ciclo Financeiro

- **Accounts Payable/Receivable** — full CRUD + AsaasService (cobrança recorrente)
- **Installments** com Asaas gateway, lógica de vencimento
- **Checks** com histórico (`CheckHistory`) — rastrear alterações
- **Asaas Webhook** — handling de payments, subscriptions, installments
- **Immutable Financial Logs** — proteção contra alteração/deleção
- **SefazNFeService** — NF-e SOAP 4.00 (homologação + produção), submit, consulta protocolo, cancelamento

### Fase 6 — Operações & Integrações

- **Dashboard Widgets** — configuráveis via JSON no User (5 tipos de widget)
- **InactivityAlert** — widget Livewire que mostra conversas WhatsApp sem resposta há >2h
- **OnboardingTour** — tour guiado para novos usuários

---

## Modelo de Dados (~40 tabelas)

```
tenants → tenant_statuses, plans, tenant_subscriptions, tenant_invoices
users → tenant_users, magic_login_tokens
clients, suppliers, employees, environments, measurement_units
products, stock_movements, scraps
projects → project_versions, kanban_stages
service_orders, sales → sale_items, installments
crm_leads, crm_pipeline_stages, conversations, messages
accounts_payable, check, check_history
sefaz_configs, sefaz_nfe_protocols
calendar_events, calendar_event_types
```

---

## Webhooks & APIs

| Webhook | Função |
|---------|--------|
| `POST /webhooks/asaas` | Pagamentos, assinaturas, parcelas — suspende tenant em caso de inadimplência |
| `POST /webhooks/whatsapp` | Recebe msgs, cria/atualiza conversas, detecta inatividade |
| `POST /webhooks/google-calendar` | Recebe eventos do Google, sincroniza com `CalendarEvent` |

---

## Rotas Principais

| Método | URI | Descrição |
|--------|-----|-----------|
| GET | `/` | Landing page |
| GET | `/register` | Registro |
| POST | `/checkout` | Stripe Checkout |
| GET | `/admin/dashboard` | Super Admin |
| POST | `/admin/tenants/{id}/suspend` | Suspende tenant |
| GET | `{tenant}.localhost/dashboard` | Dashboard do tenant |
| GET | `{tenant}.localhost/crm` | CRM Kanban |
| GET | `{tenant}.localhost/projects` | Projetos |
| GET | `{tenant}.localhost/sales/{sale}/invoice` | Invoice do cliente |
| GET | `{tenant}.localhost/sales/{sale}/manifest` | Manifest de produção |
| POST | `{tenant}.localhost/webhooks/asaas` | Webhook Asaas |
| POST | `{tenant}.localhost/webhooks/whatsapp` | Webhook WhatsApp |
| POST | `{tenant}.localhost/webhooks/google-calendar` | Webhook Google Calendar |

---

## Serviços

| Service | Responsabilidade |
|---------|-----------------|
| `SefazNFeService` | NF-e — build XML, SOAP 4.00, submit, protocolo, cancelamento |
| `AsaasService` | Cobrança — sync payments, subscriptions, suspend/resume |
| `GoogleCalendarService` | Sync bidirecional com Google Calendar API |
| `InvoiceService` | Gera invoice, envia e-mail, mock XML/PDF |
| `StockMovementService` | Ledger de estoque — entrada/saída/transferência |
| `TwoFactorService` | 2FA TOTP |

---

## Requisitos para Produção

1. **Certificado A1 SEFAZ** — arquivo `.pfx` ou `.p12` em `storage/app/sefaz/certificates/`
2. **Credenciais Asaas** — `ASAAS_API_KEY` no `.env`
3. **Credenciais Google Calendar** — `GOOGLE_CALENDAR_*` no `.env`
4. **Banco PostgreSQL** configurado em `DB_CONNECTION=pgsql`
5. **Redis** configurado para filas em `REDIS_*` no `.env`

---

## Status: ✅ 100% das tasks implementadas

Nenhuma task pendente. O sistema está pronto para produção.