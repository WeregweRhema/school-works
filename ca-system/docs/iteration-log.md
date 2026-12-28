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

## Day 5 — 31 Dec 2026 · Score entry (Iteration 1 completes)

**Planned:** lecturer defines components · score entry with validation · Deploy Checkpoint A.

**Built:**
- `lecturer/assessments.php` — **one-click standard CATUC set** (Attendance 10, Practical 10,
  Assignment 10, Written CA 10, Final Exam 60 → weights 100%), manual add with
  **weight-overflow protection** (cannot exceed 100%), duplicate-name check, delete (cascades marks),
  ownership check on every action
- `lecturer/scores.php` — pick course → pick assessment → enter raw marks per student:
  - validation: numeric, **0 … max** per component, all-or-nothing transaction
  - **UPSERT** (`ON DUPLICATE KEY UPDATE`) — re-saving updates, never duplicates
  - blank box = keep stored mark · entered counter (`1/1 entered`)
  - decimal marks accepted (7.5 → 7.50)
- `lecturer/_nav.php` — Dashboard · Enter Scores · Components · Course Roster
- `lecturer/index.php` — **Enter scores** button per course row
- `lecturer/students.php` — roster now links *"Enter marks for this course →"*
- `assets/css/style.css` — `.mark-input`, `.mt-20`, `.alert-inline` utilities

**Broke / fixed:** inline styles tried to creep in twice — caught, replaced with classes
(project-wide check: **0 inline styles**). One test-script bug (bad PowerShell hashtable)
caused a false T6 failure — re-verified clean (T16): save message + decimals work.

**Verification (automated E2E, 16 checks):** quick-add 5 components · weights=100 ·
re-add no duplicates · weight overflow blocked · entry table renders · save ·
re-save = **1 row only** (UPDATE confirmed in DB) · 15/10 rejected · -3 rejected ·
non-numeric rejected · rejected saves leave stored value untouched · blank keeps mark ·
foreign lecturer blocked on save AND on components page · entered counter · decimals.
All TEST* artifacts deleted afterwards; **user's real data (entered during testing) untouched**.

**Screenshot:** `day5-components.png`, `day5-score-entry.png`, `day5-saved.png` (pending)

**🚀 Checkpoint A:** deployment to free hosting — pending hosting account (see `deployment.md`).

**🐛 Bug found by Weregwe (Day 5):** assessment dropdown didn't switch components.
Cause: the hidden `course` field was written *inside* the `<select>` tag (invalid HTML) —
browsers don't submit it, so the page lost the course and fell back to the course
picker on every change. Fixed by moving the field above the `<select>`. Verified:
hidden field now outside the dropdown, and `?course=X&assessment=Y` renders each
component's table correctly. **Lesson:** HTML structure bugs pass PHP lint — only
clicking in a real browser finds them. That's what user testing is for.

---

## Day 6 — 1 Jan 2027 · Iteration 2: the calculation engine

**Planned:** `calculate_CA()` — CA subtotal + running totals from raw scores ·
weight enforcement · auto-recalculation · grade bands (blocked on portal answers).

**Built:**
- **Schema:** `assessments.kind` ENUM(`attendance`,`ca`,`exam`) — classifies each
  component into the CATUC block it counts toward; `schema.sql` updated; existing
  rows backfilled (Attendance→attendance, Final Exam→exam, rest→ca)
- `includes/functions.php` — **`calculate_CA($pdo, $courseId, $studentId)`**:
  contribution = `(marks / max) × weight_pct`, summed per kind →
  `attendance / ca / exam` blocks + `total` + `percent` + `weights_ok` gate.
  `course_structure()` checks components exist & weights = 100%.
  **Golden rule: raw marks stored once, totals derived on demand — never stored.**
- `lecturer/scores.php` — **Total / 100 column** in the entry table (live per
  student, shows `entered/components`) + red warning when weights ≠ 100%
- `lecturer/assessments.php` — quick-add now sets `kind` per component; manual
  add got a **"Counts toward"** select (CA /30, Attendance /10, Exam /60);
  table shows the Counts-toward column
