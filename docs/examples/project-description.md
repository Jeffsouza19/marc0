# Histórias de Usuário - Marc0 ERP

## Visão Geral

Este documento contém as histórias de usuário para o **Marc0**, uma plataforma ERP/SaaS white-label especializada e desenvolvida especificamente para as indústrias de marcenarias e marmorarias. O sistema abrange todo o ciclo de vida do negócio, desde a aquisição de leads e integração de CRM via WhatsApp até o versionamento de projetos de design (Kanban), gestão de estoque/retalhos e execução financeira.

**Tipos de Usuário:**
- **Visitante** - Um proprietário de negócio não autenticado navegando na landing page de vendas.
- **Super Administrador (Dono da Plataforma)** - Administrador do sistema que gerencia a plataforma SaaS, planos de assinatura e os tenants (locatários).
- **Dono do Tenant (Administrador do Negócio)** - O proprietário de uma marcenaria ou marmoraria específica que gerencia sua própria instância, faturamento, funcionários e configurações.
- **Funcionário (Equipe)** - Trabalhadores (projetistas, vendedores, gerentes de estoque, montadores em campo) com funções específicas no sistema.
- **Cliente (Consumidor Final)** - O cliente que compra os móveis sob medida ou peças em mármore (interage com faturamento, links de pagamento e notas fiscais).

---

## 1. Onboarding, Autenticação e Autorização

### US-1.1: Pré-Registro e Provisionamento do Tenant
**Como um(a)** Visitante  
**Eu quero** me cadastrar na plataforma através da landing page  
**Para que** eu possa provisionar instantaneamente um espaço de trabalho para minha empresa e começar a usar o sistema

**Critérios de Aceite:**
- [ ] A landing page de vendas coleta: Nome, Telefone, CPF/CNPJ, E-mail e Slug da Empresa.
- [ ] O sistema valida se o Slug da Empresa é único (para roteamento do subdomínio do tenant).
- [ ] O usuário é redirecionado para uma página de checkout (configuração de pagamento/período de teste).
- [ ] Após a aprovação do checkout, um novo banco de dados/espaço de trabalho do tenant é provisionado automaticamente.
- [ ] Um e-mail de boas-vindas é enviado ao dono do tenant com instruções de login para o primeiro acesso.

**Resultado Esperado:** A conta e o banco de dados do tenant são criados com sucesso, e o proprietário é guiado para começar a usar o sistema.

---

### US-1.2: Login sem Senha (Magic Link)
**Como um(a)** Usuário (Dono do Tenant ou Funcionário)  
**Eu quero** fazer login usando um link mágico (magic link) enviado para o meu e-mail  
**Para que** eu possa me autenticar de forma rápida e segura sem precisar lembrar de uma senha

**Critérios de Aceite:**
- [ ] A tela de login fornece um campo "Apenas E-mail" para autenticação via Magic Link.
- [ ] O sistema valida se o e-mail pertence a um usuário ativo de um tenant.
- [ ] Um link seguro, de uso único e com tempo limitado (válido por 15 minutos) é gerado e enviado por e-mail.
- [ ] Clicar no link mágico autentica a sessão do usuário e o redireciona diretamente para o dashboard do tenant.
- [ ] O login padrão com senha e a recuperação de senha são mantidos como opções alternativas.

**Resultado Esperado:** O usuário é autenticado com sucesso por meio de um link seguro enviado para sua caixa de entrada.

---

### US-1.3: Autenticação de Dois Fatores (2FA)
**Como um(a)** Usuário  
**Eu quero** ativar a Autenticação de Dois Fatores (2FA)  
**Para que** os registros da minha empresa e dados financeiros fiquem altamente seguros

**Critérios de Aceite:**
- [ ] O usuário pode ativar/desativar o 2FA nas configurações do perfil da sua conta.
- [ ] O sistema exibe um código QR TOTP padrão para aplicativos autenticadores (ex: Google Authenticator, Authy).
- [ ] O usuário deve verificar o código antes que o 2FA seja ativado com sucesso.
- [ ] Quando o 2FA está ativo, o login padrão solicita que o usuário insira um código TOTP de 6 dígitos após a autenticação principal.

**Resultado Esperado:** A conta do usuário fica protegida por uma camada adicional de verificação.

---

