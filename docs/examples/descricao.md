# Descrição do Projeto - Marc0

## Visão Geral
**Marc0** é uma plataforma ERP/SaaS white-label especializada, desenvolvida especificamente para as indústrias de marcenarias e marmorarias. Ela fornece uma solução de gestão de ponta a ponta que cobre todo o ciclo de vida do negócio: desde a aquisição inicial de leads (CRM) e iterações de design do projeto até a produção, controle de estoque e liquidação financeira.

O sistema tem como objetivo resolver a complexidade da fabricação sob medida, oferecendo um versionamento robusto de projetos via Kanban, gerenciamento de estoque preciso (incluindo retalhos/sobras de materiais) e um módulo financeiro simplificado adaptado para operações industriais de pequeno porte.

## Conceitos-Chave
- **SaaS White-label Multi-tenant:** Construído para suportar múltiplas organizações com provisionamento automatizado de inquilinos (tenants) e personalização de marca.
- **Kanban de Projetos Versionados:** Um fluxo de trabalho especializado que permite múltiplas versões de design (v1, v2, v3) para um único cliente, gerenciado através de etapas visuais: *Medição ➡️ Design ➡️ Apresentação ➡️ Revisão ➡️ Aprovado*.
- **Gestão Inteligente de Estoque e Retalhos:** Rastreamento de inventário em tempo real que diferencia matérias-primas de retalhos (sobras) utilizáveis, contando com atualizações automatizadas de custos via importação de NFe (XML).
- **Vendas com Perspectiva Dupla:** Visões de faturamento segregadas — Manifestos Internos detalhados (lista de materiais/custos) versus Faturas de Clientes limpas e de alto nível.
- **Logs Financeiros Imutáveis:** Um princípio contábil central que garante que todas as movimentações de estoque e transações financeiras sejam registradas como logs imutáveis para auditoria e relatórios precisos de DRE (Demonstrativo de Resultados do Exercício).

## Stack Tecnológico
- **Linguagem:** PHP 8.5+ (utilizando os recursos mais recentes de desempenho e segurança de tipagem).
- **Framework:** Laravel 13 (aproveitando recursos avançados do Eloquent e integração moderna com Vite/Livewire).
- **Especificação de API:** OpenApi / Swagger (para endpoints RESTful padronizados e autodocumentados).
- **Testes:** Pest 4 (garantindo alta cobertura de código com uma suíte de testes moderna e expressiva).
- **Qualidade de Código:** Rector, Pint e PHPStan (garantindo a qualidade e padronização do código de forma moderna)
- **Autorização:** Laravel Spatie para controle ACL (garantindo a granularidade dos acessos)
- **Observabilidade:** Grafana & Prometheus (para monitoramento de integridade e desempenho da aplicação em tempo real).

## Principais Fluxos de Trabalho
1. **Aquisição e Onboarding:**
    - Captura de leads via Landing Page ➡️ Criação automática do Tenant ➡️ Autenticação sem senha (Magic Link) ➡️ Tour Guiado.
2. **O Ciclo "Lead-para-Projeto":**
    - Integração de CRM com WhatsApp ➡️ Qualificação do Lead ➡️ Definição de Cômodo/Ambiente ➡️ Design e Versionamento do Projeto no Kanban.
3. **Suprimentos e Estoque:**
    - Importação de XML de NFe ➡️ Alimentação automatizada do estoque ➡️ Atualização automática de Preços de Compra ➡️ Geração de Contas a Pagar.
4. **Execução e Entrega:**
    - Aprovação do Projeto ➡️ Baixa Automática de Estoque ➡️ Geração de Ordem de Serviço (OS) ➡️ Agendamento de Instalação (Sincronização com Google Calendar).
5. **Ciclo de Vida Financeiro:**
    - Fechamento da Venda ➡️ Geração de Parcelas (Boleto/Link) ➡️ Conciliação Bancária ➡️ Cálculo de Comissões ➡️ Análise de DRE (P&L).