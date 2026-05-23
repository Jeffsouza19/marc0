## Phase 3: Inventory & Stock Management

### Phase 3.1: Catalog & Inventory Tracking
- `[ ]` **Task 3.1.1: Product Catalog Registry (US-4.1)**
  - **Description:** Create the `products` table migration. Build the catalog CRUD form. Enforce a database unique constraint on the composite key `(slug, brand, supplier_id)`. Include purchase and suggested sales pricing, unit type, and supplier association.
  - **Feature Test Acceptance Criteria (`tests/Feature/ProductCatalogTest.php`):**
    - Test product creation succeeds and checks unique validation constraints.
    - Verify editing product prices and updating supplier associations.

- `[ ]` **Task 3.1.2: Immutable Stock Movements Ledger & Low Stock Alerts (US-4.2)**
  - **Description:** Set up `stock_movements` and `stock_movement_types` tables. Implement an immutable ledger where inventory additions and deductions are recorded. Prohibit direct updates/deletions on past movement records. Update consolidated `current_stock` and `total_value` columns on products automatically. Dispatch low-stock alert events.
  - **Feature Test Acceptance Criteria (`tests/Feature/StockMovementsTest.php`):**
    - Assert that adding a stock movement updates the consolidated stock and total inventory value correctly.
    - Test that attempts to update or delete a stock movement throw an exception or return a validation error.
    - Verify that deducting stock below the `min_stock` threshold triggers a low-stock notification/event.

- `[ ]` **Task 3.1.3: Usable Scrap & Offcut (Retalhos) Tracking (US-4.3)**
  - **Description:** Create `scraps` and `scrap_statuses` tables. Implement a form to log remnants (width, length, thickness, status). Enable searching/filtering available offcuts during the project estimation stage.
  - **Feature Test Acceptance Criteria (`tests/Feature/ScrapManagementTest.php`):**
    - Test creating a scrap record and confirming its dimensions.
    - Test reserving a scrap updates status to "Reserved".
    - Test consuming a scrap updates status to "Consumed".

### Phase 3.2: Procurement Automation
- `[ ]` **Task 3.2.1: NFe XML Invoice Imports & Supplier Provisioning (US-4.4)**
  - **Description:** Build a file import system for supplier NFe XMLs. Parse XML tags to identify items, billing schedules, and supplier info. Create a "De-Para" mapping screen to link XML items to existing catalog products or register new ones. Update stock quantities and costs, and automatically generate accounts payable entries.
  - **Feature Test Acceptance Criteria (`tests/Feature/NfeXmlImportTest.php`):**
    - Uploading a valid NFe XML file parses and creates matching stock movements.
    - Verify that product purchase prices are updated to match incoming XML item costs.
    - Confirm that accounts payable bills are automatically generated matching the XML payment dates/values.

---

