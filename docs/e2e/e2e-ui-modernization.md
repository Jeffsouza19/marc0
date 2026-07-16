# End-to-End Test: UI Modernization

## Test Objective
Verify that the new Flux UI-based layout and components are rendering correctly and that all core navigation and interactive features are functional.

## Step-by-Step Verification

1. **Login & Dashboard Access**
    - Access a tenant URL (e.g., `company.localhost`).
    - Log in with valid credentials.
    - **Expected**: You should see the new modernized Dashboard with Flux KPI cards and the new sidebar.

2. **Sidebar Navigation**
    - Click on "Ambientes", "Clientes", "Produtos", and "Projetos" in the sidebar.
    - **Expected**: Each page should load correctly within the new `<flux:main>` container. The "active" state should highlight the current menu item.

3. **Sidebar Interaction (Mobile/Desktop)**
    - **Desktop**: Click the collapse button in the sidebar header.
    - **Expected**: Sidebar should shrink to show only icons.
    - **Mobile**: Resize browser to mobile width.
    - **Expected**: Sidebar should hide, and a "hamburger" menu should appear in the header. Clicking it should slide the sidebar into view.

4. **Kanban Board Interaction**
    - Navigate to the "Projetos" page.
    - Hover over a project card.
    - **Expected**: Card should show a subtle shadow elevation.
    - Click the action menu (three dots) on a card and move it to a different stage.
    - **Expected**: The card should move, and the badge count for both stages should update.

5. **Profile Menu**
    - Click on your name/profile in the top header.
    - **Expected**: A dropdown menu should appear with "Meu Perfil" and "Sair".
    - Click "Meu Perfil".
    - **Expected**: Should navigate to the profile settings page.

6. **Theme Check**
    - Use your operating system or browser settings to toggle between Light and Dark mode.
    - **Expected**: The entire interface (sidebar, background, cards, text) should adapt immediately without needing a page refresh.
