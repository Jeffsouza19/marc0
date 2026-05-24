## Phase 7: UI Modernization (Glass Edition Overhaul)

This phase focuses on updating the visual identity of the Marc0 ERP to match the "Glass Edition v2.4" design, utilizing Tailwind CSS v4, frosted glass effects, and a modern industrial aesthetic.

### Phase 7.1: Global Theme & Visual Foundation
- `[x]` **Task 7.1.1: Tailwind CSS v4 Theme & Typography Update**
  - **Description:** Update the `@theme` block in `resources/css/app.css` to include the fonts (`Inter`, `JetBrains Mono`) and color palette from the design. Ensure `--font-sans` and `--font-mono` are correctly mapped.
  - **Verification:** Check that typography on the landing page and dashboard reflects the new font families.

- `[x]` **Task 7.1.2: Frosted Glass & Animation Utilities**
  - **Description:** Implement `.glass`, `.glass-heavy`, `.glass-light`, and `.glass-interactive` utility classes in `resources/css/app.css`. Add `@keyframes` for `fadeIn`, `scaleUp`, and the floating background blobs.
  - **Verification:** Apply `.glass` to a test container and verify the backdrop-blur and border effects are visible.

- `[x]` **Task 7.1.3: Animated Mesh Background Implementation**
  - **Description:** Implement the `.mesh-bg` container with `.blob-1` and `.blob-2` in the `app.blade.php` layout. Use the specific gradients and animations defined in the design CSS.
  - **Verification:** Confirm the animated background is visible behind the main content without interfering with interactivity.

### Phase 7.2: Layout Modernization
- `[x]` **Task 7.2.1: Glass Sidebar & Branding Overhaul**
  - **Description:** Refactor the navigation sidebar in `app.blade.php` to use `.glass` styling, Lucide icons (replacing Material Symbols), and the updated branding (Factory icon with Indigo/Purple gradient).
  - **Feature Test Acceptance Criteria (`tests/Feature/UIVisualTest.php`):**
    - Verify that the sidebar contains the new branding elements.
    - Verify that Lucide icons are rendering correctly in the navigation menu.

- `[x]` **Task 7.2.2: Translucent Header & Global Search**
  - **Description:** Update the top header with `backdrop-blur-xl` and `.glass` effects. Implement the new global search bar style with the indigo focus ring and Lucide Search icon.
  - **Verification:** Test search bar focus states and ensure the header remains sticky with proper blur.

- `[x]` **Task 7.2.3: Main Container & Content Sheet**
  - **Description:** Align the main content wrapper with the design's `max-w-[1440px]` and padding. Ensure the vertical spacing between dashboard sections matches the bento-grid layout.
  - **Verification:** Check dashboard layout alignment on various screen sizes.

### Phase 7.3: Component Modernization
- `[x]` **Task 7.3.1: Modern KPI Bento Cards (Flux UI)**
  - **Description:** Re-implement Dashboard KPI cards using Flux UI components styled with `.glass-interactive`. Include trend indicators, micro-animations, and Lucide icons for metrics (Active Projects, Revenue, Stock Alerts).
  - **Verification:** Confirm cards show hover elevation and correctly display dynamic data from models.

- `[x]` **Task 7.3.2: Modernized Tables & Ledger Lists**
  - **Description:** Update table styles across all modules (Inventory, Finance, Clients) to use the high-contrast dark theme, glass rows, and custom scrollbars (`.custom-scrollbar`).
  - **Verification:** Inspect table rows for hover effects and ensuring the header remains pinned.

- `[x]` **Task 7.3.3: Glass Modals & Form Elements**
  - **Description:** Standardize all modals using `.glass-heavy` and `animate-scale-up`. Update form inputs to use translucent backgrounds (`bg-white/5`) and consistent indigo focus rings.
  - **Verification:** Open a "New Project" modal and verify the glass effect and entrance animation.

- `[x]` **Task 7.3.4: Kanban Board Visual Overhaul**
  - **Description:** Redesign Project Kanban cards with glass effects, progress bars (Indigo/Cyan gradients), and status icons. Update column headers to match the design's mono-typography.
  - **Verification:** Drag a card between columns and verify visual feedback and card styling.

### Phase 7.4: Interactive Polishing
- `[x]` **Task 7.4.1: Global Micro-interactions & Transitions**
  - **Description:** Apply `animate-fade-in` to page loads and component mountings. Ensure all buttons use the design's transition-all properties and hover scales.
  - **Verification:** Navigate between pages and observe the smooth fade-in effect.

- `[x]` **Task 7.4.2: Data Visualization Styling**
  - **Description:** Update charts (e.g., Production Output) to use the new color palette and `bar-grow` animations. Ensure tooltips match the glass HUD style.
  - **Verification:** Hover over chart bars and verify the tooltip appearance and bar colors.

---
