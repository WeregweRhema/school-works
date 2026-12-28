# TEST SHEET — Day 9 (CSV Grade Sheet, Below-Pass Alerts, Polish) — FEATURE FREEZE

**Run on:** ____________ · **Tester:** Weregwe
**System state:** your real data (11 users, 6 courses, CSC308 release intact)
**Mark:** ✅ pass · ❌ fail → paste the exact message to the AI

> Pick a course where you're the lecturer with marks entered (CSC308 works).

---

## Section A — CSV grade sheet (F10)

| # | Action | Expected | Result |
|---|---|---|---|
| A1 | Results page → **Download CSV** button | File downloads: `<CODE>_<semester>_grade_sheet.csv` (e.g. `CSC308_2026-27_grade_sheet.csv`) | ⬜ |
| A2 | Open the file in Excel/LibreOffice | Opens cleanly — accents correct (UTF-8), columns aligned | ⬜ |
| A3 | Header block | Course · Lecturer · Pass mark · Released (date or "Not released") | ⬜ |
| A4 | Columns | Matricule · Name · Attendance /10 · CA /30 · Exam /60 · **Total /100 · Status · Grade** | ⬜ |
| A5 | A complete student row | Blocks + total match the Results page exactly; Status = Pass or Fail | ⬜ |
| A6 | An incomplete student row | Status = `Incomplete (n/5)`, block cells empty | ⬜ |
| A7 | Grade column | Empty for now (bands pending) — **not** a guessed letter | ⬜ |
| A8 | Footer | Generated date + note *"Computed live from raw marks"* | ⬜ |
| A9 | Another lecturer opens your CSV URL | **403** — *"That course is not assigned to you."* | ⬜ |
| A10 | Student opens your CSV URL | **403** | ⬜ |

## Section B — Below-pass alerts (F11)

| # | Action | Expected | Result |
|---|---|---|---|
| B1 | Lecturer **Dashboard** with someone below pass | Red alert: *"Below pass mark: CODE · matricule name — 42.00"* (one line per student, across all your courses) | ⬜ |
| B2 | Everyone at/above pass | No alert shown | ⬜ |
| B3 | Results page below-pass list | Still works as Day 7 | ⬜ |
| B4 | Students **without** complete marks | Not listed (never alert on half-entered sheets) | ⬜ |

## Section C — Student dashboard polish

| # | Action | Expected | Result |
|---|---|---|---|
| C1 | Student dashboard | Summary: Available courses · My enrollments · **Released results** count | ⬜ |
| C2 | After a release, count increments | Reload → count goes up by 1 | ⬜ |

## Section D — Regression sweep (Days 4–8, the freeze gate)

| # | Action | Expected | Result |
|---|---|---|---|
| D1 | Admin: Dashboard · Users · Courses · Results Overview | All render | ⬜ |
| D2 | Lecturer: Dashboard · Enter Scores · Components · Results · Students | All render | ⬜ |
| D3 | Student: Dashboard · Available Courses · My Results | All render | ⬜ |
| D4 | Score validation (15/10 → *"must be between 0 and 10"*, abc → *"is not a number"*) | Rejected as before | ⬜ |
| D5 | Day 7 release flow (release → student box → drift → recompile → withdraw) | Unchanged | ⬜ |
| D6 | Day 8: admin overview, double-release idempotent, 403s | Unchanged | ⬜ |
| D7 | 0 inline styles (ask the AI to lint) / 23/23 lint | Pass | ⬜ |

---

**Score:** ____ / 26 passed · **Failures:**

1.
2.

**Sign-off:** ☐ All pass → **FEATURE FREEZE** — Day 10 is testing + deploy + docs only
