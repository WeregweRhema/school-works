# Day 3 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 29 December 2026 (Day 3 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Iteration 1 — Admin CRUD (users, courses, enrollment) + sample data

---

# PART A — Everything that was done today (and why)

## A1. New pages (4 files)

| File | Requirement | What it does |
|---|---|---|
| `admin/users.php` | **F1, F4** | Create accounts (matricule, name, email, role, initial password), list all accounts, deactivate/reactivate. Admin account itself can never be deactivated. |
| `admin/courses.php` | **F2** | Create courses (code, title, lecturer, CA/exam marks, pass %, semester), list courses with enrolled-student counts. Blocks creation until a lecturer exists (with a link to fix it). |
| `admin/enroll.php` | **F3** | Pick a course → see enrolled students → add/remove students. Shows clear empty states at every step (no course → no students → everyone enrolled). |
| `admin/_nav.php` | — | Shared sub-navigation (Dashboard · Users · Courses · Enrollment) with the active page highlighted in gold — included by every admin page. |

## A2. Dashboard upgraded (`admin/index.php`)

Was an empty placeholder. Now shows:
- **Live counts** — lecturers, students, courses, enrollments (real SQL `COUNT` queries)
- **Quick-action table** linking to the three admin pages

## A3. Sample data file (`db/seed-sample.sql`)

Creates realistic demo data so testing and screenshots aren't empty:
- 1 lecturer: **Dr. Nchufor R.** (`drnchuforr3052`)
- 3 students: **Ndi Rosine** (464224), **Kwaha Eric** (464231), **Tabe Mbella** (464245)
- 1 course: **CSC 204 — Data Structures** (CA 40 / Exam 60, pass 50%)
- All 3 students enrolled
- 3 assessments with weights 10% / 20% / 70% (ready for Day 4 score entry and Day 6 weights)

All sample accounts share password **`CatucAdmin#2026`** (demo only — never on production).

## A4. Design rule enforced (again)

While writing the admin forms I initially used **inline `style=""` attributes** — which our own styleguide forbids. Caught it, added proper utility classes to `style.css` (`.form-row`, `.h3`, `.hint`, `.btn-sm`, `.narrow`, `.inline-form`, `.w-320`, `.mb-24`, `.mb-32`), and removed **every** inline style. Verified with a project-wide search: **0 matches**.

**Lesson repeated from Day 2:** the slop checklist is checked *before* commit, not after.

## A5. Code patterns used (what to reuse when writing your own pages)

Every admin page follows the same 5-part skeleton — copy this structure:

```php
require __DIR__ . '/../includes/db.php';       // 1. config + PDO
require __DIR__ . '/../includes/auth.php';     // 2. session + guards
require __DIR__ . '/../includes/functions.php';
require_role('admin');                         // 3. authorization FIRST
// 4. handle POST (validate → act → set $errors/$success)
// 5. fetch data for display
$page_title = '...';
require __DIR__ . '/../includes/header.php';   // 6. render shell
require __DIR__ . '/_nav.php';
// ... page body using $errors, $success, tables ...
require __DIR__ . '/../includes/footer.php';
```

Security details worth understanding:
- **Every output passes through `htmlspecialchars()`** — prevents XSS (someone's name can't inject script tags)
- **Every SQL value goes through prepared statements** (`?` placeholders) — prevents SQL injection
- **Validation runs before any database write**; failures produce calm, specific messages
- **Duplicate keys (MySQL error 1062)** are caught and translated to human messages ("That matricule already exists"), never shown raw

## A6. Verification performed

| Check | Result |
|---|---|
| `php -l` on all PHP files | ✅ 15/15 OK |
| Project-wide search for `style="` | ✅ 0 matches (styleguide rule holds) |
| Files linted count | 15 PHP files total |

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why |
|---|---|---|---|
| 1 | **4 new PHP pages + 1 SQL seed file** | Written into the repo | Day 3 deliverables (F1–F3) |
| 2 | **`style.css` extended** | 10 new utility classes | Forms/headings styled without inline styles |
| 3 | **Backup of Day 2 state** | Git commit history (if you pushed Day 2) | Rollback safety |