### US-1.4: Configuração de Controle de Acesso Baseado em Funções (ACL)
**Como um(a)** Dono do Tenant  
**Eu quero** configurar grupos de permissão de acesso personalizados usando o Spatie ACL  
**Para que** eu possa delegar tarefas operacionais sem expor dados financeiros sensíveis

**Critérios de Aceite:**
- [ ] A página de gerenciamento de grupos exibe todas as permissões definidas pelo Spatie.
- [ ] O dono pode criar um grupo de permissões personalizado (ex: "Projetistas", "Montadores") e marcar/desmarcar recursos específicos do sistema.
- [ ] A interface de vinculação de usuários permite atribuir um ou vários funcionários a esses grupos de permissões.
- [ ] Todas as requisições de API e acesso a páginas aplicam os limites de permissão instantaneamente.

**Resultado Esperado:** O acesso dos funcionários ao sistema é estritamente governado por suas funções e permissões atribuídas.

---

### US-1.5: Tour Guiado de Onboarding
**Como um(a)** Novo Dono de Tenant  
**Eu quero** ver um tour guiado do aplicativo no meu primeiro acesso  
**Para que** eu possa aprender rapidamente como usar os principais recursos do sistema

**Critérios de Aceite:**
- [ ] O tour é acionado automaticamente no primeiro login de um Dono de Tenant recém-registrado.
- [ ] Destaca e explica 4 polos principais: Dashboard, Funil visual de CRM, Cadastro de Produtos e Kanban de Projetos.
- [ ] Um botão visível de "Pular Onboarding" está disponível em qualquer etapa.
- [ ] Uma flag no banco de dados marca a conclusão do onboarding para que não reapareça em logins subsequentes.

**Resultado Esperado:** O Dono do Tenant recebe um guia interativo sobre o layout do software em seu primeiro login.

---

## 2. Dashboard Principal e Métricas

### US-2.1: Widgets Personalizáveis do Dashboard
**Como um(a)** Usuário  
**Eu quero** selecionar e organizar até 6 widgets no meu dashboard  
**Para que** eu possa ver as métricas que mais importam para a minha função específica

**Critérios de Aceite:**
- [ ] O dashboard exibe até 6 espaços para widgets.
- [ ] A galeria de seleção de widgets inclui:
  - **Operacional:** Total de produtos, Total de clientes.
  - **Vendas/Projetos:** Volume de vendas, contagem de projetos pendentes/em andamento/finalizados.
  - **Financeiro:** Saldo mensal, Saldo anual, Contas a Receber, Contas a Pagar, Resumo de Fluxo de Caixa.
  - **WhatsApp:** Taxa de conversas não finalizadas.
- [ ] A configuração dos widgets é salva no perfil de configurações do usuário no banco de dados.

**Resultado Esperado:** O usuário recebe um dashboard de resumo personalizado e específico para sua função.

---

### US-2.2: Alerta de Inatividade de Conversa no WhatsApp
**Como um(a)** Gerente de Vendas / Funcionário  
**Eu quero** ver alertas em tempo real para conversas que estão aguardando contato com o cliente  
**Para que** eu não perca oportunidades de vendas devido à falta de acompanhamento oportuno

**Critérios de Aceite:**
- [ ] Um widget do dashboard exibe um contador de "Conversas Não Finalizadas/Inativas".
- [ ] Uma conversa ativa é marcada como "Não Finalizada" se a mensagem de um cliente ficar sem resposta por mais do que um tempo limite definido (ex: 2 horas).
- [ ] Clicar no widget redireciona o usuário para a aba de Chat com essas conversas específicas filtradas.

**Resultado Esperado:** A equipe pode identificar instantaneamente e dar seguimento aos chats de clientes que precisam de atenção.

---

## 3. Cadastros Principais (Dados Base)

### US-3.1: Funil de CRM de Clientes e Captura do WhatsApp
**Como um(a)** Funcionário de Vendas  
**Eu quero** gerenciar leads de clientes em um pipeline e capturar contatos recebidos via WhatsApp automaticamente  
**Para que** eu possa acompanhar os clientes em potencial desde a introdução até o fechamento do contrato

