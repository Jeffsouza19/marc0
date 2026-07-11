# End-to-End Test: Project Finalization Button

## Objective
Verify that the "Finalizar Projeto" button appears in the project details modal only when the project is in the "Finalizado" stage, and that it redirects to the correct route.

## Prerequisites
1. The application is running locally.
2. The kanban board contains a stage named "Finalizado".
3. There is at least one project in the "Finalizado" stage, and one project in any other stage.

## Step-by-Step Guide

### Step 1: Verify Button Absence (Negative Test)
1. Log into the application and navigate to the Projects Kanban board.
2. Click on a project that is NOT in the "Finalizado" stage.
3. Observe the bottom right corner of the modal.
4. **Expected Result**: Only the "Fechar" button should be visible.

### Step 2: Verify Button Presence (Positive Test)
1. Close the modal.
2. Click on a project that IS in the "Finalizado" stage (or move one to it, then click it).
3. Observe the bottom right corner of the modal.
4. **Expected Result**: The "Finalizar Projeto" button should be visible alongside the "Fechar" button.

### Step 3: Verify Redirection
1. Click the "Finalizar Projeto" button.
2. **Expected Result**: The browser should navigate to the `tenant.projects.finalize` page for that specific project.
