# Iteration Log

Daily ritual (5 min, every member): **planned → built → broke → fixed** + screenshot.
This file is the backbone of the practical document — we assemble it at the end, we don't write it from scratch.

---

## Day 1 — 27 Dec 2026 · Scaffolding

**Planned:** Repo structure, frozen spec, styleguide, database schema, team roles.

**Built:**
- `docs/spec.md` v1.0 draft (17 functional requirements, 8 open questions for lecturer)
- `docs/styleguide.md` — design tokens sampled from catuc.org production CSS
- `db/schema.sql` — 7 tables + seed admin account
- `includes/db.example.php` — PDO connection template
- README with XAMPP setup steps

**Broke / fixed:** — (no code yet)

**Blocked:** Lecturer confirmation of the 8 open questions (sent today).

**Screenshot:** — (no UI yet)

---

## Day 2 — 28 Dec 2026 · Foundation + working login

**Planned:** `style.css`, `db.php`, `auth.php`, login page, role dashboards — the Iteration 1 backbone.

**Built:**
- `assets/css/style.css` — full design system from catuc.org tokens (letterhead, tables, buttons, forms, login panel, print rules)
- `includes/db.php` (PDO + BASE_URL, gitignored), `auth.php` (session + role guards), `functions.php` (`attempt_login()`)
- `includes/header.php` + `footer.php` — shared letterhead shell
- `index.php` login page (certificate panel) · `logout.php`
- `admin/`, `lecturer/`, `student/` dashboard shells (role-guarded, F15)
- `assets/img/catuc-logo.svg` — official CATUC crest from catuc.org
- **Fixed:** `htdocs/ca-system` was a stale copy → replaced with a junction to the GitHub folder (one source of truth)
- **Fixed:** 3 inline `style=""` attributes in `index.php` violated our own styleguide → moved to classes in `style.css`

**Broke / fixed:** No PHP errors — `php -l` passed on all 11 files. Inline-style violation caught by slop checklist before commit.

**Blocked:** — none

**Screenshot:** `day2-login.png`, `day2-dashboard.png`, `day2-403.png` (pending C2)

**Verification:** 7 tables present · seed admin active · junction serves new files · 11/11 lint OK

---

## Day 3 — 29 Dec 2026 · Admin CRUD

**Planned:** Admin CRUD (users, courses, enrollment), sample data, spec freeze.

**Built:**
- `admin/users.php` — create accounts (F1/F4), list, deactivate/reactivate (admin protected)
- `admin/courses.php` — create courses + assign lecturers (F2), CA+exam must total 100
- `admin/enroll.php` — enroll/remove students per course (F3) with full empty-state chain
- `admin/_nav.php` — shared sub-navigation with active-state highlight
- `admin/index.php` — live counts + quick actions (upgraded from placeholder)
- `db/seed-sample.sql` — 1 lecturer, 3 students, CSC 204, enrollments, 3 weighted assessments
- `style.css` — 10 utility classes (`.form-row`, `.h3`, `.hint`, `.btn-sm`, …)

**Broke / fixed:** Inline `style=""` attributes crept into the admin forms — violated our own styleguide. Caught during development, replaced with utility classes, verified with project-wide search: **0 inline styles remain**.

**Blocked:** — none

**Screenshot:** `day3-users.png`, `day3-courses.png`, `day3-enroll.png` (pending C3)

**Verification:** 15/15 PHP files lint OK · 0 inline styles · ready for seed import

**Milestone:** 🔒 Spec freezes end of Day 3 (spec.md §7) — later changes = backlog.

---

## Day 4 — 30 Dec 2026 · v1.1: availability, self-enrollment, lecturer roster

**Planned:** publish/availability · student self-enrollment · lecturer dashboard with
enrolled students · course form fixed to CATUC rule (10/30/60).

**Built:**
- **Schema:** `courses` gained `att_max` (default 10) + `available` (0=draft/1=published);
  existing ICT123 corrected `ca_max` 40→30 (CATUC rule: 10+30+60=100). `schema.sql` updated for fresh installs.
- `admin/courses.php` — form now Attend/CA/Exam with sum=100 validation; **Publish/Unpublish**
  toggle; Status column; new courses start as drafts
- `admin/_nav.php` + `admin/index.php` — **Enrollment removed** (replaced by student flow)
- `admin/enroll.php` — **DELETED** (spec F3 v1.1)
- `student/courses.php` — browse published courses, **Enroll / Withdraw** (self only —
  student id taken from session, never from the form; unpublished courses hidden from non-enrolled)
- `student/_nav.php` + `student/index.php` — nav + dashboard with available/enrollment counts
- `lecturer/index.php` — shows **assigned courses + enrolled student counts** (v1.1 requirement)
- `lecturer/students.php` — **roster page**: students per course, ownership checked
  (a lecturer opening another lecturer's course gets "not assigned to you")
- `lecturer/_nav.php` — Dashboard · Course Roster
- `assets/css/style.css` — `.muted` utility

**Broke / fixed:** `admin/index.php` still linked to deleted `enroll.php` — caught by
E2E test T14, quick-action row replaced with "Publish courses". Also: first T10 failure
was a *test* bug (dashboard shows counts, not names — roster has names), not a code bug.

**Verification (automated E2E, 15 checks):** course sum validation · draft→publish ·
student sees only published · self-enroll · duplicate blocked · withdraw · lecturer
dashboard shows course+count · roster lists students · foreign course blocked ·
student→403 on lecturer & admin areas · zero references to deleted file.
All test artifacts (TESTLEC/TESTSTU/TEST404) deleted afterwards; real data untouched.

**Screenshot:** `day4-courses-publish.png`, `day4-student-courses.png`, `day4-lecturer-roster.png` (pending)

---

## Day 5 — planned

- [ ] Lecturer: define the five assessments (Attendance/Practical/Assignment/Written CA/Exam, 10/10/10/10/60)
- [ ] Score entry table: matricule × assessment, raw scores, validation 0–max (F7, F16)
- [ ] Save → re-entering = UPDATE, not duplicate
- [ ] 🚀 **Deploy Checkpoint A** — v0.1 LIVE on free hosting
- [ ] Evening: screenshots + this log + commit
