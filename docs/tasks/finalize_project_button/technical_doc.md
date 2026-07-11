# Technical Documentation: Project Finalization Button

## Summary
This document details the implementation of a "Finalizar Projeto" button in the project details modal, which allows users to easily navigate to the project finalization route when a project is in the "Finalizado" kanban stage.

## Introduction
To streamline the project workflow, a direct link to the finalization process has been added to the modal that displays project details. This button is conditionally rendered based on the project's current kanban stage.

## Task Description
1. **Eager Loading**: The `kanbanStage` relationship was added to the `$project` query in the `openModal` method of `App\Livewire\Projects\ProjectDetailsModal` to prevent N+1 query issues and ensure the relationship is available for the view.
2. **Conditional Rendering**: A check `strtolower($project->kanbanStage?->name ?? '') === 'finalizado'` was added in `resources/views/livewire/projects/project-details-modal.blade.php`.
3. **Redirection Route**: When the condition is met, a styled button is displayed linking to the `tenant.projects.finalize` route, passing the `$project->id` as a parameter.

## Usage Examples
When a user opens the project details modal for a project whose kanban stage is "Finalizado", the "Finalizar Projeto" button is visible in the bottom-right corner next to the "Fechar" button.

## References
- Route: `tenant.projects.finalize`
- Blade File: `project-details-modal.blade.php`
