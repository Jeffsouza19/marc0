# E2E Test Documentation - Phase 4

## Overview
This document provides a step-by-step guide to manually verify the features implemented in Phase 4.

## 1. Project Versioning & Cloning
1. Log in as a tenant administrator.
2. Create a new Project (Task 4.1.1).
3. Add multiple versions (v1, v2) to the project.
4. Add items to each version.
5. Clone a version and verify that items are replicated.
6. Verify that only one version can be approved at a time.

## 2. Kanban Board Interaction
1. Navigate to **Kanban de Projetos**.
2. Verify that columns exist for: Measurement, Drawing, Presentation, Revision, Approved, Canceled.
3. Move a project card from "Measurement" to "Drawing".
4. Verify the `kanban_stage_id` is updated in the database.
5. Move the card to "Approved".
6. Confirm the approval in the modal.
7. Verify redirection to the project finalization screen.

## 3. Service Order Generation & Management
1. After approving a project, navigate to **Ordens de Serviço**.
2. Verify that a new OS was automatically created for the approved project.
3. Edit the OS.
4. Assign a technician (User).
5. Set a scheduled date and time.
6. Save and verify that details are persisted.

## 4. Dual-Perspective Sales
1. On the project finalization screen, click **Ver Fatura**.
2. Verify the document shows client names, item descriptions, and totals, but NO internal costs.
3. Return and click **Ver Manifesto**.
4. Verify the document shows detailed SKUs, brands, and internal purchase prices (costs).
5. Verify the "Custo Total de Produção Estimado" is calculated correctly.
