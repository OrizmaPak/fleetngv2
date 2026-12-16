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

## Follow-up — 16 December 2026

- Nglo PASS: Client search by email returns the matching client; sorting by full name returns ascending names. Merchant name search returns the matching merchant.
- Nglo PASS: Merchant edit Cancel returns to Merchant Management after deployment of 422522b.
- FOUND AND FIXED: Dashboard Active Users card opened a list with All User selected and no initial status filter. Both superadmin themes now pass the status to the superadmin list endpoint and select the matching status. Automated checks cover active and inactive results; production verification follows deployment.
- FIXED: A missing client edit target now returns 404 instead of dereferencing a missing record.
- ISOLATED PASS: Superadmin client editing persists changes; missing client returns 404. Merchant creation and editing persist changes; existing isolated checks cover merchant status and soft deletion and client status permissions. No live records were changed in these mutation tests.
- STILL NOT VERIFIED ON PRODUCTION: actual create/edit submissions, status changes, deletion, and multi-page pagination. The production list has too few records for a multi-page check.

### Deployed follow-up verification

- cPanel Update from Remote reported success and checked out commit 1458821 in /home/nglohitech/public_html/fleetngv2.
- Nglo PASS: Active Users opens with Active selected and active user records displayed. Active and inactive filtering were also verified in isolated automated tests.
- Nglo PASS: Editing a nonexistent client displays 404 Not Found.
- Test suites: FrontendMigrationTest 8 tests/277 assertions; StaffAccessTest 9 tests/28 assertions; StaffSubmissionTest 7 tests/49 assertions.

## 16 December 2026 — User Management, Driver Management, Policies and Change Password

Live checks used the existing superadmin session and did not submit changes to production data or policy text. Create/edit and password submissions below were tested in an isolated test database.

### User Management
- Nglo PASS: list, add form, staff detail, edit form and name search open and return matching staff. Add and edit forms provide password fields.
- ISOLATED PASS: staff account creation and password update save a usable password.
- FINDING: Nglo search shows two active staff records using orevaorior@gmail.com. No records were merged or removed; duplicate emails can make the account selected at login ambiguous and need owner review.
- Corrected the “Merchantc” label in the add form.

### Driver Management
- Nglo PASS: list, add, detail and edit pages open; typing a vehicle ID filters the list to the matching driver.
- ISOLATED PASS: driver create and edit save with tracking sync disabled; vehicle filter returns only matching drivers. Production provider synchronization has not been exercised.
- FINDING: Provider-enabled driver synchronization includes hard-coded provider account parameters in legacy code; real Zypsa integration and synchronization must be reviewed and tested with valid provider access before claiming end-to-end tracking works.

### Refund Policy
- Nglo PASS: editor opens. ISOLATED PASS: save creates content and public refund page displays it; non-superadmin staff cannot save the policy.

### Privacy Policy
- Nglo PASS: editor opens. ISOLATED PASS: save creates content and public privacy page displays it.

### Terms and Conditions
- Nglo PASS: editor opens. ISOLATED PASS: save creates content and public terms page displays it. Fixed navigation translation displaying locale.Terms & Conditions.

### Change Password
- Nglo PASS: form opens. ISOLATED PASS: wrong current password and mismatched confirmation are rejected; valid change updates the password. No production password was changed.

Policy create/update now saves the title with the correct database field name. Automated suites: SuperadminReviewTest 6 tests/31 assertions, StaffSubmissionTest 7 tests/49 assertions, StaffAccessTest 9 tests/28 assertions. No production destructive actions or live policy changes were performed; production submissions, pagination over multiple pages, and provider synchronization remain unverified.
