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

## Deployed verification — 16 December 2026

Production checks used the signed-in superadmin account and read-only navigation. No production records were submitted, changed, or deleted.

### Dashboard

- PASS: Platform Overview displays totals and status counts. Active Merchants opens a list with five active merchants, matching the dashboard count. The previously reported filter issue is fixed on Nglo.
- NOT YET VERIFIED: Other card filters and independent reconciliation of counts against database records.

### Clients

- PASS: The list loads eight records and pagination controls. The existing client edit page now displays “Edit Client” on Nglo.
- NOT YET VERIFIED: Search, sorting, multiple-page pagination, saving edits, status changes and deletion.

### Merchant Management

- PASS: The list, add form, detail page and previously failing inactive merchant edit page open on Nglo. The Active filter displays active merchants.
- FIXED LOCALLY: Cancel on the edit form linked to the user list; it now links to the merchant list in both themes. Requires deployment and live verification.
- NOT YET VERIFIED: Submitting add/edit forms, status changes, deletion, search and pagination with multiple pages.

### Automated checks

- FrontendMigrationTest: 7 tests, 272 assertions passed, including merchant status and soft deletion on isolated records.
- StaffAccessTest: 8 tests, 22 assertions passed, including inactive merchant editing and active filtering.
- StaffSubmissionTest: 6 tests, 45 assertions passed, including client status permissions.
- InterfaceRenderTest: 1 test, 1 assertion passed; this checks a collection of interface routes in an isolated test environment.

These checks do not establish complete production functionality; outstanding checks are listed above.
