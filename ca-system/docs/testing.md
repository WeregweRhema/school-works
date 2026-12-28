# Testing Log

Rule: every feature is tested **before** it counts as done. Evidence here = marks.

**How to test:** try to break it — bad input, empty fields, wrong role, refresh mid-action.
Expected vs actual. If it fails → fix → re-test → note it.

---

## Test case table

| # | Area | Test | Expected | Actual | Pass? | Date |
|---|------|------|----------|--------|-------|------|
| 1 | Setup | Import `db/schema.sql` into phpMyAdmin | 7 tables created, no errors | | ⬜ | |
| 2 | Setup | Open `http://localhost/ca-system/` | Login page, no PHP errors | | ⬜ | |
| 3 | Auth | Log in as seed admin (`admin` / `CatucAdmin#2026`) | Admin dashboard | | ⬜ | |
| 4 | Auth | Log in with wrong password | Calm error: "Invalid ID or password" — no detail leak | | ⬜ | |
| 5 | Auth | Student session opens a lecturer URL directly | Blocked / redirected | | ⬜ | |
| 6 | Validation | Enter score `150` for max `40` | Rejected: "Score must be between 0 and 40" | | ⬜ | |
| 7 | Validation | Enter score `-5` | Rejected | | ⬜ | |
| 8 | Logic | Weights 10+20+70 entered for a course | Accepted (=100%) | | ⬜ | |
| 9 | Logic | Weights 10+20+30 (=60%) | Rejected: "Weights must total 100%" | | ⬜ | |
| 10 | Recalc | Edit one score | CA total updates immediately on save | | ⬜ | |
| 11 | Grades | CA 26/40 + exam 35/60 | Final + correct letter grade per bands | | ⬜ | |
| 12 | Export | Download CSV for a course | Opens in spreadsheet, correct columns | | ⬜ | |
| 13 | Security | View source of any page | No password hashes, no DB errors visible | | ⬜ | |
| 14 | UI | Every page vs slop checklist (`styleguide.md`) | All 8 boxes ticked | | ⬜ | |
| 15 | Print | Ctrl+P on grade sheet | Clean print: letterhead + table, no buttons | | ⬜ | |

---

## Iteration test sign-off

| Version | Date | Tester | Result |
|---------|------|--------|--------|
| v0.1 | | | ⬜ | 
| v0.2 | | | ⬜ |
| v0.3 | | | ⬜ |
| v1.0 | | | ⬜ |
