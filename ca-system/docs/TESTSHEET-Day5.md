# TEST SHEET — Day 5 (Assessment Components + Score Entry)

**Run on:** ____________ · **Tester:** Weregwe
**System state:** your real data (11 users, 6 courses, 5 enrollments)
**Mark:** ✅ pass · ❌ fail → paste the exact message to the AI

> Pick any course where **you are the assigned lecturer and students are enrolled**
> (e.g. one of your published courses). Log in as **that lecturer**.

---

## Section A — Assessment components

| # | Action | Expected | Result |
|---|---|---|---|
| A1 | Lecturer menu | Dashboard · **Enter Scores** · **Components** · Course Roster | ⬜ |
| A2 | **Components** → choose your course | *"No components defined yet"* + **Add standard CATUC components** button | ⬜ |
| A3 | Click the standard button | Green: *"Added 5 component(s)"* — table: Attendance 10/10, Practical 10/10, Assignment 10/10, Written CA 10/10, Final Exam 60/60 | ⬜ |
| A4 | Marks indicator | **Total marks: 100 / 100** (no red warning) | ⬜ |
| A5 | Click the standard button **again** | *"The standard components already exist."* — no duplicate rows | ⬜ |
| A6 | Add component worth 20 (total already 100) | *"Marks would exceed 100..."* — not saved | ⬜ |
| A7 | Add component `Quiz 1`, max 5, marks of 100 = 5 | Green success — appears in table, total shows **100 / 100%**? → actually blocked at 100; delete a component first if you want room | ⬜ |
| A8 | Delete a component | Green: *"Component and its entered marks deleted."* — row gone | ⬜ |
| A9 | Open components as **another lecturer** for that course | *"That course is not assigned to you."* | ⬜ |

## Section B — Score entry (the hot part)

| # | Action | Expected | Result |
|---|---|---|---|
| B1 | **Enter Scores** → choose the course | Assessment dropdown (5 components, each showing *max* and *worth of 100*), student row(s), **0/N entered** | ⬜ |
| B2 | Pick **Assignment** (max 10) → type `8` for a student → **Save scores** | Green: *`1 mark(s) saved for "Assignment"`* | ⬜ |
| B3 | Reload the page | The `8` is still in the box (persisted) | ⬜ |
| B4 | Change to `9` → Save | Green again — **still exactly one row** for that student (check: no duplicate lines anywhere) | ⬜ |
| B5 | Enter `15` for max 10 → Save | *"Marks for student …: 15 must be between 0 and 10."* — **nothing saved** (old value intact) | ⬜ |
| B6 | Enter `-3` → Save | Same rejection | ⬜ |
| B7 | Enter `abc` (paste into the box) → Save | *"… is not a number."* | ⬜ |
| B8 | Leave box **empty** → Save | *"Enter at least one mark…"* warning — and the stored mark is **unchanged** | ⬜ |
| B9 | Enter `7.5` (decimal) → Save | Saved as `7.50` — decimal marks allowed | ⬜ |
| B10 | Dropdown switches assessment | Table reloads for that component with its own max and its own stored marks | ⬜ |
| B11 | Counter | `1/1 entered` updates as you enter marks | ⬜ |
| B12 | Lecturer **without** the course → POST save to it | *"That course is not assigned to you."* — nothing written | ⬜ |
| B13 | Course with **no students** | *"No students enrolled yet"* empty state | ⬜ |
| B14 | Course with **no components** | *"No assessment components yet — define them first"* with link | ⬜ |

## Section C — Regression

| # | Action | Expected | Result |
|---|---|---|---|
| C1 | Student login → Available Courses | Enroll/Withdraw still work | ⬜ |
| C2 | Roster page | Students listed + *"Enter marks for this course →"* link | ⬜ |
| C3 | Dashboard row | **Enter scores** + **View students** buttons | ⬜ |
| C4 | Logout → Back | Login page | ⬜ |

---

**Score:** ____ / 27 passed · **Failures:**

1.
2.

**Sign-off:** ☐ All pass → push Day 5 + Deploy Checkpoint A
