# End-to-End Test: Glass Modernization - Batch 1

## Test Objective
Verify that the "Glass Edition" modernization is correctly applied across all Batch 1 modules, ensuring visual consistency and maintaining full functional integrity.

## Step-by-Step Verification

### 1. General Aesthetic Verification
- **Navigate** to any of the modernized pages: Clients, Suppliers, Employees, Environments, or Measurement Units.
- **Verify**: The header should show the module category in monospaced uppercase (e.g., "CRM" or "CADASTROS") above the main title.
- **Verify**: The layout should be split between a `glass-heavy` form on the left/top and a `glass` list on the right/bottom.
- **Verify**: All icons used for editing or deleting must be Lucide icons (sharp, consistent line weight).

### 2. Form Interaction Verification
- **Action**: Select an input field in any form.
- **Verify**: The field should highlight with an indigo ring.
- **Action**: Enter invalid data and submit.
- **Verify**: Error messages should appear in rose-400 with a monospaced font.
- **Action**: Fill the form correctly and submit.
- **Verify**: The record should be created/updated and appear in the list immediately.
- **Verify**: If editing, the "Cancel" button should be visible and functional.

### 3. Table/List Verification
- **Action**: Hover over a row in the management table.
- **Verify**: The row should have a subtle background transition (`hover:bg-white/5`).
- **Verify**: Table headers should be monospaced, small, and uppercase.
- **Verify**: Data cells should use the `Inter` font for general text and `JetBrains Mono` for IDs or technical strings.

### 4. Specialized Component Verification (Service Orders)
- **Navigate** to the Service Orders page.
- **Verify**: Status badges should have translucent backgrounds and high-contrast text matching the status color.
- **Action**: Click the edit button for a service order.
- **Verify**: The glass-styled modal should appear with a smooth animation.
- **Verify**: The modal backdrop should have a blur effect.

### 5. Dynamic Assets Verification
- **Action**: Perform any action that triggers a Livewire update (e.g., adding an address in the Clients form).
- **Verify**: All icons (including new ones added dynamically) must render correctly.
- **Verify**: There should be no "Material Symbols" fallback visible.

## Verified Modules
- `livewire.clients.clients-manager`
- `livewire.projects.service-order-manager`
- `livewire.suppliers.suppliers-manager`
- `livewire.employees.employees-manager`
- `livewire.environments.environments-manager`
- `livewire.measurement-units.measurement-units-manager`