**Critérios de Aceite:**
- [ ] A página de detalhes do CRM armazena: Nome, Telefone, E-mail, CPF/CNPJ e Endereços (suporte a múltiplos endereços).
- [ ] O quadro visual de CRM exibe os leads em estágios (ex: Lead ➡️ Contatado ➡️ Orçado ➡️ Ganho/Perdido).
- [ ] O webhook de entrada do WhatsApp cria um registro de cliente na coluna "Lead" se o número de telefone não for encontrado.
- [ ] Os registros de clientes suportam SoftDelete (exclusão lógica) para proteger o histórico de projetos.

**Resultado Esperado:** Os leads são alimentados automaticamente no funil visual a partir do chat e podem ser gerenciados facilmente.

---

### US-3.2: Gestão de Fornecedores
**Como um(a)** Gerente da Loja  
**Eu quero** gerenciar uma lista de fornecedores de matéria-prima  
**Para que** eu possa atribuir produtos aos fornecedores e agilizar os registros de compras

**Critérios de Aceite:**
- [ ] O formulário de CRUD de fornecedores exige: Nome, Telefone e CPF/CNPJ.
- [ ] Campos opcionais: E-mail, Endereço (vinculado à tabela de endereços).
- [ ] SoftDelete ativado para registros de fornecedores.
- [ ] Os perfis de fornecedores se vinculam aos seus produtos registrados.

**Resultado Esperado:** A loja pode rastrear os contatos dos fornecedores e vinculá-los a ordens de compra/notas fiscais.

---

### US-3.3: Registro de Funcionários
**Como um(a)** Dono do Tenant  
**Eu quero** gerenciar os registros e dados operacionais dos meus funcionários  
**Para que** eu possa controlar o acesso de usuários, folha de pagamento e taxas de comissão

**Critérios de Aceite:**
- [ ] O formulário de CRUD coleta: Nome, Telefone, E-mail, CPF/CNPJ, Função/Cargo, Salário, Data de Admissão e Data de Demissão.
- [ ] SoftDelete ativado para registros de funcionários.
- [ ] O funcionário registrado pode ser associado a uma conta de login no sistema.

**Resultado Esperado:** O sistema mantém registros completos da força de trabalho da empresa.

---

### US-3.4: Definição de Ambientes (Cômodos)
**Como um(a)** Projetista  
**Eu quero** criar ambientes/cômodos personalizados  
**Para que** eu possa categorizar os desenhos dos projetos pela estrutura do cômodo (ex: Cozinha, Banheiro, Suíte)

**Critérios de Aceite:**
- [ ] O formulário de CRUD exige: Slug e Descrição (ex: "Cozinha", "Escritório").
- [ ] Os ambientes são selecionáveis no módulo construtor de projetos.
- [ ] SoftDelete implementado.

**Resultado Esperado:** Os projetos podem ser organizados de forma limpa pelo ambiente de destino.

---

### US-3.5: Gestão de Unidades de Medida Personalizadas
**Como um(a)** Gerente de Estoque  
**Eu quero** definir diferentes tipos de medida e armazenamento  
**Para que** eu possa rastrear materiais usando as unidades apropriadas (ex: chapas, quilogramas, metros quadrados)

**Critérios de Aceite:**
- [ ] O formulário de CRUD exige: Nome da Unidade (ex: "Chapa", "Metro Quadrado", "Quilo", "Caixa").
- [ ] As unidades criadas aparecem no menu suspenso de criação de produtos.
- [ ] SoftDelete implementado.

**Resultado Esperado:** Os produtos são medidos e deduzidos utilizando tipos de unidade precisos.

---

## 4. Gestão de Estoque e Produtos

### US-4.1: Registro no Catálogo de Produtos
**Como um(a)** Gerente de Estoque  
**Eu quero** registrar produtos com preços de compra e sugestão de preço de venda  
**Para que** as avaliações de custo do meu material sejam precisas e consistentes

**Critérios de Aceite:**
- [ ] O formulário de produto coleta: Slug (nome), Marca/Fabricante, Preço de Compra, Preço de Venda Sugerido, Unidade de Armazenamento/Medida e Fornecedor.
- [ ] A combinação de (Slug + Marca + Fornecedor) deve ser única.
- [ ] O sistema calcula automaticamente o custo total do item dinamicamente ou atualiza o registro.
- [ ] SoftDelete implementado.

**Resultado Esperado:** Os produtos são registrados corretamente sem duplicatas, mantendo os custos base atualizados.

---

