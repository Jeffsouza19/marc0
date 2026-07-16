# Documentação Profissional: Versionamento de Projetos no Kanban

## Resumo
Apresentação da nova funcionalidade de gerenciamento de versões e orçamentos dentro dos cartões do Kanban de projetos, permitindo a evolução de propostas, cópia de orçamentos anteriores e maior segurança na conversão para vendas.

## Introdução
Atendendo às necessidades de flexibilidade nas negociações de projetos, foi adicionado suporte nativo para multi-versionamento no Kanban. Agora, a equipe de projetos pode explorar múltiplas possibilidades com os clientes (versões), criar cópias de segurança (clones) antes de aplicar grandes mudanças e, no momento do aceite, definir de forma clara qual das versões originará a Venda (Sale).

## Descrição da Tarefa
- **Seletor de Versão**: Visualização fácil de todas as versões do projeto com troca instantânea de contexto dentro do modal.
- **Clonagem e Criação**: Botões de ação rápida para duplicar o estado atual do orçamento ou iniciar uma nova planilha limpa.
- **Aprovação Clara**: Substituição da escolha automática da versão durante a aprovação por um painel de seleção que permite ao gestor afirmar exatamente qual orçamento está sendo faturado.

## Exemplos de Uso
1. **Apresentando Opções**: O vendedor monta a "Versão 1" com acabamentos premium. Em seguida, clona a versão (criando a "V2") e substitui os itens por opções de melhor custo-benefício. Durante a reunião, ele pode facilmente alternar entre V1 e V2 no menu suspenso para mostrar ao cliente.
2. **Fechamento**: O cliente aprova a "V2". O vendedor arrasta o projeto para a coluna "Aprovado", o sistema abre uma janela de confirmação, e ele seleciona "V2". A Venda e a Ordem de Serviço são geradas imediatamente com base nos itens da V2.

## Referências
- Kanban de Projetos (Interface de Vendas)
- Modal de Detalhes do Projeto
- Pipeline de Aprovação e Geração de OS/Vendas
