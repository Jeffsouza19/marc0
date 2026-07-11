# Professional Documentation: Improved Item Addition in Projects

## Summary
This document provides an overview of the recent enhancement made to how items are added to projects, specifically focusing on preventing duplicate entries.

## Introduction
To provide a cleaner interface and more accurate data management, the system now automatically groups identical products when they are added to the same project version.

## Task Description
When managing a project, users can add various products. Previously, adding the same product twice would create two separate line items. With the recent update, the system intelligently detects if the product is already in the list. If it is, instead of creating a new line, it simply adds the new quantity to the existing line item and updates the cost automatically. This reduces clutter and prevents redundancy in the database.

## Usage Examples
- A user adds "Cement" with a quantity of 10.
- Later, the user realizes they need 5 more bags of "Cement" and adds it again.
- The system updates the single "Cement" line item to show a quantity of 15, rather than showing two separate entries for 10 and 5.

## References
- Internal Request: Refactoring item addition to aggregate quantities.