### US-4.2: Movimentações de Estoque Imutáveis e Alertas
**Como um(a)** Gerente de Estoque  
**Eu quero** rastrear cada adição e subtração de estoque por meio de logs imutáveis  
**Para que** eu tenha uma trilha de auditoria confiável e seja notificado quando os níveis de estoque estiverem baixos

**Critérios de Aceite:**
- [ ] Os logs de movimentação de estoque armazenam: Tipo (Entrada/Saída), ID do Produto, Quantidade, Preço de Compra e Preço de Venda na data.
- [ ] Logs existentes não podem ser editados ou excluídos (livro-razão imutável). Os ajustes exigem a criação de uma entrada de log corretiva.
- [ ] Uma coluna consolidada no banco de dados rastreia o `valor_total` (Quantidade * Custo) para evitar cálculos pesados em tempo real.
- [ ] O sistema dispara uma notificação de alerta quando o estoque atual de um produto cai abaixo de seu limite mínimo.

**Resultado Esperado:** Registros de estoque inalteráveis em tempo real, com avisos automatizados de estoque baixo.

---

### US-4.3: Gestão de Retalhos Utilizáveis / Sobras
**Como um(a)** Funcionário de Produção  
**Eu quero** registrar materiais de sobra utilizáveis (retalhos) com suas dimensões  
**Para que** eu possa pesquisá-los e reutilizá-los em novos projetos em vez de cortar chapas novas

**Critérios de Aceite:**
- [ ] O formulário de retalhos coleta: Tipo de Material/Produto, Largura, Comprimento e Espessura.
- [ ] Os usuários podem navegar e filtrar os retalhos disponíveis durante a fase de estimativa do projeto.
- [ ] Aplicar um retalho a um projeto o marca como "Reservado", e aprovar o projeto o marca como "Consumido".

**Resultado Esperado:** O desperdício de material é minimizado através do rastreamento e reutilização de sobras.

---

### US-4.4: Importação Automatizada de XML de NF-e
**Como um(a)** Gerente da Loja / Contador  
**Eu quero** fazer upload do arquivo XML da NF-e de um fornecedor  
**Para que** os produtos, níveis de estoque e contas a pagar sejam atualizados automaticamente

**Critérios de Aceite:**
- [ ] O carregador de arquivos aceita arquivos `.xml` e valida a formatação padrão de NF-e.
- [ ] O sistema de mapeamento "De-Para" permite vincular os itens do XML a produtos existentes no banco de dados ou criar novos.
- [ ] As quantidades de estoque são atualizadas com as quantidades importadas e os preços de compra dos produtos são atualizados para refletir os novos custos da nota fiscal.
- [ ] Um lançamento de Contas a Pagar é gerado automaticamente com base no cronograma de faturamento (faturas) da nota fiscal.

**Resultado Esperado:** A entrada de dados financeiros e de estoque em massa é concluída em segundos por meio da leitura de notas fiscais de fornecedores.

---

## 5. Projetos e Kanban Visual

### US-5.1: Propostas de Projetos Versionadas
**Como um(a)** Projetista  
**Eu quero** criar múltiplas versões de design (v1, v2, v3) em uma única proposta de projeto  
**Para que** eu possa iterar sobre as solicitações do cliente e comparar listas de materiais sem poluir o CRM

**Critérios de Aceite:**
- [ ] Um Projeto pertence a um Cliente e contém: Ambiente, Valor Estimado, Prazo de Entrega (dias) e imagens de visualização.
- [ ] Os projetistas podem clonar a versão de um projeto existente para criar uma nova revisão (ex: Projeto A v1 ➡️ Projeto A v2).
- [ ] Cada versão mantém sua própria lista separada de produtos e quantidades.
- [ ] Apenas uma versão pode ser sinalizada como "Ativa" ou "Aprovada" para conversão em uma venda final.

**Resultado Esperado:** Os projetistas podem iterar nas propostas aos clientes enquanto preservam o histórico de desenhos.

---

### US-5.2: Pipeline de Projetos em Kanban Visual
**Como um(a)** Funcionário  
**Eu quero** gerenciar o status dos projetos em um quadro Kanban (arrastar e soltar)  
**Para que** toda a equipe tenha visibilidade do ciclo de vida de cada trabalho

**Critérios de Aceite:**
- [ ] O quadro possui 6 colunas estritas: *Medição ➡️ Desenho ➡️ Apresentação ➡️ Revisando ➡️ Aprovado ➡️ Cancelado*.
- [ ] Os usuários podem mover cartões de projetos entre colunas usando arrastar e soltar.
- [ ] Mover um projeto para a coluna "Aprovado" solicita automaticamente que o usuário finalize a venda e gere as parcelas.

