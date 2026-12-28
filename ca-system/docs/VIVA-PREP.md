# VIVA / DEFENSE PREP — CATUC CA System

**How to use:** don't memorize — read once, then say the answers out loud in
your own words. Every answer is TRUE of this code (each one is backed by a
test). If asked something not here: **open the code together** — navigating
well beats memorizing.

---

## 0. The 3 moves for any question

1. **Show first, explain second** — "Let me show you on the live site…" then explain.
2. **Point at the paperwork** — `spec.md` (F-numbers), `HANDOVER-DayN.md`
   (plain-English *what & why*), `iteration-log.md` (day-by-day decisions),
   `deployment.md` (real-world hosting fixes), `grading-model.md` (open questions).
3. **Own the pendings honestly** — grade bands are *documented as unconfirmed*,
   not guessed. "We refused to invent grades" is a **good** answer.

---

## 1. Big picture

**Q: What does this system do — one sentence?**
A: A CATUC continuous-assessment system: lecturers enter raw marks per
component; the system derives the CATUC totals (10 + 30 + 60), compiles
results, and releases official pass/fail results to students — the same
lifecycle as the school portal.

**Q: Stack — and why no framework?**
A: HTML/CSS/JS + PHP + MySQL (syllabus requirement), XAMPP locally, deployed
free on InfinityFree. Plain PHP proves we understand the fundamentals —
sessions, SQL, security — instead of hiding behind a framework.

**Q: Explain the architecture (3 tiers).**
A: Browser (HTML/CSS, one shared stylesheet) → PHP pages (thin controllers:
check session/role, call one shared function, render HTML) → MySQL (stores
raw facts only). `header.php`/`footer.php` = the letterhead, `functions.php`
= the brain, every page reuses both.

**Q: Walk me through a lecturer login.**
A: POST credentials → `attempt_login()`: SELECT the user, require
`active = 1`, `password_verify()` against the bcrypt hash → set
`$_SESSION` → redirect by role. Every staff page then calls
`require_role()` — missing role → login page, wrong role → **403**
(verified by tests in both directions).

**Q: Where does the calculation live?**
A: One function — `calculate_CA()` in `includes/functions.php`. Scores page,
student results, CSV export and release ALL call it, so the three views can
never disagree (one source of truth, DRY).

---

## 2. The database (7 tables)

**Q: The 7 tables?**
A: `users` (login + role enum), `students` (profile linked to user),
`courses` (code/title/lecturer + the 10/30/60 rule columns + publish flag),
`enrollment` (student ↔ course junction), `assessments` (components: name,
weight, max marks, kind), `scores` (raw marks — one row per
assessment × student), `final_grades` (released snapshot per student × course).

**Q: Why a separate `enrollment` table?**
A: Student↔course is **many-to-many** — a junction table with composite
primary key `(student_id, course_id)` (also stores `enrolled_at`). Textbook
third-normal-form design; the alternative (a course column on students)
would allow only one course each.

**Q: Why DECIMAL instead of FLOAT for marks?**
A: Floats are binary and round — `0.1 + 0.2 ≠ 0.3`. Grades must add up
exactly; `DECIMAL` is exact fixed-point storage. Same reason banks store
money as DECIMAL.

**Q: What are ENUMs for?**
A: `role ENUM('admin','lecturer','student')` and
`kind ENUM('attendance','ca','exam')` — the **database itself** rejects
invalid values, so integrity doesn't depend only on PHP being right.

**Q: What do the foreign keys with `ON DELETE CASCADE` do?**
A: Delete a course → its assessments → their scores → plus its enrollment
and final_grades rows all go together. Delete a student user → profile →
enrollment/scores/final_grades follow. No orphan rows can ever dangle.

**Q: Which UNIQUE constraints — and why each?**
A: `users.matricule` (no duplicate logins) · `scores (assessment_id,
student_id)` — one mark per student per component; re-entering = UPDATE, not
a duplicate row · `courses (code, semester)` — a course can't be offered
twice in one semester · `final_grades (student_id, course_id)` as PK — one
official result per student per course, which is what makes Release an
idempotent **UPSERT** (pressing it twice updates instead of duplicating).

