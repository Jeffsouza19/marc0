# End-to-End Test Guide - Phase 02

## 1. Environments Management
1. Log in to a tenant dashboard.
2. Navigate to `/environments`.
3. Create a new environment (e.g., "Main Workshop").
4. Edit the environment name.
5. Delete the environment and verify it disappears from the list.

## 2. Supplier & Address Management
1. Navigate to `/suppliers`.
2. Create a new supplier with a complete address.
3. Verify the supplier appears in the list.
4. Go to `/clients` and create a client with two different addresses (Billing and Delivery).
5. Verify both addresses are saved and editable.

## 3. Employee Registry
1. Navigate to `/employees`.
2. Create an employee record.
3. Link the employee to an existing user account.
4. Verify the link persists in the edit view.

## 4. CRM WhatsApp Integration (Simulated)
1. Using an API tool (like Postman), send a POST request to `tenant.localhost/webhooks/whatsapp` with a new phone number.
2. Log in to the dashboard and navigate to `/crm`.
3. Verify a new lead card has been created in the "Lead" column.
4. Drag the card to another column (e.g., "Contacted").
5. Refresh and verify the card remained in the new column.
