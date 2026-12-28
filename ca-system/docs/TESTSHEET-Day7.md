# TEST SHEET — Day 7 (Final Compilation, Release, Below-Pass Alerts)

**Run on:** ____________ · **Tester:** Weregwe
**System state:** your real data (11 users, 6 courses)
**Mark:** ✅ pass · ❌ fail → paste the exact message to the AI

> Pick a course where **you are the assigned lecturer, all5 CATUC components
> exist, and students are enrolled** with marks entered (e.g. CSC308).

---

## Section A — Compiled results table (lecturer)

| # | Action | Expected | Result |
|---|---|---|---|
| A1 | Lecturer menu | Dashboard · Enter Scores · Components · **Results** · Course Roster | ⬜ |
| A2 | Dashboard course row | Three buttons: Enter scores · **Results** · View students | ⬜ |
| A3 | **Results** → choose your course | Table: # · Matricule · Name · **Att /10 · CA /30 · Exam /60 · Total /100 · Status** | ⬜ |
| A4 | Check one row against hand math | Att + CA + Exam = Total (matches My Results page) | ⬜ |
| A5 | Student with all marks ≥ 50 | Status = **PASS** (blue) | ⬜ |
| A6 | Student with all marks < 50 | Status = **FAIL** (red) + whole row tinted light red | ⬜ |
| A7 | Student with missing marks | Status = `n/5 marks` (muted), row not tinted | ⬜ |
| A8 | Summary box | Students enrolled · All marks entered · At or above pass · **Below pass mark** — correct counts | ⬜ |
| A9 | If someone is below pass | Red alert: *"Below pass mark: \<matricule\> (42.00), …"* | ⬜ |
| A10 | Page header | Course name · pass mark 50 · scheme 10 / 30 / 60 | ⬜ |

## Section B — Release (F9 → F14)

| # | Action | Expected | Result |
|---|---|---|---|
| B1 | Before release, as a student → **My Results** | No "released" box — only live blocks + Status row | ⬜ |
| B2 | Lecturer → **Release results** | Green: *"Results released — N compiled"* (+ *"M skipped (marks incomplete)"* if any) | ⬜ |
| B3 | Same page after release | Green banner with **date** + count; buttons now **Recompile** + **Withdraw release** | ⬜ |
| B4 | Student reloads **My Results** | Green box: *"Final result released \<date\> — 65.00 / 100 · PASS (pass mark 50) · Grade letter: pending"* | ⬜ |
| B5 | Student with incomplete marks | **No** released box (they were skipped) — Status shows `marks incomplete` | ⬜ |
| B6 | Release again (or Recompile) | Same counts — **no duplicate rows** anywhere | ⬜ |
| B7 | Change one mark → back to Results | Red: *"Marks changed since release — press Recompile."* | ⬜ |
| B8 | Press **Recompile** | Warning disappears; student box shows the **updated** score | ⬜ |
| B9 | **Withdraw release** | Green *"Release withdrawn — N … no longer shown"*; student box gone; live blocks still there | ⬜ |
| B10 | Release with weights ≠ 100 (edit one `weight_pct` in DB, then undo) | Error: *"Marks do not total 100 yet — fix the components before releasing."* — nothing written | ⬜ |
| B11 | Release when nobody is complete | Error: *"No student has all marks entered yet — nothing to release."* | ⬜ |

## Section C — Security + regression

| # | Action | Expected | Result |
|---|---|---|---|
| C1 | Another lecturer opens your Results or POSTs release to your course | *"That course is not assigned to you."* — nothing written | ⬜ |
| C2 | Student opens `lecturer/results.php` directly | **403** | ⬜ |
| C3 | Student **withdraws** from a released course | Withdrawn + their released result disappears (no ghost) | ⬜ |
| C4 | Enter Scores / Components / Roster / My Results | All still work (Day 5–6 regression) | ⬜ |
| C5 | Score validation (15/10, abc) | Still rejected as before | ⬜ |

---

**Score:** ____ / 26 passed · **Failures:**

1.
2.

**Sign-off:** ☐ All pass → push Day 7
