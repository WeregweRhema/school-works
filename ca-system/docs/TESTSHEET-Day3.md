# TEST SHEET — Day 3 (Admin CRUD)

**Run on:** ____________ · **Tester:** Weregwe · **System state:** blank (only `admin` exists)
**How to mark:** ✅ pass · ❌ fail (paste the exact error message to the AI — do not skip)

---

## Section A — Starting point

| # | Action | Expected | Result |
|---|---|---|---|
| A1 | Open `http://localhost/ca-system/` → log in `admin` / `CatucAdmin#2026` | Dashboard loads, counts **0 / 0 / 0 / 0** | ⬜ |
| A2 | Click **Courses** in the menu | *"No courses yet — create the first one above."* | ⬜ |
| A3 | Click **Enrollment** | *"No courses yet — create a course first"* with link | ⬜ |

## Section B — Users (F1/F4)

| # | Action | Expected | Result |
|---|---|---|---|
| B1 | **Users** → create a lecturer: your real lecturer's name, role `Lecturer`, password ≥8 chars | Green: *"Account created for …"* — row appears | ⬜ |
| B2 | Create a student (any matricule you choose) | Green success — 2 non-admin rows now | ⬜ |
| B3 | Create the **same matricule** again | Red: *"That matricule or email already exists."* — no duplicate row | ⬜ |
| B4 | Create with password `abc` | *"Password must be at least 8 characters."* — nothing saved | ⬜ |
| B5 | Create with **empty name** | *"Full name is required."* | ⬜ |
| B6 | Create with email `not-an-email` | *"Email address is not valid."* | ⬜ |
| B7 | Click **Deactivate** on your student | Status → `Inactive` (they can no longer log in) | ⬜ |
| B8 | Click **Reactivate** | Status → `Active` | ⬜ |
| B9 | Look at the **admin** row | **No Deactivate button** on it (protected) | ⬜ |

## Section C — Courses (F2)

| # | Action | Expected | Result |
|---|---|---|---|
| C1 | **Courses** page *before* any lecturer exists | Red alert: *"No lecturers yet — create a lecturer account first"* (link works) | ⬜ |
| C2 | Create course: CA `40` + Exam `40` | *"CA (40) + exam (40) must total 100 marks."* — not saved | ⬜ |
| C3 | Create course: CA `40` + Exam `60`, valid code/title/lecturer | Green success — row shows code, title, lecturer name, `40 / 60`, `50`, `0 students` | ⬜ |
| C4 | Create the **same code** again (same semester) | *"Course XX already exists this semester."* | ⬜ |
| C5 | Create with **pass mark 150** | *"Pass mark must be between 1 and 100 percent."* | ⬜ |

## Section D — Enrollment (F3)

| # | Action | Expected | Result |
|---|---|---|---|
| D1 | **Enrollment** → choose your course | *"No students enrolled yet"* empty state | ⬜ |
| D2 | Add your student → **Enroll** | Green: *"Student enrolled"* — appears in list, count 1 | ⬜ |
| D3 | Enroll the **same student** again | *"That student is already enrolled in this course."* | ⬜ |
| D4 | **Remove** the student | Green: *"Student removed"* — empty state returns | ⬜ |
| D5 | Enroll them again (leave your real data in place) | Back to 1 enrolled | ⬜ |

## Section E — Roles & security (F15)

| # | Action | Expected | Result |
|---|---|---|---|
| E1 | **Logout** → log in as your **lecturer** account | Lecturer dashboard loads; menu shows **only** Dashboard — no Users/Courses/Enrollment | ⬜ |
| E2 | While logged in as lecturer, type `http://localhost/ca-system/admin/users.php` in the address bar | **403** — *"Access denied. This area is for lecturer users only."* | ⬜ |
| E3 | As lecturer, visit `admin/courses.php` and `admin/enroll.php` directly | Both 403 | ⬜ |
| E4 | **Private window** (`Ctrl+Shift+N`) → `http://localhost/ca-system/admin/index.php` | Redirected to login page | ⬜ |
| E5 | Log in as your **student** → visit `student/index.php` | Student dashboard loads | ⬜ |
| E6 | As student, visit `admin/` or `lecturer/` directly | 403 / redirect — never another role's data | ⬜ |
| E7 | Log out → press **Back** (`Alt+←`) | Login page, dashboard does **not** reappear | ⬜ |

---

**Score:** ____ / 30 passed
**Failures (paste verbatim to AI):**

1.
2.
3.

**Sign-off:** ☐ All 30 pass → ready for Day 4