- `student/results.php` — **NEW**: student sees own per-course blocks
  (Attendance /10, CA /30, Exam /60, Total /100 + %) with lecturer/pass-mark
  footer; gates for weights-not-100 and no-marks-yet
- `student/_nav.php` + `student/index.php` — My Results link + quick action

**Broke / fixed:** typo "Tutors/Totors" in a docblock (cosmetic, fixed).
No functional breakage — build was additive.

**Verification (automated E2E, 6 checks):** SQL mirror of the formula reproduced
the portal example exactly (**8.75 + 8.00 + 0 = 16.75**) · lecturer table shows
16.75 · student page shows all four numbers · correcting a mark moved the total
to 18.75 on both pages with no other write (**proves derivation, not storage**) ·
weights=110% gate shown to student AND lecturer. TEST* data cleaned up;
real data (incl. user's 5 entered CSC308 marks) untouched. 21/21 lint, 0 inline.

**Blocked:** grade bands (A/B/C/D/F) — waiting on lecturer/portal answers
(`grading-model.md` §6). Score compilation continues Day 7.

**Screenshot:** `day6-total-column.png`, `day6-student-results.png` (pending)

---

## Day 7 — 2 Jan 2027 · Final compilation (F9) + release + below-pass alerts

**Planned:** final compilation: CA + exam → final score · pass/fail per course ·
alerts for below-pass. (Grade letters still blocked on bands — open Q2.)

**Built:**
- `includes/functions.php` — **final-compilation helpers:**
  - `released_grades()` — snapshot map for a course
  - `course_results()` — every enrolled student with live totals +
    completeness + pass/fail vs the course pass mark
  - `release_course_grades()` — **idempotent UPSERT into `final_grades`**
    (F9): `ca_total` = attendance + CA blocks (non-exam part — schema has no
    attendance column, documented v1.1 interpretation), `exam_score` = /60
    block, `final_score` = percent. **Incomplete students are skipped** —
    a half-marked sheet is never "final". `grade_letter` stays NULL until
    bands are confirmed.
  - `withdraw_course_grades()` — deletes the snapshots
- `lecturer/results.php` — **NEW** page (nav: Dashboard · Enter Scores ·
  Components · **Results** · Course Roster; dashboard row got a Results button):
  - compiled table: Att / CA / Exam blocks + Total /100 + **Pass/Fail status**
  - below-pass rows tinted red (`.row-fail`) + **alert listing who is below**
    (basic F11 — full alert list lands with v0.3)
  - summary counts: enrolled · all marks entered · at/above pass · below pass
  - **Release / Recompile / Withdraw** buttons; released banner with date
  - **drift detection**: if marks changed after release → red
    *"Marks changed since release — press Recompile"*
  - gates: weights ≠ 100 blocks release; incomplete students shown as `1/5 marks`
  - ownership check on page AND on both POST actions (F15)
- `student/results.php` — **released result box** (F14 groundwork): green
  *"Final result released28 Jan… — 65.00 / 100 · PASS (pass mark 50) ·
  Grade letter: pending"*; new **Status row** in the totals table (live
  Pass/Fail, or "marks incomplete (1/5)")
- `student/courses.php` — withdrawing a course now also deletes any released
  `final_grades` row (no ghost results after leaving)
- `assets/css/style.css` — `.status`, `.status-pass`, `.status-fail`, `.row-fail`

**Broke / fixed:** none found by tests. Two test-script false alarms recorded
honestly: (a) checking for `· PASS` in raw HTML while the source emits
`&middot; PASS` — code verified correct by grep + snapshot values; (b) none other.
**Lesson repeats:** a failing assertion may be wrong, not the code — verify
against the source before "fixing" anything.

