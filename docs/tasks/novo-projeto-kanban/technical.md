# Documentação Técnica: Criação de Novo Projeto no Kanban

## Resumo
Este documento descreve a implementação técnica da funcionalidade "Novo Projeto" no quadro Kanban do sistema.

## Introdução
A funcionalidade permite a criação rápida de projetos diretamente pela interface do Kanban de Projetos (KanbanBoard), otimizando o fluxo de trabalho do usuário.

## Descrição da Tarefa
A tarefa exigia a criação de uma funcionalidade para criar novos projetos em `resources/views/livewire/projects/kanban-board.blade.php`.
Foram feitas as seguintes alterações:
1. **Frontend (`kanban-board.blade.php`)**: Adicionado o gatilho (`wire:click="$set('showCreateModal', true)"`) no botão de Novo Projeto e a marcação de um `flux:modal` contendo o formulário de criação com validação do Livewire.
2. **Backend (`app/Livewire/Projects/KanbanBoard.php`)**: Foram adicionadas as propriedades públicas (`$newProjectName`, `$newProjectClientName`, `$newProjectClientEmail`, `$newProjectClientPhone`, `$showCreateModal`) com os atributos `#[Validate]`. Adicionado o método `createProject()` que salva o novo registro usando o Model `Project` assinalado à primeira coluna configurada.

## Exemplos de Uso
O código faz uso dos recursos de Data Binding do Livewire e Validação por Atributos:
```php
#[Validate('required|string|max:255')]
public string $newProjectName = '';
```
Quando o formulário no modal submete, o Livewire valida os campos e cria um projeto vinculado à primeira `KanbanStage` disponível.

## Referências
- [Livewire 3 Documentation](https://livewire.laravel.com/docs/forms)
- [Flux UI Modal](https://fluxui.dev/components/modal)
