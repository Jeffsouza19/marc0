# Professional Documentation - Phase 4: Project Management & Sales

## Summary
Phase 4 of Marc0 ERP empowers designers and sales teams with tools to manage complex projects, track progress visually, and handle sales closures with automated workflow triggers.

## Introduction
The woodworking and stonework industries rely on high-touch project management. A single project often undergoes multiple design revisions. Phase 4 provides the tools to manage these iterations without losing historical data, ensures that approval leads directly to execution (Service Orders), and simplifies the client invoicing process.

## Task Description
The implemented solution provides:
- **Versioned Designs**: Designers can create multiple versions of a project (v1, v2, v3), each with its own list of materials and pricing.
- **Project Pipeline**: A visual Kanban board tracks projects from "Measurement" through "Drawing" and "Revision" to "Approved" or "Canceled".
- **Execution Bridge**: Approved projects automatically generate Service Orders for field teams, allowing for easy technician assignment and scheduling.
- **Dual Perspectives**: Generate professional client invoices that focus on value, and detailed internal manifests that focus on production costs and materials.

## Usage Examples

### Managing the Pipeline
1. Open the **Kanban de Projetos** menu.
2. Drag a project card (or use the menu) to move it through the stages.
3. When moving to **Approved**, a confirmation prompt will appear.
4. Confirming will approve the latest design version, create a Sale record, and generate a Service Order.

### Scheduling Execution
1. Open the **Ordens de Serviço** menu.
2. Click the edit icon on a pending OS.
3. Select the technician and set the scheduled date/time.
4. Update the status as the work progresses.

### Viewing Reports
- From the project finalization screen, you can click **Ver Fatura** for a client-ready document.
- Click **Ver Manifesto** for a production-focused material list (BOM).

---

## References
- [Marc0 ERP User Guide](#)
- [Project Management Best Practices](#)
