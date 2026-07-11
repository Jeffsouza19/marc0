# Technical Documentation: Prevent Duplicate Items in Project Version

## Summary
This document details the implementation of a duplicate-prevention mechanism when adding products to a project version inside the `ProjectDetailsModal`.

## Introduction
Previously, adding the same product multiple times to a project resulted in duplicate rows for that item, both in the user interface and in the database. To improve data integrity and usability, the logic has been updated to aggregate quantities for existing items instead.

## Task Description
The `addItem` method in the `App\Livewire\Projects\ProjectDetailsModal` component was refactored. Before inserting a new `ProjectItem` record, the method now performs a query to check if a record with the same `project_version_id` and `product_id` already exists. 
If an existing item is found, its `quantity` is increased by the inputted amount, and its `subtotal` is recalculated based on the existing `unit_price`. If no item is found, a new record is created as usual.

## Usage Examples
1. When a user selects a product (e.g., Product A) and adds a quantity of 2, a new record is created.
2. When the user selects Product A again and adds a quantity of 3, the existing record for Product A is updated to a total quantity of 5. The total subtotal for Product A is also updated.

## References
- Internal Task: Prevent duplicate items on modal `project-details-modal.blade.php`.
