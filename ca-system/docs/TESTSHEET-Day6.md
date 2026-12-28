# TEST SHEET — Day 6 (Calculation Engine: CA Totals)

**Run on:** ____________ · **Tester:** Weregwe
**System state:** your real data (11 users, 6 courses, CSC308 with components + marks)
**Mark:** ✅ pass · ❌ fail → paste the exact message to the AI

> Use **CSC308** (your course with the 5 CATUC components and marks entered),
> or any course where you're the lecturer with components at 100%.

---

## Section A — Lecturer: live totals in the score table

| # | Action | Expected | Result |
|---|---|---|---|
| A1 | Lecturer → **Enter Scores** → your course | New **Total / 100** column after the marks box, showing a bold number + `(n/5)` entered count | ⬜ |
| A2 | Check a student's total against hand math | `(marks/max × share of 100)` summed over all 5 components = the displayed number | ⬜ |
| A3 | Change one mark → **Save** | Total in the same table **changes immediately** — no other button to press | ⬜ |
| A4 | Enter marks in a *different* component (dropdown) | Same Total column — it always reflects **all** components, not just the open one | ⬜ |
| A5 | Components page (add a manual component first if you must, then delete it back to the CATUC 5) | Each row now shows a **Counts toward** column: `Attendance /10`, `CA /30`, or `Exam /60` | ⬜ |
| A6 | Set a contribution so the total ≠ 100% (edit one `weight_pct` in the DB, or skip) | Red: *"Total marks: X — must total 100 before totals count"* + **Fix components** link; Total shows `—` | ⬜ |

## Section B — Student: My Results page

| # | Action | Expected | Result |
|---|---|---|---|
| B1 | Logout → login as a student **enrolled in that course** → menu | Dashboard · Available Courses · **My Results** (new) | ⬜ |
| B2 | **My Results** | Course heading; rows: **Attendance /10**, **CA /30**, **Final Exam /60**, **Total /100** with your numbers | ⬜ |
| B3 | Compare with the portal example | Attendance block shows the /10 figure (e.g. 8.75), CA shows the /30 subtotal (e.g. 8.00), exam /60, total = sum | ⬜ |
| B4 | Percent column | `total%` shown in the Total row | ⬜ |
| B5 | Footer of each course | Lecturer name · pass mark 50% · "grades released after final compilation" | ⬜ |
| B6 | **Lecturer corrects a mark → student reloads** | New total appears immediately (derived, never stored) | ⬜ |
| B7 | Student with **no enrollments** | *"You are not enrolled in any course yet."* | ⬜ |
| B8 | Course with marks ≠ 100 total | Gate: *"Components not finalised (marks add up to X, not 100) — totals appear when they reach 100."* | ⬜ |
| B9 | Course with 0 marks entered | *"No marks entered yet for this course."* | ⬜ |
| B10 | Student visits `lecturer/scores.php` directly | **403** | ⬜ |

## Section C — Calculation correctness (spot checks)

| # | Action | Expected | Result |
|---|---|---|---|
| C1 | One component only entered (e.g. Attendance 8.75, rest blank) | Attendance 8.75, CA 0.00, Exam 0.00, **Total 8.75** — un-entered components count as 0, not hidden | ⬜ |
| C2 | All entered: att 8.75, practical 3, assignment 2.5, written 2.5, exam 0 | **8.75 + 8.00 + 0.00 = 16.75** (matches your portal screenshot) | ⬜ |
| C3 | Correct practical 3 → 5, save | Total becomes **18.75** everywhere (lecturer table AND student page) | ⬜ |
| C4 | Decimal mark (7.5) | Totals show 2 decimals (`number_format`), no rounding drift | ⬜ |
| C5 | Delete a component (components page) | Its marks vanish from totals — no orphaned contribution | ⬜ |

## Section D — Regression

| # | Action | Expected | Result |
|---|---|---|---|
| D1 | Score save validation (15/10, −3, abc) | Still rejected exactly as Day 5 | ⬜ |
| D2 | Assessment dropdown switching | Still works after Day 5 fix (hard-refresh first) | ⬜ |
| D3 | Student self-enroll/withdraw | Unchanged | ⬜ |
| D4 | Lecturer foreign-course block | Still "not assigned to you" | ⬜ |

---

**Score:** ____ / 27 passed · **Failures:**

1.
2.

**Sign-off:** ☐ All pass → push Day 6