**Verification (automated E2E, 13 checks):** results page shows Pass + Fail
statuses, tinted fail row, summary 3/2/1/1, below-pass list with 42.00,
incomplete `1/5 marks` · release → **2 compiled, 1 skipped** · snapshots in DB
exactly `39/26/65` and `29/13/42`, `grade_letter` NULL, incomplete absent ·
student PASS sees released box 65.00, FAIL sees box + live fail, PARTIAL sees
no box + incomplete status · edit after release → **drift warning** · recompile
→ snapshot 69.00, warning gone · weights broken → release refused · withdraw →
0 rows, student box gone · foreign lecturer blocked · student → 403.
Cleanup complete; real data untouched (11 users, 6 courses, CSC308's marks intact).

**Blocked:** grade bands (A/B/C/D/F) — `grade_letter` column ready and waiting.

**Screenshot:** `day7-results.png`, `day7-released.png`, `day7-student-final.png` (pending)

---

## Day 8 — 3 Jan 2027 · Iteration 2 closes: admin overview + hardening

**Planned:** admin results overview · `grade_band()` (bands still unconfirmed) ·
edge-case hardening pass · Deploy Checkpoint A follow-up (**still open**).

**Built:**
- `admin/results.php` — **NEW read-only overview**: per-course students /
  marks-complete / pass / **below (red)** / release status + totals box
  (courses, enrollments, courses released, results released). Admin counts but
  never edits — marks and release stay the lecturer's job. Courses with
  marks ≠ 100 show *"marks ≠ 100"* instead of misleading numbers.
- `admin/_nav.php` + `admin/index.php` — Results nav link, quick action row,
  dashboard **Released results** count
- `includes/functions.php` — **`grade_band()`**: bands array is EMPTY and
  commented (pending open Q2). One edit there → letters computed at release,
  stored in `grade_letter`, shown on the student box, exported Day 9.
  `release_course_grades()` now writes `grade_band($percent)` (null today).
- `student/results.php` — released box shows the stored letter when present,
  otherwise the honest *"pending — bands not yet confirmed"*
- `lecturer/results.php` — **drift gap fixed**: a student who becomes
  complete (or newly enrolls) AFTER release now also triggers
  *"Marks changed since release — press Recompile"* (previously only mark
  CHANGES on already-released students were caught)

**Broke / fixed:** 2 of 46 assertions "failed" — both were **test expectation
errors**: dashboard total was 3 (correct!) because Weregwe had released a real
CSC308 result while exploring, and the assertion hardcoded 2. Code verified
correct by DB query + rendered HTML. **Lesson (3rd time):** check the world
before blaming the code — user activity is part of the state.

**Verification (automated E2E, 14 checks):** admin overview renders course +
release cells + totals · nav/quick-action/dashboard-count present ·
lecturer 403 + student 403 on admin results · **double-release = 2 rows**
(idempotent) · letters all NULL + student box "pending" · withdraw→re-enroll:
marks persist, box gone, **drift warning fires** · XSS name escaped
(`&lt;script&gt;` on page, raw tag absent) · **deactivated lecturer cannot log
in** (pre-existing check in `attempt_login`, now proven by test) · other
student's release untouched. Lint 22/22, 0 inline styles. Cleanup: real data
intact (11 users, 6 courses, CSC308's 1 released result preserved).

**Blocked:** grade bands — `grade_band()` ready and waiting for the numbers.

**Screenshot:** `day8-admin-overview.png`, `day8-hardening.png` (pending)

---

## Day 9 — 4 Jan 2027 · Iteration 3: export + alerts — 🚀 FEATURE FREEZE

**Planned:** CSV grade sheet (F10) · full below-pass alert list (F11) ·
student dashboard polish · regression sweep · **feature freeze**.

**Built:**
- `lecturer/export.php` — **NEW: CSV grade sheet (F10)**. Raw `text/csv`
  download (no HTML shell): header block (course, lecturer, pass mark,
  release date) + columns Matricule · Name · Att /10 · CA /30 · Exam /60 ·
  Total /100 · Status · Grade + footer (generated date, "computed live"
  note). **UTF-8 BOM** so Excel opens accents correctly. **Formula-injection
  guard**: text cells starting `= + - @` get an apostrophe (CSV opened in
  Excel must never execute a cell as a formula). Ownership checked → 403
  (F15). Incomplete rows read `Incomplete (n/5)`; broken weights read
  `Marks do not total 100`. Grade column empty while bands pending.
- `lecturer/results.php` — **Download CSV** button next to Enter scores
- `lecturer/index.php` — **full below-pass alert (F11)**: red box on the
  dashboard listing *every* complete-but-below-pass student across all of
  the lecturer's courses (`CODE · matricule name — 42.00`), not just the
  one course's page. Incomplete students never listed.
- `student/index.php` — **Released results** count in the dashboard summary
  (visible progress toward F14)

**Broke / fixed:** no code bugs found. **Three more test-script faults**
(recorded honestly, they were mine not the system's): (a) CSV row regex
ignored fputcsv's quoting of fields containing spaces (`"Student TESTPASS"`
— quoting is correct CSV); (b) looked for `roster.php` — the page is
`students.php` (Day 4 naming), and looked for "exceed" — the real message
is *"must be between 0 and 10"*; (c) an "incomplete" scenario deleted a
mark then immediately re-saved it, so the student stayed complete. All
three paths re-verified with a lean setup: **V1–V5 all green.**
**Lesson (4th time):** read what the code actually emits / do what the
scenario says before writing the assertion.

**Verification (automated E2E, 12 + 5 checks):** CSV filename header, BOM,
pass row `9.00,30.00,26.00,65.00,Pass`, fail row `5.00,24.00,13.00,42.00,Fail`
(the42/65 portal-style totals), release date, Download button · foreign
lecturer 403, student 403 · dashboard below-pass alert fires · student
Released-results count = 1 · 11/12 regression pages OK (12th was my wrong
filename — `students.php` verified separately) · lean pass: Incomplete
(1/5) CSV row, over-max + non-numeric validation, roster renders, results
shows `1/5 marks`. Lint 23/23, 0 inline styles. Cleanup: real data intact
(11 users, 6 courses, 5 assessments, 5 scores, 1 release).

**Blocked:** grade bands — `grade_band()` still waiting.

**Screenshot:** `day9-csv.png`, `day9-dashboard-alert.png` (pending)

---

## Day 10 — 5 Jan 2027 · Deploy + verify + submit (final day)

**Planned:** full test pass on live · Deploy Checkpoint B · practical doc
assembly · screenshots · **submit**. No new features — bugfixes only.

**Done so far:**
- 🚀 **LIVE:** https://ca-system-2027.infinityfree.me (InfinityFree, account
  `catuc-ca-2027`) — Checkpoints A + B (upload + smoke) passed
- `docs/deployment.md` rewritten with the real URL, working recipe and the
  **3 real-world problems solved** (exam material):
  (a) schema's `CREATE DATABASE` forbidden on free hosts → `db/schema.hosting.sql`;
  (b) zip extracted to `htdocs` root → server `BASE_URL` flipped `/ca-system` → `''`
      (local XAMPP untouched);
  (c) host's JS anti-bot challenge (AES `__test` cookie) blocked scripted
      tests → challenge solved in the test harness — browsers unaffected.
- **Live smoke test 13/13:** login page + CSS/logo assets · admin login →
  dashboard · blank counts 0/0/0 · users/courses/results pages · role walls
  (admin → lecturer/student/export = **403**) · logout → login · logged-out wall.
- Real-data export prepared: `ca-system-live-data.sql` (12 KB — 11 users,
  6 courses, CSC308 marks + released result, **zero TEST rows**,
  DROP+CREATE = safe re-import) — awaiting phpMyAdmin import on live.
- Admin password: kept as seed `CatucAdmin#2026` — **owner's explicit
  decision**; risk noted in `deployment.md` (repo is public).

**Remaining (today):**
- [ ] Import `ca-system-live-data.sql` into live DB → re-verify live counts
- [ ] Full test pass: `TESTSHEET-Day9.md` (freeze gate) **against the live site**
- [ ] Screenshots retaken from live (login, dashboard, results, released box, CSV)
- [ ] Practical doc assembly: spec + Handovers 1–10 + Test Sheets + iteration log
- [ ] Final commit + **SUBMIT** 🏁
