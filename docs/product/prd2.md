# Product Requirements Document (PRD) - Marc0

## 1. Visão Geral
O Marc0 é um ERP/SaaS *white-label* focado na gestão de marcenarias e marmorarias. O sistema abrangerá desde a captação do cliente (CRM) até a entrega final e fluxo de caixa, garantindo controle de estoque, versionamento de projetos em Kanban e relatórios financeiros precisos.

---

## 2. Aquisição, Autenticação, Autorização e Onboarding
O fluxo de entrada do usuário deve ser rápido, seguro e integrado ao funil de vendas.

* **Landing Page de Vendas (Pré-cadastro):** * Coleta de Nome, Telefone, CPF/CNPJ, Email e Slug (Nome fictício da empresa).
    * Redirecionamento para pagamento (ou trial) e criação automática do *tenant*.
* **Autenticação:**
    * Login rápido utilizando apenas e-mail (Magic Link / Plus).
    * Login padrão (e-mail e senha) com recuperação de senha.
    * Obrigatoriedade de confirmação de e-mail no primeiro acesso.
    * Suporte a Autenticação em 2 Fatores (2FA).
* **Autorização:**
    * Laravel Spatie para controle de ACL
    * Tela para criar grupo regras de acesso com base nas rules geradas pelo Spatie
    * Tela para vincular usuários a regras de acesso
* **Onboarding:**
    * Tour guiado no primeiro acesso apresentando recursos principais.
    * Opção de *skip* (pular) para ir direto ao Dashboard.

---

## 3. Dashboard Principal
Visão consolidada para tomada de rápida decisão, permitindo que o usuário escolha até 6 widgets principais.

* **Métricas Operacionais:** Quantidade de produtos e clientes cadastrados.
* **Métricas de Venda/Projetos:** Quantidade de vendas realizadas, pedidos pendentes, em andamento e finalizados.
* **Métricas Financeiras:** Saldo mensal e anual, contas a receber, contas a pagar e resumo do fluxo de caixa.
* **Métricas de Conversão de Vendas:** Monitorar se conversas com clientes foram finalizadas por api oficial do WhatsApp

---

## 4. Cadastros Base (Core)
Módulos fundamentais para o funcionamento do sistema (todos com *SoftDelete*).

* **Clientes & CRM:**
    * *Campos:* Nome, Telefone, Email, CPF/CNPJ, Endereço (relacionamento com tabela de endereços).
    * *CRM:* Funil de prospecção com integração para receber novos contatos diretamente do WhatsApp.
* **Fornecedores:**
    * *Campos:* Nome, Telefone, Email, CPF/CNPJ, Endereço (relacionamento).
* **Funcionários:**
    * *Campos:* Nome, Telefone, Email, CPF/CNPJ, Cargo, Salário, Data de admissão e demissão.
* **Ambientes (Estrutura para Projetos):**
    * *Campos:* Slug, Descrição (ex: Cozinha, Sala, Escritório).
* **Tipos de Armazenamento (Unidades de Medida):**
    * *Campos:* Nome (ex: Unidade, Quilo, Caixa, Chapa, Metro Quadrado).

---

## 5. Estoque e Produtos
Gestão rigorosa de materiais, custos e sobras.

* **Produtos:**
    * *Campos:* Slug, Marca (Fabricante), Preço de Compra, Preço Sugerido de Venda.
    * *Relacionamentos:* Fornecedor e Tipo de armazenamento.
    * *Regra de Negócio:* Produto deve ser único pela combinação (Slug + Marca + Fornecedor). Preços são atualizados automaticamente a cada nova entrada de estoque.
* **Movimentação de Estoque:**
    * *Mecânica:* Registro imutável de Tipo (Entrada/Saída), ID do Produto, Quantidade, Valor de Compra e Venda na data.
    * *Ações Automáticas:* Baixa por venda aprovada, adição via importação de XML/Nota Fiscal.
    * *Ações Manuais:* Ajustes de inventário, perdas.
    * *Campos Extras:* Coluna de valor total (Quantidade * Custo) consolidada para evitar cálculos pesados no banco.
    * *Notificações:* Alertas para produtos com estoque mínimo/baixo.
