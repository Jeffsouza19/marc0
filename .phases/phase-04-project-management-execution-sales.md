## Phase 4: Project Management, Execution & Sales

### Phase 4.1: Design Versioning & Pipelines
- `[ ]` **Task 4.1.1: Versioned Project Proposals & Estimations (US-5.1)**
  - **Description:** Build database models and relationships for `projects`, `project_versions`, and `project_items`. Allow designers to create version iterations (v1, v2, v3) containing distinct product bills of materials. Provide a clone functionality. Enforce that only one version can be approved at a time.
  - **Feature Test Acceptance Criteria (`tests/Feature/ProjectVersioningTest.php`):**
    - Test project version creation and linking products.
    - Test that cloning a version replicates all items but links to a new version increment.
    - Verify that approving a project version blocks other versions from being marked approved.

- `[ ]` **Task 4.1.2: Visual Kanban Project Pipeline (US-5.2)**
  - **Description:** Build the visual Kanban board for projects using stages: Measurement, Drawing, Presentation, Revision, Approved, Canceled. Implement drag-and-drop actions. Prompt the user to confirm final sale terms and installments when moving a project card to "Approved".
  - **Feature Test Acceptance Criteria (`tests/Feature/ProjectKanbanTest.php`):**
    - Test moving a project card updates the database `kanban_stage_id`.
    - Verify that moving to "Approved" triggers the transition/redirect to finalize the sale.

- `[ ]` **Task 4.1.3: Service Order (OS) Generation & Scheduling (US-5.4)**
  - **Description:** Build database models for `service_orders` and `os_statuses`. Automatically generate a Service Order once a project version is approved, and provide an interface to assign field technicians and schedule execution.
  - **Feature Test Acceptance Criteria (`tests/Feature/ServiceOrderTest.php`):**
    - Verify that project approval automatically generates a new Service Order.
    - Test assigning employees and updating scheduled date details on the OS.

### Phase 4.2: Sales Closure & Bill of Materials
- `[ ]` **Task 4.2.1: Dual-Perspective Sales & Invoicing (US-5.3)**
  - **Description:** Build the `sales` and `sale_items` tables. On project approval, record the transaction.
    - **Client View (Invoice):** Render clean invoice summaries (only client-friendly descriptions and aggregated totals, omitting structural inputs).
    - **Internal View (Manifest):** Render detailed bills of materials (showing all materials, hardware, offcuts, and raw material costs) for production use.
  - **Feature Test Acceptance Criteria (`tests/Feature/SalesPerspectivesTest.php`):**
    - Verify that creating a sale logs appropriate items.
    - Test that client-facing view routes omit detailed component lists and costs.
    - Test that internal manifest route lists every product, cost, and stock deduction detail.

---