**Resultado Esperado:** Gestão fácil e visual dos estágios do ciclo de vida do projeto.

---

### US-5.3: Vendas e Faturamento de Perspectiva Dupla
**Como um(a)** Representante de Vendas  
**Eu quero** gerar manifestos internos separados das faturas (orçamentos) voltadas para o cliente  
**Para que** os clientes recebam orçamentos limpos, enquanto a produção (fábrica) receba listas detalhadas de insumos

**Critérios de Aceite:**
- [ ] A aprovação de um projeto gera um registro de Venda.
- [ ] **Visão do Cliente (Orçamento/Fatura):** Exibe descrições limpas (ex: "Armários de Cozinha Sob Medida em MDF") e totais, ocultando chapas de madeira bruta, parafusos, ferragens e detalhes de preços.
- [ ] **Visão Interna (Manifesto de Produção):** Exibe a lista de materiais detalhada (BOM - ex: 5 chapas de MDF, 12 conjuntos de dobradiças, 100 parafusos) e custos associados para produção e dedução de estoque.

**Resultado Esperado:** Os cronogramas de produção internos permanecem altamente detalhados, enquanto o faturamento externo ao cliente é limpo e profissional.

---

### US-5.4: Geração de Ordem de Serviço (OS)
**Como um(a)** Gerente da Loja  
**Eu quero** gerar uma Ordem de Serviço (OS) quando um projeto for aprovado  
**Para que** eu possa despachar e agendar a equipe de montagem para o local da obra

**Critérios de Aceite:**
- [ ] Mover um cartão de projeto para "Aprovado" cria uma Ordem de Serviço de montagem/instalação.
- [ ] O gerente pode atribuir funcionários/montadores de campo específicos à OS.
- [ ] A página de detalhes da OS está vinculada à data do cronograma de instalação.

**Resultado Esperado:** As tarefas de montagem são criadas e atribuídas automaticamente assim que um projeto é fechado.

---

## 6. Ciclo de Vida Financeiro

### US-6.1: Gestão de Contas a Pagar e Receber
**Como um(a)** Gerente Financeiro  
**Eu quero** registrar e acompanhar contas a pagar e contas a receber  
**Para que** eu possa manter um saldo de fluxo de caixa saudável

**Critérios de Aceite:**
- [ ] **Contas a Pagar:** CRUD para rastreamento de despesas (custos operacionais, faturas de fornecedores, folha de pagamento).
- [ ] **Contas a Receber:** Rastreia os pagamentos recebidos de vendas e parcelas de clientes.
- [ ] O rastreador de parcelas registra: Data de Vencimento, Data de Pagamento, Valor Pago, Status (Pendente, Pago, Atrasado).
- [ ] Os dashboards de DRE e Fluxo de Caixa são atualizados instantaneamente quando as transações são liquidadas.

**Resultado Esperado:** Gestão financeira centralizada acompanhando todas as receitas e custos.

---

### US-6.2: Logs de Transações Financeiras Imutáveis
**Como um(a)** Dono / Auditor  
**Eu quero** evitar a modificação silenciosa de transações financeiras liquidadas  
**Para que** os relatórios contábeis (DRE) permaneçam totalmente auditáveis e à prova de adulteração

**Critérios de Aceite:**
- [ ] Uma vez que uma transação de fluxo de caixa, pagamento ou movimentação de estoque seja marcada como "Liquidada/Paga/Concluída", ela não pode ser editada ou excluída.
- [ ] Qualquer correção requer a criação de uma nova transação de "Estorno" ou "Ajuste", referenciando o ID original.

**Resultado Esperado:** Alta integridade financeira com uma trilha de auditoria inalterável.

---

### US-6.3: Integração com Gateway de Pagamento Asaas
**Como um(a)** Gerente Financeiro  
**Eu quero** integrar o sistema ao gateway bancário do Asaas  
**Para que** eu possa gerar automaticamente links de pagamento, códigos Pix e Boletos para os clientes

