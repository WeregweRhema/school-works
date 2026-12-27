# TEST SHEET — Day 4 (Availability, Self-Enrollment, Lecturer Roster)

**Run on:** ____________ · **Tester:** Weregwe
**System state:** your real data (Ngwa Jude, ICT123, 4 students)
**Mark:** ✅ pass · ❌ fail → paste the exact message to the AI

> 📌 Day 3 test sheet **Section D is obsolete** — admin enrollment was replaced by
> student self-enrollment (spec v1.1). Sections A–C and E of Day 3 still stand.

---

## Section A — Course rule + availability (admin)

| # | Action | Expected | Result |
|---|---|---|---|
| A1 | Log in `admin` → **Courses** | ICT123 shows **10 / 30 / 60**, Status = **Draft**, button **Publish** | ⬜ |
| A2 | Create course with Attend 10 + CA 40 + Exam 60 (total 110) | *"Attendance (10) + CA (40) + exam (60) must total 100 marks."* | ⬜ |
| A3 | Create course with Attend 10 + CA 30 + Exam 60 | Green: *"...created as a draft. Publish it when students should see it."* | ⬜ |
| A4 | Click **Publish** on ICT123 | Status → **Available**, button → **Unpublish** | ⬜ |
| A5 | Click **Unpublish** | Back to **Draft** (re-publish it after — students need it) | ⬜ |
| A6 | Admin menu | Shows Dashboard · Users · Courses — **no Enrollment entry** | ⬜ |

## Section B — Student self-enrollment

| # | Action | Expected | Result |
|---|---|---|---|
| B1 | Logout → log in as a **student** (e.g. 521325) → menu | Dashboard · **Available Courses** | ⬜ |
| B2 | Dashboard counts | "Courses available" = number of *published* courses; "My enrollments" = correct | ⬜ |
| B3 | **Available Courses** (with ICT123 published) | ICT123 listed with **Enroll** button | ⬜ |
| B4 | Unpublish ICT123 (admin) → student reloads | Draft course **disappears** from the list (unless already enrolled) | ⬜ |
| B5 | Re-publish → student clicks **Enroll** | Green *"Enrolled successfully"* — status → **My course**, button → **Withdraw** | ⬜ |
| B6 | (Can't double-enroll via UI — but try Back+resubmit if you like) | *"You are already enrolled in that course."* | ⬜ |
| B7 | Click **Withdraw** | Green *"Withdrawn"* → Enroll button returns | ⬜ |
| B8 | Enroll again (leave enrolled) | Back to My course | ⬜ |
| B9 | Student visits `admin/courses.php` directly | **403** | ⬜ |
| B10 | Student visits `lecturer/index.php` directly | **403** | ⬜ |

## Section C — Lecturer sees his students (the v1.1 requirement)

| # | Action | Expected | Result |
|---|---|---|---|
| C1 | Logout → log in as **Ngwa Jude** (`12A`) | Dashboard: **My courses = 1** (ICT123), **Students = 2** | ⬜ |
| C2 | Course row | Shows `10 / 30 / 60`, student count, **View students** button | ⬜ |
| C3 | Click **View students** (roster) | Lists the 2 enrolled students: matricule, name, enrolled date | ⬜ |
| C4 | Roster header | `ICT123 — Information Technology · 2 student(s) · marks scheme 10 / 30 / 60` | ⬜ |
| C5 | Type `lecturer/students.php?course=999` (nonexistent) | *"Choose a course from the dashboard — or that course is not assigned to you."* | ⬜ |
| C6 | Log in as **another lecturer** (create one temporarily) → open Ngwa Jude's course roster | Same "not assigned to you" message — **never sees another lecturer's students** | ⬜ |
| C7 | Lecturer menu | Dashboard · Course Roster — **no admin menu, no student menu** | ⬜ |

## Section D — Regression (Day 3 still works)

| # | Action | Expected | Result |
|---|---|---|---|
| D1 | Admin → create user with duplicate matricule | *"already exists"* (unchanged) | ⬜ |
| D2 | Admin → create user with password `abc` | *"at least 8 characters"* (unchanged) | ⬜ |
| D3 | Logout → Back button | Login page, no resurrected session | ⬜ |
| D4 | Private window → `admin/index.php` | Redirected to login | ⬜ |

---

**Score:** ____ / 24 passed · **Failures:**

1.
2.

**Sign-off:** ☐ All pass → push Day 4
