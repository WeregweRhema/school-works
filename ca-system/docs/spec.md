# Spec — CATUC Continuous Assessment (CA) System

| | |
|---|---|
| **Version** | v1.0 DRAFT |
| **Date** | 27 December 2026 (Day 1) |
| **Author** | Project group — awaiting lecturer confirmation |
| **Courses** | Introduction to SWE · Web Technologies |
| **Status** | ⏳ To be confirmed by lecturer before Day 1 ends |

---

## 1. Purpose

A web application that tracks, calculates and updates student Continuous Assessment
grades progressively across an academic term — replacing manual spreadsheet
calculation with automatic, on-entry recalculation.

**Two meanings of "iterative" (both required by the brief):**
1. **Iterative grading** — scores are entered over time; totals recalculate on every entry.
2. **Iterative development** — the software is built and released in staged versions (v0.1 → v0.2 → v0.3).

## 2. Users and roles

| Role | Sees | Can do |
|------|------|--------|
| **Admin** | Everything | Manage users, courses, enrollment |
| **Lecturer** | Own courses only | Define assessments & weights, enter/edit scores, view alerts, export |
| **Student** | Own records only | View CA totals, breakdown, standing, final grades |

## 3. Functional requirements

| ID | Requirement | Role | Iteration |
|----|-------------|------|-----------|
| F1 | Create/edit/deactivate lecturer & student accounts | Admin | I1 |
| F2 | Create courses and assign lecturers | Admin | I1 |
| F3 | ~~Admin enrolls students~~ **Replaced by v1.1:** courses are published as *available*; **students self-enroll**; enrolled students appear on the assigned lecturer's dashboard | Student / Admin | I1 |
| F4 | View all users; reset passwords | Admin | I1 |
| F5 | Log in; see only assigned courses | Lecturer | I1 |
| F6 | Define assessments per course with **weights** (must sum to 100%) | Lecturer | I2 |
| F7 | Enter/edit raw scores per student per assessment | Lecturer | I1 |
| F8 | **Automatic recalculation** of CA total + weighted % on every save | System | I2 |
| F9 | Enter final exam score → final compilation (CA + exam → final grade + letter) | Lecturer | I2 |
| F10 | Downloadable **CSV grade sheet** per course | Lecturer | I3 |
| F11 | Below-pass-mark alert list | Lecturer | I3 |
| F12 | Log in; view only own records | Student | I1 |
| F13 | View current CA total, per-assessment breakdown, standing | Student | I2 |
| F14 | View final grade when released | Student | I3 |
| F15 | Role-based access: sessions cannot cross roles | System | I1 |
| F16 | Validation: scores 0–max, required fields, weights = 100% | System | I1–I2 |
| F17 | Passwords stored **hashed** (`password_hash`) — never plaintext | System | I1 |

## 4. Non-functional requirements

- **N1** Works in modern browsers; usable on phone
- **N2** Runs on XAMPP locally AND on free PHP+MySQL hosting
- **N3** Uses only course-taught tech: HTML, CSS, JavaScript, PHP, MySQL
- **N4** Each iteration demoable, with screenshots in `docs/`
- **N5** All work version-controlled in the `school-works` repository

## 5. Data model

7 tables: `users`, `students`, `courses`, `enrollment`, `assessments`, `scores`,
`final_grades` — see [`db/schema.sql`](../db/schema.sql) (schema is frozen; no column renames).

**Shared logic lives in one place only:** `includes/functions.php`
(`calculate_CA()`, `grade_band()`, validation helpers) — one implementation, imported by all.

## 6. Open questions for the lecturer

1. CA total out of **30 or 40**? *(planned: configurable per course)*
2. **Grade bands** — A/B/C/D/F thresholds? GPA scale?
3. Does the **final exam score** enter the system? *(planned: yes — F9)*
4. **CSV, PDF, or both?** *(planned: CSV mandatory, PDF stretch)*
5. Who creates the **first admin account**? *(planned: seeded in schema)*
6. **Practical document rubric** — exact sections and marks?
7. **Hosting platform** — lecturer's choice or ours?
8. Is the **live URL** part of the grade?

## 7. Change control

- Spec **frozen Day 1** (after lecturer confirmation).
- Changes requested after Day 3 go to the **backlog** — implemented only if all iterations are done.

### Amendments — v1.1 (Day 3, confirmed against the school portal)

1. **F3 replaced:** enrollment is student-driven — admin *publishes* courses as
   available → students browse and enroll themselves → once admin assigns the course
   to a lecturer, the enrolled students appear on his dashboard.
2. **Grading split confirmed:** **Attendance /10 + Practical /10 + Assignment /10 +
   Written CA /10 + Exam /60 = /100** (CA subtotal = /30, matching the portal's
   `CA SCORE 8.00/30`). Replaces the earlier 40/60 guess and the "3 CAs × /20"
   description. Full model: `grading-model.md`.
3. Course form fields (`ca_max` = 30, `exam_max` = 60) and default assessments to be
   updated to this rule — scheduled with the v1.1 changes.

## 8. Iteration plan

| Version | Days | Contents |
|---------|------|----------|
| **v0.1** | 2–5 | 3-role login, courses, students, score entry (+ 🚀 Deploy Checkpoint A) |
| **v0.2** | 6–8 | Weights, auto-recalculation, grade bands, final compilation |
| **v0.3** | 9 | CSV export, student results view, below-pass alerts |
| **v1.0** | 10 | Testing, bug fixes, documentation, 🚀 Deploy Checkpoint B, submission |