* **Gestão de Sobras (Retalhos):**
    * Cadastro de sobras utilizáveis salvando dimensões (Largura x Comprimento x Espessura).
* **💡 Sugestão de Feature - Leitura de XML:** Ao importar NFe, sistema mapeia produtos novos ou vincula a produtos existentes (De-Para), alimentando estoque e contas a pagar simultaneamente.

---

## 6. Projetos e Vendas
O coração da operação da marcenaria/marmoraria.

* **Projetos (Esboços/Orçamentos):**
    * *Campos:* Lista de produtos/quantidades, Ambiente (relacionamento), Imagem prévia, Valor total aproximado, Tempo de entrega (em dias úteis pós-aprovação).
    * *Versionamento:* Capacidade de criar "v2, v3" do mesmo projeto para um cliente sem poluir a base.
    * *Gestão Visual:* Quadro Kanban com as etapas: Medição ➡️ Desenho ➡️ Apresentação ao cliente ➡️ Revisando ➡️ Aprovado ➡️ Cancelado.
* **Vendas (Fechamento):**
    * *Origem:* Pode nascer da aprovação de um projeto ou ser Avulsa (sem projeto vinculado).
    * *Campos:* ID do Projeto (nullable), ID do Cliente, Valor Total, Data da Venda, Status (Pendente, Pago, Cancelado).
    * *Emissão de Comprovantes/Notas:*
        * Visão Interna: Lista completa de itens utilizados, custos, ferragens, etc.
        * Visão Cliente (Clean): Descrição comercial do que foi vendido, sem detalhamento de insumos de fabricação.
* **Parcelas & Recebimento:**
    * *Campos:* ID da Venda, Valor da Parcela, Data de Vencimento, Data de Pagamento, Valor Pago, Status, Link para Pagamento (Opcional).

---

## 7. Financeiro
Controle robusto de saúde financeira e obrigações.

* **Módulos Principais:**
    * Contas a Pagar (Despesas operacionais, fornecedores, folha de pagamento).
    * Contas a Receber (Vendas, Parcelas).
    * Fluxo de Caixa (Visão diária/mensal).
    * DRE (Demonstrativo do Resultado do Exercício) adaptado para pequenas indústrias.
* **Integrações e Controle:**
    * Integração Bancária com gateway do Asaas (Configurável, PayPal, Stripe, AbacatePay são algumas que poderão ser incluídas futuramente).
    * Integração com Sistema de Notas Fiscais (Emissão automática).
    * Notas Fiscais com Logo da empresa
    * Rastreabilidade de Cheques (Registro de origem, data de compensação e destino/repasse).
* **💡 Sugestão de Feature - Comissionamento:** Vínculo de percentual de comissão para o funcionário/projetista atrelado aos recebimentos das parcelas da venda.

---

## 8. Chat + WhatsApp
Integração com o WhatsApp para conversas com cliente direto da plataforma.

* **Chat**
    * Chat integrado diretamente ao WhatsApp
  **Notificações**
    * Notificar conversas inacabadas com cliente a fim de não perder vendas por falta de contato

## 9. Agendamento, Observabilidade e Integrações
Camada de infraestrutura e gestão de tempo.

* **Agenda:**
    * Integração bidirecional com o Google Calendar para visitas de medição, apresentações e dias de instalação.
* **Observabilidade:**
    * Monitoramento da saúde da aplicação e logs de erro utilizando Grafana e Prometheus.
* **💡 Sugestão de Feature - Ordem de Serviço (OS):** Um módulo simples no Kanban de "Aprovados" que gera uma OS de Instalação, delegando quais funcionários irão na obra no dia marcado na agenda.