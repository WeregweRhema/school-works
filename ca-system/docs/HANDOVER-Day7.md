# Day 7 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 2 January 2027 (Day 7 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Final compilation (F9) — marks become official results, pass/fail, release to students

---

# PART A — Everything that was done today (and why)

## A1. The two kinds of "result" (the key idea today)

| Live results (Day 6) | Released results (Day 7, NEW) |
|---|---|
| Derived on every page load | **Snapshot** written into `final_grades` when the lecturer presses **Release** |
| Always current | Frozen at release time — the *official* result |
| Visible to lecturer + student | Visible to student as **"Final result released …"** |

**Why both?** Live numbers are perfect while marks are being entered. But a
school result must be *official*: released on a date, stable, and visible to
the student only when the lecturer says so (spec **F14**). The snapshot also
lets us detect drift — if a lecturer changes a mark after releasing, the
Results page shouts *"Marks changed since release — press Recompile."*

## A2. What was added

| File | What it does |
|---|---|
| `includes/functions.php` | **`course_results()`** — every enrolled student with live totals + completeness + pass/fail vs the course pass mark. **`release_course_grades()`** — idempotent UPSERT into `final_grades`: `ca_total` (attendance + CA blocks), `exam_score` (/60 block), `final_score` (percent), `grade_letter` **NULL until the school confirms the bands**. **Half-marked students are skipped** — a partial sheet is never "final". Plus `released_grades()` and `withdraw_course_grades()`. |
| `lecturer/results.php` | **NEW page** — the compiled sheet: Att / CA / Exam blocks, Total /100, **Pass/Fail** status, fail rows tinted, summary counts, red **below-pass alert** listing who is under the pass mark (basic **F11**), and **Release / Recompile / Withdraw** buttons. Ownership checked on the page *and* on both POST actions (F15). |
| `student/results.php` | **Released result box** (F14): *"Final result released 2 Jan 2027 — 65.00 / 100 · PASS (pass mark 50) · Grade letter: pending — bands not yet confirmed."* New **Status row**: live Pass/Fail, or `marks incomplete (1/5)`. |
| `student/courses.php` | Withdrawing a course now also deletes the student's released row — **no ghost results** after leaving a course. |
| `lecturer/_nav.php`, `lecturer/index.php` | **Results** added to menu + a Results button on each dashboard row. |
| `assets/css/style.css` | `.status`, `.status-pass`, `.status-fail`, `.row-fail` — four small classes, no inline styles. |

## A3. Decisions worth understanding (exam material)

1. **Incomplete students are skipped on release.** 4 of 5 marks entered is
   *not* a final result. The table shows `4/5 marks` and release counts them
   as *skipped* — never silently compiled as if complete.
2. **`ca_total` = attendance + CA (everything before the exam).** The frozen
   `final_grades` schema has no attendance column (it predates the v1.1
   10+30+60 rule), so the non-exam block goes into `ca_total`. Invariant:
   `ca_total + exam_score = final_score` out of 100. Documented in code.
3. **`grade_letter` stays NULL.** The column exists (A/B/C/D/F) but the
   bands are still unconfirmed (open Q2). An honest NULL beats a guessed
   grade — the student box says *"pending — bands not yet confirmed"*.
4. **Release is an UPSERT.** Pressing it twice recompiles the same rows —
   duplicates are structurally impossible (primary key student+course).

## A4. Verification performed (automated E2E, 13 checks — all pass)

| Check | Result |
|---|---|
| Results page: PASS status, FAIL status, tinted fail row | ✅ |
| Summary: 3 enrolled · 2 complete · 1 passed · 1 below | ✅ |
| Below-pass alert lists `TESTFAIL (42.00)` | ✅ |
| Incomplete student shows `1/5 marks`, excluded from release | ✅ |
| Release → *"2 compiled, 1 skipped"* | ✅ |
| Snapshots in DB exactly `39.00 / 26.00 / 65.00` and `29.00 / 13.00 / 42.00`; `grade_letter` NULL; only 2 rows | ✅ |
| PASS student sees released box 65.00 · FAIL student sees box + live Fail · partial student sees no box | ✅ |
| Change a mark after release → **drift warning** appears | ✅ |
| Recompile → snapshot 69.00, warning gone | ✅ |
| Weights ≠ 100 → release **refused** with clear error | ✅ |
| Withdraw → 0 rows, student box gone | ✅ |
| Foreign lecturer blocked on page + POST · student gets 403 | ✅ |
| 21/21 lint · 0 inline styles · all TEST* data deleted, real data intact | ✅ |

**Two false alarms honestly recorded** (both were *test* bugs, not code bugs):
T5/T7 searched for `· PASS` in raw HTML while the source correctly emits
`&middot; PASS` — verified by grep and by the exact snapshot numbers. **Lesson:
before "fixing" code, verify what the test actually matched.**

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why |
|---|---|---|---|
| 1 | `final_grades` table used for the first time | Already in frozen schema — no DDL needed | F9/F14 release mechanism |
| 2 | 1 new page, 4 files changed | Written in repo | Day 7 features |
| 3 | Test data created then cascade-deleted | HTTP E2E run | Verification — your data untouched |
| 4 | No software installed | — | — |

---

# PART C — What YOU must do (clear steps)

## C1. Run the Day 7 test sheet (26 tests)

`docs/TESTSHEET-Day7.md` — Sections A (results table, 10), B (release, 11),
C (security + regression, 5). Use a course where you're the lecturer with
entered marks (CSC308 works).

## C2. Screenshots (3)

1. `day7-results.png` — Results table with Pass/Fail + below-pass alert
2. `day7-released.png` — released banner + Recompile/Withdraw buttons
3. `day7-student-final.png` — student's *"Final result released"* box

## C3. Iteration log

`docs/iteration-log.md` — Day 7 entry written; add your screenshot note + ticks.

## C4. Commit and push

```powershell
cd C:\Users\elvis\GitHub\school-works
git status
git add .
git commit -m "Day 7: final compilation - course results page, release/recall, pass-fail, below-pass alerts"
git push origin main
```
⚠️ `includes/db.php` must not appear in `git status`.

## C5. Portal homework (still the only blocker — now for LETTER grades)

1. **Grade bands** A/B/C/D/F thresholds (+ GPA if used) → unlocks `grade_letter`
2. Pass mark confirm (we default **50**)
3. Attendance mechanics (entered /10 vs classes attended)

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 8** | Iteration 2 closes: admin results overview, `grade_band()` if bands arrive, edge-case hardening (withdraw-after-release, re-enroll), **Deploy Checkpoint A** if still open |
| Day 9 | Iteration 3: CSV export (F10), student results polish (F14), full below-pass alert list (F11) → **feature freeze** |
| Day 10 | **🚀 Deploy Checkpoint B**, testing pass, practical doc assembly, submit |

**Today's win:** the system now has a complete academic lifecycle — marks
entered → totals derived → results compiled → **released officially** →
student sees a pass/fail result. That's the core of what the school portal does.

**⚠️ Deploy Checkpoint A is now 2 days overdue** — create the free hosting
account (infinityfree.com) before Day 9, not on submission day.

---

*End of Day 7 handover.*
