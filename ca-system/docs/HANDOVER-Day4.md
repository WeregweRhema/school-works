# Day 4 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 30 December 2026 (Day 4 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Spec v1.1 implemented — course availability, student self-enrollment, lecturer roster

---

# PART A — Everything that was done today (and why)

## A1. Why Day 4 changed direction (the portal lesson)

On Day 3 you showed the school portal and corrected two assumptions:

| We assumed (Day 3) | Your school actually does (v1.1) |
|---|---|
| Admin enrolls students into courses | **Admin publishes courses → students enroll themselves** |
| Lecturer dashboard = empty shell | **Assigned lecturer sees his enrolled students** |
| CA 40 + Exam 60 | **Attendance 10 + CA 30 (practical 10 + assignment 10 + written 10) + Exam 60 = 100** |

Both were recorded in `docs/spec.md` (Amendments v1.1) and `docs/grading-model.md`
*before* any code changed — document first, then build.

## A2. Database changes

| Change | Why |
|---|---|
| `courses.att_max` column added (default 10) | Attendance is a graded component in the CATUC rule |
| `courses.available` column added (0=draft, 1=published) | Drives student self-enrollment — the publish switch |
| Your ICT123 updated: `ca_max` 40 → **30** | Now correct: 10 + 30 + 60 = 100 |
| `db/schema.sql` updated | Fresh installs get the new structure (existing DB got `ALTER TABLE`) |

**No tables were dropped. Your data (Ngwa Jude, 4 students, ICT123, 2 enrollments) untouched.**

## A3. Files created / changed / deleted

| File | Change | What it does |
|---|---|---|
| `admin/courses.php` | **rewritten** | Form now Attend/CA/Exam with `sum = 100` validation · **Publish/Unpublish** button · Status column · new courses start as drafts |
| `admin/index.php` | edited | Old "Enroll students" quick action → "Publish courses" |
| `admin/_nav.php` | edited | Enrollment link removed |
| `admin/enroll.php` | **DELETED** | Admin enrollment no longer exists — students enroll themselves |
| `student/courses.php` | **new** | Browse published courses → **Enroll / Withdraw** |
| `student/_nav.php` | **new** | Dashboard · Available Courses |
| `student/index.php` | **rewritten** | Counts: courses available / my enrollments |
| `lecturer/index.php` | **rewritten** | Assigned courses + enrolled student counts + "View students" |
| `lecturer/students.php` | **new** | Roster: matricule, name, enrolled date — for ONE of his courses |
| `lecturer/_nav.php` | **new** | Dashboard · Course Roster |
| `assets/css/style.css` | edited | `.muted` utility class |

## A4. Security decisions in today's code (exam material)

1. **The student's identity comes from the session, never from the form.**
   `student/courses.php` looks up `students.id` from `$_SESSION['user_id']` — a student
   cannot enroll *someone else* by tampering with hidden fields.
2. **Course must be published to join:** `SELECT … WHERE id = ? AND available = 1` —
   enrolling in a draft course via a crafted request fails.
3. **Roster ownership check:** `WHERE id = ? AND lecturer_id = ?` (session user) —
   lecturer B opening `students.php?course=<A's course>` gets a calm
   *"not assigned to you"*, never another lecturer's students.
4. **Role guards unchanged:** student/lecturer/admin areas still return 403 across roles.
5. **No inline styles** — verified by project-wide search: 0 matches.

## A5. Verification performed (automated end-to-end, 15 checks)

| # | Check | Result |
|---|---|---|
| 1 | Course with 10+40+60 rejected | ✅ |
| 2 | Course 10+30+60 created as draft | ✅ |
| 3 | Publish toggle flips status | ✅ |
| 4 | Student sees published course | ✅ |
| 5 | Student does NOT see draft course | ✅ |
| 6 | Self-enrollment succeeds | ✅ |
| 7 | Duplicate enrollment blocked | ✅ |
| 8 | Withdraw works | ✅ |
| 9 | Lecturer dashboard shows course + student count | ✅ |
| 10 | Roster lists the enrolled student | ✅ |
| 11 | Lecturer blocked from another's course | ✅ |
| 12 | Student gets 403 on lecturer area | ✅ |
| 13 | Student gets 403 on admin area | ✅ |
| 14 | No stale links to deleted `enroll.php` | ✅ |
| 15 | All 18 PHP files lint clean | ✅ |

**Bug found & fixed during testing:** `admin/index.php` still linked to the deleted
`enroll.php` — caught by check 14 before you ever saw it. (This is why we test.)
**False alarm documented:** one initial "failure" was a bug in my *test script*
(dashboard shows counts, not student names — the roster page has names). Not every
failure is a code failure; verify what the test actually checks.

**Cleanup:** test accounts `TESTLEC` / `TESTSTU` and course `TEST404` were created
during testing and **deleted afterwards** — your data was never at risk.

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why |
|---|---|---|---|
| 1 | 2 columns added to `courses` table | `ALTER TABLE` via MySQL | `att_max` + `available` per spec v1.1 |
| 2 | ICT123 corrected to 10/30/60 | `UPDATE` | Match the confirmed CATUC rule |
| 3 | 10 PHP files created/changed, 1 deleted | Written in repo | Day 4 features |
| 4 | Test data created then removed | HTTP E2E run | Verification only |

*No new software installed. Nothing outside the repo + database was touched.*

---

# PART C — What YOU must do (clear steps)

## C1. Run the Day 4 test sheet (24 tests)

Open `docs/TESTSHEET-Day4.md` — sections:
- **A** Course rule + publish (admin, 6 tests)
- **B** Student self-enrollment (10 tests)
- **C** Lecturer roster (7 tests)
- **D** Day 3 regression (4 tests)

⚠️ Remember: Day 3 sheet **Section D (admin enrollment) is obsolete** — that flow was
intentionally removed. Re-publish ICT123 (A5) before testing B3.

## C2. Screenshots (3)

`docs/screenshots/`:
1. `day4-courses-publish.png` — Courses page with Publish button + 10/30/60
2. `day4-student-courses.png` — student's Available Courses with Enroll button
3. `day4-lecturer-roster.png` — Ngwa Jude's roster listing the 2 students

## C3. Iteration log

`docs/iteration-log.md` — Day 4 entry is written; add your screenshot note + tick what passed.

## C4. Commit and push

```powershell
cd C:\Users\elvis\GitHub\school-works
git status
git add .
git commit -m "Day 4: v1.1 - course publishing, student self-enrollment, lecturer roster, CATUC marks rule"
git push origin main
```
⚠️ `includes/db.php` must not appear in `git status`.

## C5. Portal homework (still open — `grading-model.md` §6)

1. Grade bands A/B/C/D/F + GPA scale
2. Pass mark (default 50)
3. Attendance: tracked as "7 of 8 classes" or entered directly?
4. Are the five components fixed for every course?

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 5** | Score entry: lecturer defines the 5 components, enters marks 0–max · **🚀 Deploy Checkpoint A — v0.1 LIVE** |
| Days 6–8 | Iteration 2: auto-recalculation, CA subtotal, final compilation, grade bands |
| Day 9 | Iteration 3: CSV export, student results view, below-pass alerts → **feature freeze** |
| Day 10 | **🚀 Deploy Checkpoint B**, testing pass, practical doc assembly, submit |

**Today's win:** the system now works the way your school works — admin publishes,
students choose, lecturers see their own students. The workflow matches the portal.

---

*End of Day 4 handover.*