**Critérios de Aceite:**
- [ ] A página de configurações do tenant permite inserir as credenciais de integração da API do Asaas.
- [ ] O sistema gera automaticamente um link de pagamento exclusivo do Asaas (suportando Boleto, Pix e Cartão de Crédito) para cada parcela de venda.
- [ ] O status de pagamento do cliente é atualizado em tempo real no Marc0 por meio de notificações de webhook do Asaas.

**Resultado Esperado:** Os pagamentos dos clientes são automatizados e as faturas são sincronizadas com o status bancário.

---

### US-6.4: Emissão Automatizada de NF-e/NFS-e
**Como um(a)** Gerente Financeiro  
**Eu quero** emitir notas fiscais eletrônicas automatizadas (NF-e/NFS-e) com o logotipo da minha empresa  
**Para que** eu possa cumprir os regulamentos fiscais automaticamente após o pagamento do cliente

**Critérios de Aceite:**
- [ ] A página de configurações permite inserir credenciais de certificado e fazer upload de um logotipo da empresa.
- [ ] Definir uma parcela de venda como "Paga" aciona a emissão automática de uma nota fiscal.
- [ ] As notas fiscais apresentam o logotipo da empresa do tenant.
- [ ] A nota fiscal em PDF digital e os arquivos XML são enviados por e-mail ao cliente e armazenados no histórico de vendas.

**Resultado Esperado:** Conformidade fiscal perfeita e automatizada após a confirmação do pagamento.

---

### US-6.5: Registro de Rastreamento de Cheques
**Como um(a)** Dono do Tenant  
**Eu quero** rastrear cheques físicos recebidos de clientes  
**Para que** eu saiba sua origem, data de vencimento e para onde foram transferidos ou descontados

**Critérios de Aceite:**
- [ ] O registro armazena: Número do Cheque, Banco, Cliente de Origem, Valor, Data de Vencimento e Localização Atual (Em Mãos, Depositado, Transferido/Repassado para Fornecedor).
- [ ] O log de histórico rastreia cada mudança de mãos/localização do cheque.

**Resultado Esperado:** Rastreabilidade total de cheques em papel durante todo o seu ciclo de vida.

---

### US-6.6: Comissões de Funcionários Acionadas por Pagamento
**Como um(a)** Dono do Tenant  
**Eu quero** calcular e liberar comissões de vendas de funcionários somente após a parcela do cliente ser paga  
**Para que** eu não pague comissões sobre contas a receber inadimplentes (não pagas)

**Critérios de Aceite:**
- [ ] A configuração de vendas permite atribuir uma porcentagem de comissão (ex: 5% para o projetista, 2% para o vendedor) por negócio.
- [ ] O sistema registra a comissão em estado "Pendente" quando a venda é criada.
- [ ] O valor da comissão é atualizado para "Disponível para Pagamento" apenas quando o status da parcela correspondente do cliente mudar para "Paga".
- [ ] Os relatórios de comissões mostram as declarações de comissões pendentes vs. pagas por funcionário.

**Resultado Esperado:** Pagamentos de comissões sem risco, vinculados diretamente ao recebimento real do caixa.

---

## 7. Operações e Integrações

### US-7.1: Sincronização Bidirecional com Google Calendar
**Como um(a)** Membro da Equipe  
**Eu quero** sincronizar visitas, medições e datas de montagem com o Google Calendar  
**Para que** eu possa gerenciar minha agenda de trabalho dentro e fora do escritório em um único calendário

**Critérios de Aceite:**
- [ ] Os usuários podem conectar suas contas do Google Calendar em seus perfis.
- [ ] Criar um evento (ex: "Instalação Cozinha") no ERP o adiciona ao Google Calendar.
- [ ] Mover/reagendar o evento no Google Calendar atualiza a data/hora no banco de dados do ERP.

**Resultado Esperado:** Um calendário sincronizado mapeando visitas ao local, apresentações a clientes e datas de montagem.

---

### US-7.2: Dashboard da Plataforma para o Super Admin
**Como um(a)** Super Administrador  
**Eu quero** ver e gerenciar todos os tenants ativos, assinaturas e métricas da plataforma  
**Para que** eu possa administrar a plataforma SaaS de forma eficiente

**Critérios de Aceite:**
- [ ] Visualizar lista de todos os espaços de trabalho de tenants ativos/inativos.
- [ ] Capacidade de suspender/ativar um tenant (cortando o acesso ao espaço de trabalho imediatamente).
- [ ] O dashboard exibe as métricas de receita em toda a plataforma: Receita Recorrente Mensal (MRR), total de tenants ativos e taxa de churn (cancelamentos).

