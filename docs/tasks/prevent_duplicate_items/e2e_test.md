# End-to-End Test: Prevent Duplicate Project Items

## Objective
Verify that adding an already existing product to a project version updates the quantity of the existing line item rather than creating a duplicate entry.

## Prerequisites
1. The application is running locally.
2. At least one project and one product exist in the database.

## Step-by-Step Guide

### Step 1: Open a Project
1. Log into the application.
2. Navigate to the Projects page.
3. Click on a project to open the Project Details Modal.

### Step 2: Add a New Item
1. In the "Itens do Projeto" section, select a product from the dropdown (e.g., "Produto Teste").
2. Enter a quantity of `2`.
3. Click the "Add" button.
4. **Expected Result**: The product appears in the list with a quantity of `2` and the correct subtotal.

### Step 3: Add the Same Item Again
1. In the "Adicionar Item" form, select the exact same product from the dropdown ("Produto Teste").
2. Enter a quantity of `3`.
3. Click the "Add" button.
4. **Expected Result**: 
   - No new row is created in the item list.
   - The existing row for "Produto Teste" updates its quantity to `5` (2 + 3).
   - The subtotal for that row updates accordingly.
   - The total amount of the project version updates correctly.

### Step 4: Verify Database (Optional)
1. Check the `project_items` table in the database for the given project version.
2. **Expected Result**: There should be only one record for the product with `quantity = 5`.
