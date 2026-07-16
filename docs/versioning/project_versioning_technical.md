# Technical Documentation: Project Versioning in Kanban

## Summary
Implementation of version management within the Kanban project details modal. This feature allows users to seamlessly clone existing project versions, create new blank versions, and explicitly select which project version is being approved when transitioning a project to the "Approved" stage.

## Introduction
The project management module utilizes a Kanban board to track progress. Each project can undergo multiple iterations and budgets. This feature enhances the `ProjectDetailsModal` and `KanbanBoard` components to support explicit version creation, viewing, and approval, mapping correctly to `Sale` creation.

## Task Description
1. **Version Visualization & Selection**: A dropdown menu in the project details modal to switch between existing versions.
2. **Version Creation/Cloning**: Action buttons to clone the currently active version or initialize a new blank version.
3. **Approval Selection**: When dragging a project to the 'Approved' column, the user is prompted to explicitly select which version is being approved to correctly record the `Sale`.

## Usage Examples
### Project Details Component
```php
// Switch active version
public function updatedSelectedVersionId(?int $value): void
{
    // Fetches the newly selected version and eager loads items
    $this->version = $this->project->versions()->find($value);
    $this->version?->load('items.product');
}

// Clone version
public function cloneVersion(): void
{
    $newVersion = $this->version->clone(); // Uses underlying model's clone method
    $this->selectedVersionId = $newVersion->id;
}
```

### Kanban Approval Flow
When a card is dropped into the Approved stage:
```php
if ($stage->name === 'Approved') {
    $this->approvingProjectId = $projectId;
    $this->projectToApprove = clone $project;
    $this->showApprovalModal = true;
    // Blade view renders a dropdown using $projectToApprove->versions
}
```

## References
- Livewire Components: `KanbanBoard.php`, `ProjectDetailsModal.php`
- Models: `Project.php`, `ProjectVersion.php`, `Sale.php`