**Resultado Esperado:** Os proprietários da plataforma têm controle total sobre todos os tenants do SaaS e status de faturamento.

---

### US-7.3: Controle de Assinatura e Faturamento do Tenant (Asaas)
**Como um(a)** Super Admin / Plataforma SaaS  
**Eu quero** rastrear automaticamente os ciclos de cobrança de assinatura do tenant via webhook do Asaas e verificar o status do tenant  
**Para que** eu possa suspender espaços de trabalho de tenants com faturas não pagas e manter a receita recorrente do SaaS

**Critérios de Aceite:**
- [ ] Interface de criação de planos permitindo ao Super Admin configurar nomes de planos, preços, descrições e status.
- [ ] O registro do tenant gera automaticamente uma assinatura correspondente vinculada a um plano (com período de teste opcional).
- [ ] O manipulador de webhook captura eventos do Gateway do Asaas (ex: `PAYMENT_RECEIVED`, `PAYMENT_OVERDUE`, `PAYMENT_DELETED`).
- [ ] Suspensão automática do tenant quando um pagamento de assinatura recorrente está atrasado além do período de carência (ex: 5 dias), bloqueando os usuários do tenant de fazer login ou usar seu dashboard.
- [ ] Reativação automática do tenant assim que um webhook de confirmação de pagamento for recebido.

**Resultado Esperado:** Os status das assinaturas dos tenants são automatizados via Asaas, evitando o uso do sistema por contas inadimplentes.

---

## Apêndice: Status das Histórias de Usuário

| ID | História | Prioridade | Status |
|----|-------|----------|--------|
| US-1.1 | Pré-Registro e Provisionamento do Tenant | Alta | Pendente |
| US-1.2 | Login Magic Link | Alta | Pendente |
| US-1.3 | Autenticação de Dois Fatores (2FA) | Média | Pendente |
| US-1.4 | Configuração de Controle de Acesso Baseado em Funções (ACL) | Alta | Pendente |
| US-1.5 | Tour Guiado de Onboarding | Média | Pendente |
| US-2.1 | Widgets Personalizáveis do Dashboard | Média | Pendente |
| US-2.2 | Alerta de Inatividade de Conversa no WhatsApp | Alta | Pendente |
| US-3.1 | Funil de CRM de Clientes e Captura do WhatsApp | Alta | Pendente |
| US-3.2 | Gestão de Fornecedores | Média | Pendente |
| US-3.3 | Registro de Funcionários | Média | Pendente |
| US-3.4 | Definição de Ambientes (Cômodos) | Baixa | Pendente |
| US-3.5 | Gestão de Unidades de Medida Personalizadas | Baixa | Pendente |
| US-4.1 | Registro no Catálogo de Produtos | Alta | Pendente |
| US-4.2 | Movimentações de Estoque Imutáveis e Alertas | Alta | Pendente |
| US-4.3 | Gestão de Retalhos Utilizáveis / Sobras | Média | Pendente |
| US-4.4 | Importação Automatizada de XML de NF-e | Alta | Pendente |
| US-5.1 | Propostas de Projetos Versionadas | Alta | Pendente |
| US-5.2 | Pipeline de Projetos em Kanban Visual | Alta | Pendente |
| US-5.3 | Vendas e Faturamento de Perspectiva Dupla | Alta | Pendente |
| US-5.4 | Geração de Ordem de Serviço (OS) | Média | Pendente |
| US-6.1 | Gestão de Contas a Pagar e Receber | Alta | Pendente |
| US-6.2 | Logs de Transações Financeiras Imutáveis | Alta | Pendente |
| US-6.3 | Integração com Gateway de Pagamento Asaas | Alta | Pendente |
| US-6.4 | Emissão Automatizada de NF-e/NFS-e | Média | Pendente |
| US-6.5 | Registro de Rastreamento de Cheques | Baixa | Pendente |
| US-6.6 | Comissões de Funcionários Acionadas por Pagamento | Média | Pendente |
| US-7.1 | Sincronização Bidirecional com Google Calendar | Média | Pendente |
| US-7.2 | Dashboard da Plataforma para o Super Admin | Média | Pendente |
| US-7.3 | Controle de Assinatura e Faturamento do Tenant | Alta | Pendente |
