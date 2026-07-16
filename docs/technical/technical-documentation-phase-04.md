# Technical Documentation - Phase 4: Project Management, Execution & Sales

## Summary
This document details the technical implementation of Phase 4, focusing on versioned project management, a visual Kanban pipeline, automated Service Order generation, and dual-perspective sales reporting.

## Introduction
Phase 4 bridges the gap between design and fulfillment. It introduces a robust versioning system for projects, allowing designers to iterate on bills of materials. The visual Kanban board provides a high-level overview of project stages, and the automated generation of Service Orders and Sales ensures a seamless transition from project approval to execution and invoicing.

## Task Description
- **Project Versioning**: Implemented `Project`, `ProjectVersion`, and `ProjectItem` models with support for cloning and approval locking.
- **Visual Kanban Board**: Created a Livewire component (`KanbanBoard`) utilizing Flux UI Pro components to manage project stages: Measurement, Drawing, Presentation, Revision, Approved, Canceled.
- **Service Order Generation**: Implemented automated generation of `ServiceOrder` records upon project version approval, including a management interface for scheduling and technician assignment.
- **Sales Perspective**: Implemented `Sale` and `SaleItem` records auto-generated on approval, with dedicated views for client invoices (summary) and internal manifests (detailed BOM).

## Architecture & Technical Details

### 1. Database Models
- `Project`: Main container for client projects.
- `ProjectVersion`: Version iterations (v1, v2, etc.). Only one can be "approved".
- `ProjectItem`: Line items (products) associated with a specific version.
- `KanbanStage`: Lookup for pipeline stages.
- `ServiceOrder`: Work orders for installation/execution.
- `Sale`: Financial record of the project fulfillment.

### 2. Livewire Components
- `Projects\KanbanBoard`: Handles drag-and-drop (simulated via menu actions) and approval workflow.
- `Projects\ServiceOrderManager`: Manages technician assignment and scheduling.

### 3. Logic Implementation
- `ProjectVersion::clone()`: Deep clones a version and its items, incrementing the version number.
- `ProjectVersion::approve()`: Atomically unapproves other versions, marks current as approved, and triggers OS and Sale creation via database transactions.

---

## Usage Examples

### 1. Approving a Project Version
```php
$version = ProjectVersion::find($id);
$version->approve(); // This automatically creates a ServiceOrder and a Sale.
```

### 2. Cloning a Version
```php
$oldVersion = ProjectVersion::find($id);
$newVersion = $oldVersion->clone('Ajuste de Hardware');
```

---

## References
- [Laravel 13 Documentation](https://laravel.com/docs/13.x)
- [Livewire 4 Documentation](https://livewire.laravel.com/docs)
- [Flux UI Pro Documentation](https://fluxui.dev/)
