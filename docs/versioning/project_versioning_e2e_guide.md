# Guia de Teste End-to-End: Versionamento de Projetos e Fluxo de Aprovação

## Objetivo
Verificar se o sistema de múltiplas versões de um projeto no Kanban funciona corretamente (criação, visualização, clonagem) e se, ao aprovar um projeto, é possível selecionar a versão desejada para gerar a venda correspondente.

## Passos para o Teste (E2E)

### Passo 1: Acessar e Abrir um Projeto
1. Acesse o sistema e navegue até a tela do **Kanban de Projetos**.
2. Clique no ícone/botão para abrir os detalhes de um projeto que esteja na fase inicial (ex: "Em Orçamento" ou "Draft").
3. Verifique se o título do modal apresenta um menu suspenso para selecionar versões, e se a "V1" é exibida por padrão.

### Passo 2: Testar Nova Versão Limpa
1. Clique no botão de **Nova Versão** (ícone de `+`) no topo do modal.
2. Verifique se o menu suspenso muda automaticamente para "V2" e se a lista de itens aparece zerada/vazia.
3. Adicione pelo menos um item diferente na "V2".

### Passo 3: Testar Clonagem de Versão
1. Ainda visualizando a "V2", clique no botão de **Clonar Versão** (ícone de `copy`) no topo do modal.
2. Verifique se o menu suspenso altera para "V2 (Clone)" ou "V3", e se os mesmos itens da "V2" já estão presentes nessa nova tela.
3. Edite a quantidade de um dos itens para certificar-se de que o total foi alterado com sucesso.
4. Feche o modal de detalhes do projeto.

### Passo 4: Fluxo de Aprovação e Seleção de Versão
1. No painel Kanban, clique e arraste o card deste mesmo projeto para a coluna de **Aprovados**.
2. Aguarde o modal de "Confirmar Aprovação" aparecer na tela.
3. Verifique se no modal existe o campo **"Selecione a Versão para Aprovar"**.
4. Abra o seletor de versão e escolha uma versão específica (ex: a "V2" que você criou no passo 2).
5. Clique no botão **Aprovar e Finalizar Venda**.

### Passo 5: Verificação Pós-Aprovação
1. O sistema deve fechar o modal e redirecionar para a tela de finalização de venda.
2. Confirme se os produtos listados e o "Valor Total" batem perfeitamente com os itens e os valores da versão que você selecionou no momento da aprovação.
3. Volte ao Kanban e verifique se o card do projeto encontra-se na coluna "Aprovado".

## Resultado Esperado
Nenhum erro na tela, transição suave entre o estado de versões, persistência correta dos itens em cada versão e vínculo correto entre a Venda (Sale) gerada e a versão que o usuário ativamente selecionou no momento de aprovação.