*No new software installed today. Nothing outside the repo was changed.*

---

# PART C — What YOU must do (clear steps)

## C1. Seed the sample data (needed for testing)

1. Open `http://localhost/phpmyadmin`
2. Click **catuc_ca** in the left sidebar
3. Click the **Import** tab (top)
4. Choose File → `C:\Users\elvis\GitHub\school-works\ca-system\db\seed-sample.sql`
5. Click **Go**
6. **Success check:** click `users` table → you should see **5 rows** (admin + 1 lecturer + 3 students)

*If you get "duplicate entry" errors — you ran it twice. That's fine; the data is already there.*

## C2. Run the Day 3 test script (do these in order)

Log in as `admin` / `CatucAdmin#2026`, then:

| # | Action | Expected |
|---|---|---|
| 1 | Dashboard loads | Counts show: 1 lecturer, 3 students, 1 course, 3 enrollments (after C1) |
| 2 | **Users** page → create a student: matricule `464250`, name `Test Student`, role Student, password `Password123` | Green: *"Account created for Test Student (464250)"* — appears in the table |
| 3 | Create the **same matricule** again | Calm error: *"That matricule or email already exists."* |
| 4 | Create account with password `abc` (too short) | *"Password must be at least 8 characters."* — nothing saved |
| 5 | Click **Deactivate** on Test Student | Status → Inactive (reactivate it after) |
| 6 | **Courses** page → try creating a course with CA 40 + Exam 40 | *"CA (40) + exam (40) must total 100 marks."* |
| 7 | Create `CSC 205 — Operating Systems`, lecturer Dr. Nchufor, CA 40, Exam 60 | Green success — appears in table with 0 students |
| 8 | **Enrollment** → choose CSC 204 | Shows 3 enrolled students (Rosine, Eric, Mbella) |
| 9 | Add `Test Student` to CSC 204 → then **Remove** them | Both actions confirm with green messages |
| 10 | **Logout → log in as lecturer** `drnchuforr3052` / `CatucAdmin#2026` | Lecturer dashboard — and the **Users/Courses/Enrollment menu is gone** (admin-only) |
| 11 | In private window (`Ctrl+Shift+N`) visit `http://localhost/ca-system/admin/users.php` | Redirected to login |

**Any failure → paste the exact message to me.**

## C3. Screenshots (name them exactly)

Save into `ca-system/docs/screenshots/`:
1. `day3-users.png` — Users page with the accounts table
2. `day3-courses.png` — Courses page with CSC 204 listed
3. `day3-enroll.png` — Enrollment page showing the 3 students

## C4. Iteration log entry

`docs/iteration-log.md` → fill the **Day 3** section (it's pre-written with the plan — add your screenshots note and confirm each item).

## C5. Commit and push (your commands)

```powershell
cd C:\Users\elvis\GitHub\school-works
```
```powershell
git status
```
```powershell
git add .
```
```powershell
git commit -m "Day 3: admin CRUD - users, courses, enrollment, sample data"
```
```powershell
git push origin main
```
⚠️ Check `git status` output: `includes/db.php` must **NOT** appear (it's gitignored).

## C6. 🔒 Milestone: spec freezes today

Per `docs/spec.md` §7: after Day 3, any new requirement goes to the **backlog** and only gets built if all iterations finish early. Tell your group: *the requirements list is now closed.*

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 4** | Score entry page for lecturers (assessments + raw scores, validation 0–max) |
| **Day 5** | Iteration 1 polish + demo → `git tag v0.1` → **🚀 Deploy Checkpoint A** (v0.1 LIVE) |
| Days 6–8 | Iteration 2: weights enforcement, `calculate_CA()`, grade bands, final compilation |
| Day 9 | Iteration 3: CSV export, student results, alerts → **feature freeze** |
| Day 10 | **🚀 Deploy Checkpoint B**, testing pass, practical doc assembly, submit |

**Today's win:** the system now has *data* — real CRUD, real validation, real role separation. It's no longer a login demo; it's an application.

---

*End of Day 3 handover.*