**Q: Where are totals stored?**
A: **Nowhere — the golden rule.** Raw marks are stored once in `scores`;
totals are derived on demand by `calculate_CA()`. Change a mark → every view
is instantly correct, nothing to keep in sync. The *only* stored numbers are
**released snapshots** in `final_grades` (official, frozen, timestamped) —
which also powers drift detection.

**Q: Is it normalized?**
A: Yes — 3NF: one row per fact, no repeating groups, junction table for the
M:N relationship, every column depends on its key. Referential integrity
enforced by foreign keys in the schema, not just by PHP.

---

## 3. PHP — security & mechanics

**Q: How do you prevent SQL injection?**
A: PDO **prepared statements** everywhere — input is bound as parameters,
never concatenated into SQL. Example: scores save builds
`INSERT … VALUES (?, ?, ?)` and calls `execute([...])` with an array.

**Q: How do you prevent XSS?**
A: `htmlspecialchars()` on every output (names, codes, messages). Proven on
Day 8: a student literally named `<script>alert(1)</script>` displayed as
inert text — the raw tag never reached the browser.

**Q: How are passwords stored?**
A: `password_hash()` bcrypt (`$2y$10$…`) — one-way; login uses
`password_verify()`; plaintext is never stored (spec F17). Deactivated
accounts are rejected too (tested).

**Q: CSV formula injection — what's that?**
A: Excel executes a cell starting `=`, `+`, `-` or `@` as a *formula* — a
malicious name could run code in the grader's spreadsheet. `csv_cell()`
prefixes an apostrophe to such text cells. Same idea as htmlspecialchars,
different channel (HTML vs spreadsheet).

**Q: Why `ON DUPLICATE KEY UPDATE` on release?**
A: Release must be safe to press twice — PK (student, course) + upsert =
recompile in place. Tested: double release → still exactly one row per student.

---

## 4. The grading model (most likely section!)

**Q: Explain the CATUC rule.**
A: Attendance /10 + Practical /10 + Assignment /10 + Written CA /10
(the CA block = /30) + Final Exam /60 = **/100**. Each component's weight%
equals its max marks — that's why they're 10 / 30 / 60.

**Q: How is one component's contribution calculated?**
A: `contribution = (marks ÷ max) × weight%`. Example: 9 of 10, weight 10 →
9.00 of the 100 total. Contributions are grouped by `kind` into the three
blocks (attendance, ca, exam); the sum is the total /100 and percent.

**Q: Why must weights total 100 before results?**
A: Otherwise the total would be out of /80 or /130 — meaningless.
`course_structure()` enforces the gate: scores page warns, and **Release
refuses** with a clear error (tested).

**Q: Live results vs released results?**
A: Live = derived on every page load — perfect while marks are being
entered. Released = frozen snapshot in `final_grades` written when the
lecturer presses Release: dated, official, shown to the student as
*"Final result released… 65.00 / 100 · PASS"*. Change a mark afterwards →
Results page shows *"Marks changed since release — press Recompile"*
(drift detection). A student who withdraws has their released row deleted —
no ghost results.

**Q: Why skip incomplete students on release?**
A: 4 of 5 marks entered is not a final result. Release counts them
*skipped* and the table shows `n/5 marks` — the system never publishes half
a grade.

**Q: What's `assessments.kind`?**
A: Classifies each component into the CATUC block it counts toward
(attendance / ca / exam) — added Day 6 (git `c50352c`) so totals group
correctly regardless of what the component is named.

**Q: Where are the grade letters (A/B/C/D/F)?**
A: The `grade_letter` column exists and ships NULL with an honest
*"pending — bands not yet confirmed"* — the thresholds are an open question
(`grading-model.md` §6, Q2). The code is ready: `grade_band()` in
`functions.php` is one commented array away — fill it and letters light up
at release, on the student box, and in the CSV. We refused to guess grades.

