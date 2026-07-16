# End-to-End Test: UI Modernization (Glass Edition)

## Test Objective
Ensure the "Glass Edition" visual overhaul is correctly applied, maintaining all functional features while delivering the new aesthetic and interactive experience.

## Step-by-Step Verification

1. **Global Aesthetic & Background**
    - Access any dashboard page.
    - **Expected**: The animated mesh background (floating blobs) should be visible behind all content.
    - **Expected**: The overall theme should be dark with high-contrast text.

2. **Frosted Glass Containers**
    - Inspect a metric card or the sidebar.
    - **Expected**: The container should have a blur effect (`backdrop-filter`) and a subtle white border (`border-white/10`).
    - **Action**: Hover over a metric card.
    - **Expected**: The card should slightly lift and increase its background brightness.

3. **Modern Sidebar & Navigation**
    - Click through the main navigation items.
    - **Expected**: Active items should be highlighted with the new indigo/glass style.
    - **Expected**: All icons should be Lucide (not Material Symbols).

4. **Typography & Font Rendering**
    - Verify headers and monospaced data (like IDs).
    - **Expected**: Headers use "Inter". IDs and technical data use "JetBrains Mono".

5. **Modal & Form Interactions**
    - Open a "New Work Order" or "Add Item" modal.
    - **Expected**: The modal should scale up smoothly and have a deep translucent background (`glass-heavy`).
    - **Expected**: Input fields should have the new translucent styling and indigo focus rings.

6. **Data Visualization (Charts)**
    - View the Production Output chart on the dashboard.
    - **Expected**: Bars use the Indigo/Cyan gradient. Tooltips have the glass HUD style.
    - **Action**: Refresh the page.
    - **Expected**: Bars should animate upwards (`bar-grow`).

7. **Responsive & Mobile View**
    - Switch to mobile view.
    - **Expected**: Sidebar should transform into the new glass-themed mobile drawer.
    - **Expected**: Header search bar should adapt or hide appropriately.
