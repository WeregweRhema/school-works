# Day 5 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 31 December 2026 (Day 5 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Score entry — the page lecturers will actually use daily · 🚀 Deploy Checkpoint A

---

# PART A — Everything that was done today (and why)

## A1. Two new lecturer pages

| File | Requirement | What it does |
|---|---|---|
| `lecturer/assessments.php` | **F6** | Define what the course is marked on. **One-click "standard CATUC set"** inserts Attendance 10, Practical 10, Assignment 10, Written CA 10, Final Exam 60 (weights = 10+10+10+10+60 = 100%). Manual add protected: weights **cannot exceed 100%**, duplicate names blocked, delete warns it removes entered marks. Every action ownership-checked. |
| `lecturer/scores.php` | **F7, F16** | The marks table: pick course → pick assessment → type raw marks per student → **Save**. Validation: numeric, 0…max, all-or-nothing transaction. Blank box = keep current mark. Decimal marks allowed (7.5 → 7.50). Live counter `1/1 entered`. |

Plus: lecturer nav now has **Dashboard · Enter Scores · Components · Course Roster**;
dashboard rows got an **Enter scores** button; roster links straight to score entry.

## A2. The three design decisions worth understanding

1. **UPSERT, not INSERT** — `INSERT … ON DUPLICATE KEY UPDATE marks = …`
   The `scores` table has a unique key on `(assessment_id, student_id)`, so saving the
   same student twice **updates the one row**. That's why re-saving can never create
   ghost duplicates — proven by test T7b (row count stayed `1` in the database).
2. **All-or-nothing saves** — every mark on the page is validated first; if *one* value
   is out of range, **nothing** is written (transaction rollback). A half-saved marks
   sheet would be worse than an error message.
3. **Blank ≠ zero** — an empty box leaves the stored value alone. Zero is entered
   explicitly as `0`. Confusion between "not marked yet" and "scored zero" is a classic
   grades-system bug; the UI avoids it.

## A3. Verification performed (automated E2E, 16 checks — all pass)

| Check | Result |
|---|---|
| One-click adds exactly 5 CATUC components | ✅ |
| Weights total displays 100 / 100% | ✅ |
| Re-clicking adds nothing (no duplicates) | ✅ |
| Manual add over 100% blocked | ✅ |
| Entry table renders with student + correct max | ✅ |
| Save works, message shown | ✅ |
| **Re-save → still exactly 1 row, value updated** (checked in DB) | ✅ |
| 15 for max 10 rejected · −3 rejected · `abc` rejected | ✅ |
| Rejected saves leave the stored mark untouched | ✅ |
| Blank box keeps existing mark + warns | ✅ |
| Decimal 7.5 stored as 7.50 | ✅ |
| Foreign lecturer blocked on save **and** on components page | ✅ |
| Entered counter correct | ✅ |

**Test hygiene:** all `TEST*` accounts/course created during testing were deleted by
cascade afterwards. **Your real data — entered while testing was running — was never
touched** (verified: 11 users, 6 courses, 5 enrollments all intact).

**Lint:** 20/20 PHP files clean · **0 inline styles** (styleguide rule holds).

## A4. One false alarm, honestly recorded

Test T6 initially reported a failure — investigation showed it was a **bug in my test
script** (a malformed PowerShell hashtable threw before the request was sent), not in
the app. Re-run cleanly (T16): save message and decimals both correct. *Not every red
test means broken code — read the error before believing the result.*

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why |
|---|---|---|---|
| 1 | 2 new PHP pages + nav/button edits | Written in repo | Day 5 features |
| 3 new CSS utilities | `.mark-input`, `.mt-20`, `.alert-inline` | Keep zero-inline-style rule |
| 2 | Test data created then cascade-deleted | E2E run | Verification only — your data untouched |
| 3 | No software installed | — | — |

---

# PART C — What YOU must do (clear steps)

## C1. Run the Day 5 test sheet (27 tests)

`docs/TESTSHEET-Day5.md` — Sections A (components, 9), B (score entry, 14), C (regression, 4).
Use a course where **you are the assigned lecturer with enrolled students**.

## C2. Screenshots (3)

1. `day5-components.png` — the 5 CATUC components with *Weights total: 100 / 100%*
2. `day5-score-entry.png` — marks table with your students
3. `day5-saved.png` — after save, showing `1 mark(s) saved` + counter

## C3. Commit and push

```powershell
cd C:\Users\elvis\GitHub\school-works
git status
git add .
git commit -m "Day 5: score entry - component definitions, marks table, upsert, validation"
git push origin main
```

## C4. 🚀 DEPLOY CHECKPOINT A — get v0.1 LIVE (end of Day 5 / tomorrow morning)

**Goal:** prove the free host works *before* we build Iteration 2 on top of it.
Never deploy for the first time on submission day.

1. **Create the account** (if not done on Day 1): https://infinityfree.com (first choice)
   or https://profreehost.com (backup). Two different members ideally — insurance.
2. In the host's control panel, note: **control-panel URL, MySQL host (often NOT
   `localhost`!), database name, DB user, DB password**
3. Create an **empty MySQL database** in the panel
4. Import `db/schema.sql` via the host's phpMyAdmin
5. Upload files via the host's **File Manager or FTP** (FileZilla) — free hosts usually
   have no `git push`. Upload the whole `ca-system/` folder.
6. On the server, edit `includes/db.php` with the **host's** DB credentials, and set
   `BASE_URL` to the app's path (e.g. `''` if at domain root, `'/ca-system'` in a folder)
7. Visit the live URL → log in as admin → **change the admin password**
8. Record the live URL in `docs/deployment.md`

⚠️ If you get stuck at any step, paste the exact error/screen — deployment surprises
are normal (that's why Checkpoint A exists on Day 5, not Day 10).

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 6** | Iteration 2 begins: `calculate_CA()` — CA subtotal + running totals from raw scores |
| Days 7–8 | Auto-recalculation, grade bands, final compilation (CA + exam → grade) |
| Day 9 | Iteration 3: CSV export, student results view, below-pass alerts → **feature freeze** |
| Day 10 | **🚀 Checkpoint B** (final upload), testing pass, practical doc assembly, submit |

**Today's win:** Iteration 1 is functionally complete — login, roles, courses,
self-enrollment, components, and **marks actually being entered**. The system is usable.

---

*End of Day 5 handover.*
