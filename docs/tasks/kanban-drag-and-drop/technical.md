# Documentação Técnica: Drag and Drop Kanban

## Resumo
Este documento descreve a implementação técnica da funcionalidade de Drag and Drop para reordenação de projetos no Kanban.

## Introdução
Para melhorar a usabilidade e fluxo, o Kanban agora suporta mover "cards" através de drag and drop. A funcionalidade atende a movimentação entre as colunas e o reordenamento de cartões na mesma coluna.

## Descrição da Tarefa
A tarefa exigia a adição do comportamento "Arrastar e Soltar" em `resources/views/livewire/projects/kanban-board.blade.php`.
1. **Frontend**: Foi embutido o script do Sortable.js e um componente customizado Alpine.js `x-data` foi criado na renderização das colunas (KanbanStage). Este componente captura a ordem dos elementos HTML após a ação terminar (`onEnd` event) e repassa os Ids ordenados ao backend pelo Livewire (`$wire.updateProjectOrder()`).
2. **Backend**: 
    - Uma migration foi criada para adicionar a coluna `order` na tabela `projects`.
    - No arquivo `KanbanBoard.php` o método `updateProjectOrder` foi construído, contendo a lógica para mover o ticket de Stage (inclusive lidando com as validações de Aprovação já existentes) e iterando o array para atualizar o valor de `order` de cada ticket envolvido na alteração.
    - O método `render()` foi atualizado adicionando a ordenação `.orderBy('order')` na consulta dos Projetos.

## Exemplos de Uso
Arrastando um card no frontend enviaremos um array `['1', '3', '2']` para o backend, em que `1`, `3` e `2` são as chaves primárias dos Projetos. O `updateProjectOrder` realiza um loop simples atualizando seu respectivo `order` com base no índice.

## Referências
- [SortableJS API Documentation](https://github.com/SortableJS/Sortable)
- [Livewire 3 Alpine Integration](https://livewire.laravel.com/docs/alpine)
