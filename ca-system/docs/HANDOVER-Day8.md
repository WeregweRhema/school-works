# Day 8 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 3 January 2027 (Day 8 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Iteration 2 closes — admin results overview, grade-band readiness, hardening pass

---

# PART A — Everything that was done today (and why)

## A1. What was added

| File | What it does |
|---|---|
| `admin/results.php` | **NEW — read-only results overview.** Every course: students, marks complete, pass count, **below-pass count (red)**, release status. Summary box: courses, enrollments, courses released, results released. The admin *sees everything, edits nothing* — entering marks and releasing remain the lecturer's job. Courses whose components don't total 100 show *"marks ≠ 100"* instead of misleading numbers. |
| `admin/_nav.php`, `admin/index.php` | **Results** in the admin menu, quick-action row, and a **Released results** count on the dashboard. |
| `includes/functions.php` | **`grade_band()`** — the single shared function spec §5 requires. Its bands array is **empty and commented out** today because the school hasn't confirmed the thresholds (open Q2). Fill that one array (highest-first: A 70, B 60, …) and letters are computed **at release**, stored in `grade_letter`, shown on the student's box, and exported in Day 9's CSV — no other code changes anywhere. `release_course_grades()` now passes the letter through (NULL today). |
| `student/results.php` | Released box prints the stored letter when it exists, else the honest *"pending — bands not yet confirmed"*. |
| `lecturer/results.php` | **Drift gap fixed** (found during Day 8 review): previously only mark *changes* on already-released students triggered the recompile warning. Now a student who **becomes complete or newly enrolls after release** also triggers it — the snapshot can never silently miss someone. |

## A2. Hardening audit — what was checked and the verdicts

| Question | Verdict |
|---|---|
| Can a **deactivated** user still log in? | ❌ No — `attempt_login()` requires `active = 1`. **Proven by test today** (deactivated lecturer bounced). |
| Can **double-release** create duplicate results? | ❌ No — UPSERT on primary key (student, course). Tested: 2 presses = 2 rows. |
| **Withdraw → re-enroll**: do marks survive? | ✅ Yes, by design — scores belong to (assessment, student), not to the enrollment. Released box correctly disappears on withdraw (we delete the snapshot), and the lecturer gets the drift warning until he recompiles. |
| Can a student **inject HTML** via his name? | ❌ No — every output escaped (`htmlspecialchars`). Tested with a literal `<script>` name: page shows `&lt;script&gt;` as text. |
| Do roles stay sealed? | ✅ Lecturer → 403 on admin overview; student → 403; admin → 403 on lecturer results. |
| Are admin pages read-only? | ✅ Overview has no forms that mutate data. |

## A3. Verification performed (automated E2E, 14 checks — all pass)

Admin overview renders with release cells + correct totals · nav/quick-action/
dashboard count present · role 403s · double-release idempotent · letters NULL +
student "pending" text · withdraw→re-enroll lifecycle (marks persist, box gone,
drift warning fires) · XSS escaped · deactivated login blocked · unrelated
student's release untouched · 22/22 lint · 0 inline styles.

**Honest record — the 2 "failures" were my test's fault:** assertions hardcoded
expected total = 2, but the real total was 3 — **because you had released a real
CSC308 result while exploring**. The code was right; the test's picture of the
world was stale. Third time this lesson appears in the log: *verify the state
before believing a red test.*

**Cleanup:** all `TEST*` accounts/course cascade-deleted. Your data verified
afterwards: 11 users, 6 courses, 5 assessments, 5 scores, **1 released result
(yours) preserved**.

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why |
|---|---|---|---|
| 1 | 1 new PHP page, 4 files changed | Written in repo | Day 8 features |
| 2 | Test data created then cascade-deleted | HTTP E2E run | Verification — your data + your CSC308 release untouched |
| 3 | No software installed, no schema changes | — | `final_grades` already existed (frozen schema) |

---

# PART C — What YOU must do (clear steps)

## C1. Run the Day 8 test sheet (27 tests)

`docs/TESTSHEET-Day8.md` — Sections A (admin overview, 8), B (letters pending, 3),
C (hardening, 10), D (regression, 5).

## C2. Screenshots (2)

1. `day8-admin-overview.png` — the Results Overview table with your courses
2. `day8-hardening.png` — e.g. the deactivated-login error message or the drift warning

## C3. Commit and push

```powershell
cd C:\Users\elvis\GitHub\school-works
git status
git add .
git commit -m "Day 8: admin results overview, grade_band readiness, drift-on-new-complete fix"
git push origin main
```

## C4. 🚀 DEPLOY CHECKPOINT A — NOW 3 DAYS OVERDUE

This is the last warning before it becomes a Day-10 emergency:

1. Create **infinityfree.com** account (backup: profreehost.com)
2. Control panel → note **MySQL host, DB name, user, password**
3. Create empty DB → import `db/schema.sql` via phpMyAdmin
4. Upload `ca-system/` via File Manager / FTP (FileZilla)
5. Edit `includes/db.php` with the host's credentials + set `BASE_URL`
6. Visit the URL → log in as admin → **change admin password**
7. Tell me the live URL → goes into `docs/deployment.md`

Stuck anywhere → paste the exact error. That's what Checkpoint A is for.

## C5. Portal homework (only blocker left for letters)

Grade bands A/B/C/D/F · pass mark confirm (50) · attendance mechanics.

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 9** | Iteration 3: **CSV grade sheet (F10)**, student results polish (F14), full below-pass list (F11), regression sweep → **🚀 FEATURE FREEZE** |
| Day 10 | **Deploy Checkpoint B**, testing pass, practical doc assembly, submit |

**Today's win:** Iteration 2 is closed. The system survived a real hardening
audit — no privilege gaps, no duplicate releases, no injection, no ghost
results — and the grade-letter machinery waits on exactly one array.

---

*End of Day 8 handover.*
