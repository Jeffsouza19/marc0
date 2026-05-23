## Phase 5: Financial Lifecycle

### Phase 5.1: Cash Flow & Financial Tracking
- `[ ]` **Task 5.1.1: Accounts Payable & Receivable Management (US-6.1)**
  - **Description:** Implement `accounts_payable`, `payable_statuses`, `installments`, and `installment_statuses` models. Build dashboards showing monthly cash flows, accounts payable schedules, and accounts receivable installments. Set up status settlement actions.
  - **Feature Test Acceptance Criteria (`tests/Feature/AccountsLedgerTest.php`):**
    - Test CRUD operations for accounts payable and client installments.
    - Verify that marking an installment/payable as Paid updates the cash flow statements.

- `[ ]` **Task 5.1.2: Immutable Financial Transaction Logs (US-6.2)**
  - **Description:** Apply code/database restrictions ensuring that once a financial transaction, payment, or stock movement is marked "Paid" or "Settled", it cannot be edited or deleted. Implement correction/reversal workflows that issue new offsets referencing the original ID.
  - **Feature Test Acceptance Criteria (`tests/Feature/ImmutableFinancialLogsTest.php`):**
    - Verify that attempts to update or delete a settled installment/movement via API or controller throw an exception or validation error.
    - Test creating a reversal transaction correctly compensates the financial balance.

- `[ ]` **Task 5.1.3: Check Tracking Registry (US-6.5)**
  - **Description:** Create the `checks` and `check_statuses` tables. Implement a tracking index screen displaying: check number, bank, origin client, value, maturity date, and location holder. Maintain a transaction history of location changes.
  - **Feature Test Acceptance Criteria (`tests/Feature/CheckTrackingTest.php`):**
    - Test check registration and tracking history updates.
    - Confirm that changing the check's holder (e.g. from "In Hand" to "Deposited") adds a location history log entry.

### Phase 5.2: Payments & External Gateways
- `[ ]` **Task 5.2.1: Asaas Bank Gateway Integration & Payments (US-6.3)**
  - **Description:** Integrate Asaas payment API. Create settings panel for credentials. Automatically generate Pix, credit card, and Boleto links for sale installments. Handle incoming Asaas webhooks to settle installments when paid.
  - **Feature Test Acceptance Criteria (`tests/Feature/AsaasIntegrationTest.php`):**
    - Test that creating a sale installment triggers an Asaas payment request and stores the payment link/ID.
    - Test the webhook handler: mock incoming payment webhook (`PAYMENT_RECEIVED`) settles the local installment.

- `[ ]` **Task 5.2.2: Automated NF-e/NFS-e Invoice Issuance (US-6.4)**
  - **Description:** Build migrations for `invoices` and `invoice_statuses`. Integrate electronic invoicing. Trigger automatic invoice generation on payment confirmation. Email digital PDF/XML files to the client with the tenant's brand logo.
  - **Feature Test Acceptance Criteria (`tests/Feature/InvoiceIssuanceTest.php`):**
    - Verify that settling a payment status triggers invoice issuance.
    - Verify XML and PDF paths are populated and client email is queued.

- `[ ]` **Task 5.2.3: Payment-Triggered Employee Commissions (US-6.6)**
  - **Description:** Create `commissions` and `commission_statuses` tables. When a sale is made, log commission as "Pending" based on staff percentage settings. Transition status to "Available for Pay" only when the client's corresponding installment status becomes "Paid".
  - **Feature Test Acceptance Criteria (`tests/Feature/EmployeeCommissionsTest.php`):**
    - Test that creating a sale registers pending commissions.
    - Test that settling the sale installment updates commission status to "Available for Pay".

---