---

## 5. Design & process

**Q: Why does it look like catuc.org?**
A: Requirement — the school's own site as the design reference: white
background, Libre Baskerville headings + Inter body, hairline borders,
tables as the hero, no gradients/animations/emoji icons. One stylesheet,
**zero inline styles** (lint-enforced: 23/23 files clean).

**Q: Why does the UI say "marks" and not "weights"?**
A: Plain school wording — our own UX decision after reviewing the pages:
*"Marks must total 100"* reads like the portal. The internal column keeps
its precise name `weight_pct` (percent of the /100 total). [This was your
call during testing — own it.]

**Q: Why is there no sample data?**
A: Requirement — blank system, the admin enters real data. The Day-3 seed
file was deleted on Day 4; the schema's sample INSERTs are commented out.
The database starts with only the admin login.

**Q: Why did the schema change during development?**
A: Controlled, version-reviewed evolution (git): **Day 4** added the v1.1
columns (10/30/60 rule: `att_max`/`ca_max`/`exam_max`/`pass_mark`,
publish flag `available`, `semester`); **Day 6** added `assessments.kind`.
`schema.sql` updated in the same commits — structure history is reviewable,
not a surprise.

**Q: How was it tested?**
A: Every iteration had (1) automated HTTP end-to-end scripts — real logins,
real form POSTs, assertions on page contents *and* database rows (13–46
checks per day), (2) a manual TESTSHEET of 26–27 checks, (3) a lint sweep
(all files parse, zero inline styles), plus a Day-8 hardening audit
(double-release, injection, role walls, deactivated login) and the Day-10
**live smoke test: 13/13**.

---

## 6. Hard questions — be ready; honesty scores points

**Q: No CSRF tokens?**
A: Correct — not in the 10-day scope. Baseline protection: session cookie +
browser default SameSite=Lax on POST. Logged as future work; syllabus
features F1–F17 came first.

**Q: No login rate-limiting/lockout?**
A: Not implemented — also documented future work. Noted honestly.

**Q: No password-change page?**
A: True — credentials change via the database, documented step-by-step in
`deployment.md`. A change-password form is next-iteration material.

**Q: Grade bands missing?**
A: Pending the school's confirmation (open Q2). We ship pass/fail against
the course pass mark today and an honest "pending" for letters.

**Q: Attendance mechanics?**
A: Open Q3 — entered as marks /10 vs classes attended. The current model
uses marks /10, which matches what the portal displays.

**Q: Why free hosting?**
A: The deployment checkpoints were about proving the app runs on real
infrastructure within budget — InfinityFree gives PHP + MySQL + phpMyAdmin
free, and the app needs no special server features.

---

## 7. The 2-minute demo script (if asked "show me")

1. **Live URL** → login → Admin Dashboard counts (Users, Courses, Released)
2. **Users** page (roles, activate/deactivate) → **Courses** (the 10/30/60
   columns, publish toggle)
3. Log in as **student** → Available Courses → **self-enroll**
4. Log in as **lecturer** → Components (quick-add the standard 5) →
   **Enter Scores** (0–max validation, live Total /100 column) →
   **Results** (Att/CA/Exam/Total, Pass/Fail, below-pass alert) →
   **Release** (then Recompile / Withdraw) → **Download CSV**
5. Back as **student** → My Results: live blocks + Status row +
   *"Final result released … PASS"* box
6. **Drift demo:** change one mark after release → red
   *"Marks changed since release — press Recompile"* → press it → gone

---

## 8. If you blank

- *"The logic is in `includes/functions.php` — `calculate_CA()` — shall I
  walk you through it?"* → navigating the real code is a **strong** answer.
- Every HANDOVER Part A = "what & why" in plain English; `spec.md` has the
  F-numbers; `iteration-log.md` has every day's decisions.
- Never bluff: *"I'd check the docs rather than guess"* is a professional
  answer — and the docs are one Ctrl+F away.
