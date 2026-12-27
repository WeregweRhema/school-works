# Day 6 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 1 January 2027 (Day 6 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Iteration 2 — the calculation engine: raw marks → CA totals

---

# PART A — Everything that was done today (and why)

## A1. The one idea behind today: derive, don't store

| Stored once (in the database) | Derived every time (calculated live) |
|---|---|
| Raw marks in `scores` | Attendance /10, CA /30, Exam /60 blocks |
| Component weight + max | Total /100 and percent |

**Why it matters:** when a lecturer corrects a mark from 3 → 5, *every* total
changes instantly — lecturer's table and student's results page — because
nothing was ever saved as "the total". There is no stale cache to fix.
This is spec **F8** and the heart of Iteration 2.

**The formula** (per component):

```
contribution = (marks ÷ max_marks) × weight_pct
```

With the standard CATUC set (weight equals max for every row) that simply
returns the raw mark — but the formula also honours custom weights, so a
course with different component sizes still calculates correctly.

## A2. What was added

| File | What it does |
|---|---|
| **Schema** | `assessments.kind` — `attendance` / `ca` / `exam`. Tells the engine which CATUC block a component counts toward. Existing rows backfilled; `schema.sql` updated for fresh installs. |
| `includes/functions.php` | **`calculate_CA()`** — the engine. Returns attendance, ca, exam, total, percent, entered/components counts, and `weights_ok` (true only when weights = 100%). Plus `course_structure()` for the course-wide gate. |
| `lecturer/scores.php` | New **Total / 100 column** — live per student with an `(entered/components)` count. Red warning + **Fix components** link when weights ≠ 100% (total shows `—` instead of a misleading number). |
| `lecturer/assessments.php` | Quick-add now tags each component with its `kind`. Manual add gained a **"Counts toward"** dropdown (CA /30, Attendance /10, Exam /60). Table shows the new column. |
| **`student/results.php` (NEW)** | The student's view: per course, **Attendance /10 · CA /30 · Final Exam /60 · Total /100 + %**, lecturer name, pass mark, and honest gates ("No marks entered yet", "Components not finalised (weights X%)"). |
| `student/_nav.php`, `student/index.php` | **My Results** added to menu + dashboard quick action. |

## A3. Verification performed (automated E2E — all pass)

The test **reproduced your portal screenshot's exact numbers**:

| Check | Result |
|---|---|
| SQL mirror of the formula: attendance **8.75**, ca **8.00**, exam **0.00** | ✅ matches portal |
| Lecturer score table shows **16.75** total | ✅ |
| Student results page shows attendance + CA + total + course | ✅ |
| **Live derivation proof:** correcting practical 3 → 5 moved totals to **18.75 on both pages with no other write** | ✅ |
| Weights forced to 110% → student sees gate message AND lecturer sees red warning | ✅ |
| 21/21 PHP lint · 0 inline styles | ✅ |

**Test hygiene:** `TEST*` accounts/course created then deleted by cascade.
Your real data verified intact afterwards — including the **5 marks you had
entered in CSC308** (they were never touched).

## A4. Why grades (A/B/C/D/F) are NOT in today's build

The engine produces **totals**; turning totals into letter grades needs the
grade bands your school uses (A = 70? 75? first-class boundaries?).
Those answers are still pending in `docs/grading-model.md` §6 —
ask your lecturer / check the portal. Day 7 builds the compilation step
the moment those numbers arrive. *Building a guess would mean rebuilding it.*

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why |
|---|---|---|---|
| 1 | `assessments.kind` column + backfill | `ALTER TABLE` + `UPDATE` | Engine needs to know each component's block |
| 2 | 4 files changed, 1 new (`student/results.php`), 1 docblock typo fixed | Written in repo | Day 6 features |
| 3 | Test data created then cascade-deleted | HTTP E2E run | Verification — your data untouched |
| 4 | No software installed | — | — |

---

# PART C — What YOU must do (clear steps)

## C1. Run the Day 6 test sheet (27 tests)

`docs/TESTSHEET-Day6.md` — Sections A (lecturer totals, 6), B (student results, 10),
C (calculation spot checks, 5), D (regression, 4).

**C2 in particular** is the big one: enter the portal-example marks
(att 8.75, practical 3, assignment 2.5, written 2.5, exam 0) and confirm
**16.75** — our system must match the real portal exactly.

## C2. Screenshots (2)

1. `day6-total-column.png` — score table with the new Total / 100 column
2. `day6-student-results.png` — student My Results page with the four blocks

## C3. Iteration log

`docs/iteration-log.md` — Day 6 entry written; add your screenshot note + tick what passed.

## C4. Commit and push

```powershell
cd C:\Users\elvis\GitHub\school-works
git status
git add .
git commit -m "Day 6: calculation engine - calculate_CA, live totals, student results page"
git push origin main
```
⚠️ `includes/db.php` must not appear in `git status`.

## C5. Portal homework (now blocking Day 7's grade bands)

1. **Grade bands** A/B/C/D/F thresholds (+ GPA scale if the school uses one)
2. Pass mark confirm (default 50)
3. Attendance: entered directly /10, or tracked as classes attended?

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 7** | Final compilation: CA subtotal + exam → final score · pass/fail per course · alerts for below-pass |
| Day 8 | Iteration 2 close: results overview for admin, edge cases, hardening |
| Day 9 | Iteration 3: CSV export, printable statements, below-pass alerts → **feature freeze** |
| Day 10 | **🚀 Deploy Checkpoint B**, testing pass, practical doc assembly, submit |

**Today's win:** marks now become numbers the school recognises —
attendance /10, CA /30, exam /60, total /100 — calculated the same way for the
lecturer's table and the student's results page, and always current.

**Reminder:** 🚀 **Deploy Checkpoint A** (free hosting) is still open —
if you haven't created the InfinityFree/ProFreeHost account, do it soon;
Day 10 should not be the first time we upload.

---

*End of Day 6 handover.*
