# Superadmin interface testing

## 16 December 2026 — Dashboard, Clients, Merchant Management

Testing on Nglo used the signed-in superadmin account and read-only navigation. No records were submitted, changed, or deleted. Local code fixes require deployment and live retesting.

### Dashboard

- Platform Overview loaded and displayed user and merchant totals and status counts.
- The Active Merchants card opened the merchant list but included inactive merchants. A local fix passes the status filter to the table and selects the corresponding filter. Live verification is pending deployment.
- Other dashboard cards and comparison of counts with the database remain to be checked.

### Clients

- The list loaded with eight records and pagination controls. The demo client's edit form opened with its details.
- The edit form incorrectly displayed “Edit Driver”; corrected locally to “Edit Client”. Live verification is pending deployment.
- Search, sorting, pagination with multiple pages, form submission, status changes, and deletion remain to be tested using isolated test data.

### Merchant Management

- The merchant list loaded; the Active Merchants dashboard link showed an inactive merchant (see Dashboard).
- Opening the inactive merchant's edit page produced HTTP 500. The server log identified a missing API response field because the lookup excluded inactive merchants. The local fix allows superadmins to look up inactive merchants and returns 404 for a missing record. Live verification is pending deployment.
- Add, view, edit submission, filtering, status changes and deletion remain to be tested with isolated test records. No live merchant data was modified.

### Local checks

- Existing staff access and submission suites passed: 13 tests, 63 assertions. These do not establish that the affected live workflows are fully functional.
