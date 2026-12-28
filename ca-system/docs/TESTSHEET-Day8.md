# TEST SHEET — Day 8 (Admin Results Overview + Hardening)

**Run on:** ____________ · **Tester:** Weregwe
**System state:** your real data (11 users, 6 courses, your CSC308 release intact)
**Mark:** ✅ pass · ❌ fail → paste the exact message to the AI

---

## Section A — Admin results overview (read-only)

| # | Action | Expected | Result |
|---|---|---|---|
| A1 | Admin menu | Dashboard · Users · Courses · **Results** | ⬜ |
| A2 | Admin dashboard | Quick action *"Pass/fail overview across all courses"* + counts row **Released results** | ⬜ |
| A3 | **Results Overview** | Summary box: Courses · Enrollments · Courses released · Results released | ⬜ |
| A4 | Overview table | Every course: code, title, lecturer, students, marks complete, pass, below, release status | ⬜ |
| A5 | Your released course | Release column shows **Released (N)** | ⬜ |
| A6 | Course whose marks ≠ 100 | That row shows *"marks ≠ 100"* instead of pass/below numbers | ⬜ |
| A7 | Course with nobody below pass | Below column = 0 (no red) · someone below → red number | ⬜ |
| A8 | Admin **cannot edit** anything on this page | Read-only — no forms, no buttons that change data | ⬜ |

## Section B — Grade letters (still pending the school)

| # | Action | Expected | Result |
|---|---|---|---|
| B1 | Student's released box | *"Grade letter: pending — bands not yet confirmed"* | ⬜ |
| B2 | Database check (optional) | `final_grades.grade_letter` is NULL for all rows | ⬜ |
| B3 | Understand the plan | Bands arrive → **one array** in `includes/functions.php` (`grade_band()`) is filled → letters appear on release + student box + Day 9 CSV. **No other code changes.** | ⬜ |

## Section C — Hardening & edge cases (the Day 8 meat)

| # | Action | Expected | Result |
|---|---|---|---|
| C1 | Press **Release** twice in a row | Still exactly one row per student — no duplicates (idempotent) | ⬜ |
| C2 | Student **withdraws** from a released course | Course disappears from his My Results; his released row deleted | ⬜ |
| C3 | Same student **re-enrolls** | His marks are back (they persist), **no** released box | ⬜ |
| C4 | Lecturer opens Results after C3 | Red *"Marks changed since release — press Recompile"* (he became complete/absent from the snapshot) | ⬜ |
| C5 | Create a student whose **name contains HTML** (e.g. `<script>alert(1)</script>`) → view his name on lecturer Results | Shown as **plain text** (`&lt;script&gt;…`), nothing executes — try pasting the name via SQL or ask the AI to set it | ⬜ |
| C6 | Admin **deactivates** the lecturer → lecturer tries to log in | Login **rejected** — he never reaches his dashboard | ⬜ |
| C7 | Reactivate him (Users page) → login | Works again | ⬜ |
| C8 | Lecturer opens `admin/results.php` | **403** | ⬜ |
| C9 | Student opens `admin/results.php` | **403** | ⬜ |
| C10 | Admin opens `lecturer/results.php` | **403** (roles don't cross) | ⬜ |

## Section D — Regression

| # | Action | Expected | Result |
|---|---|---|---|
| D1 | Day 7 flow: release → student box → recompile → withdraw | All still work | ⬜ |
| D2 | Day 6: My Results totals + Status row | Unchanged | ⬜ |
| D3 | Day 5: score entry validation (15/10, abc) | Unchanged | ⬜ |
| D4 | Day 4: student self-enroll/withdraw | Unchanged | ⬜ |
| D5 | Admin dashboard counts | Lecturers/students/courses/enrollments correct | ⬜ |

---

**Score:** ____ / 27 passed · **Failures:**

1.
2.

**Sign-off:** ☐ All pass → push Day 8
