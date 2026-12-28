# Day 9 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 4 January 2027 (Day 9 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Iteration 3 — CSV grade sheet (F10), full below-pass alerts (F11), student polish → **🚀 FEATURE FREEZE**

---

# PART A — Everything that was done today (and why)

## A1. What was added

| File | What it does |
|---|---|
| `lecturer/export.php` | **NEW — CSV grade sheet download (spec F10).** One click from the Results page gives a spreadsheet with: header block (course, lecturer, pass mark, release date), then one row per student: Matricule · Name · Attendance /10 · CA /30 · Exam /60 · Total /100 · Status (Pass/Fail/Incomplete (n/5)) · Grade (empty until bands arrive), then a footer with the generation date and the honest note *"Computed live from raw marks — re-download after any change."* Ownership checked like every other lecturer page (403 for anyone else). |
| `lecturer/results.php` | **Download CSV** button beside Enter scores. |
| `lecturer/index.php` | **Full below-pass alert (spec F11):** a red box on the lecturer dashboard listing *every* student who has all marks entered but sits below the pass mark, across all of the lecturer's courses — `CSC308 · 521329 John Doe — 42.00`. Students with incomplete marks are never listed (no false alarms on half-entered sheets). |
| `student/index.php` | **Released results** count in the student dashboard summary — the student sees at a glance how many official results are out. |

## A2. Details worth understanding (exam material)

1. **UTF-8 BOM.** The file starts with three invisible bytes (`EF BB BF`)
   so Excel reads accented names correctly instead of turning `Émile` into
   mojibake. Cheap trick, real-world essential.
2. **Formula-injection guard.** A student named `=1+1` would be *executed*
   as a formula if Excel opened the CSV naively. Any text cell starting
   `=`, `+`, `-`, `@` gets a leading apostrophe (`'=1+1` → shown as text).
   This is the CSV equivalent of the XSS escaping we already do for HTML.
3. **The CSV is always live.** It computes from raw marks at download time
   (footer says so) — the *released snapshot* is what the student sees
   officially; the CSV is the lecturer's working sheet.
4. **One source of truth.** The CSV, the Results page and the student's
   My Results all call the same `course_results()` / `calculate_CA()`
   functions — three views, one calculation, no drift between them.

## A3. Verification performed (automated E2E — all pass)

| Check | Result |
|---|---|
| CSV: correct filename header, UTF-8 BOM first byte | ✅ |
| CSV pass row exactly `9.00, 30.00, 26.00, 65.00, Pass` | ✅ |
| CSV fail row exactly `5.00, 24.00, 13.00, 42.00, Fail` | ✅ |
| CSV incomplete row → `Incomplete (1/5)`, empty block cells | ✅ |
| Release date in header; Grade column empty (bands pending) | ✅ |
| Foreign lecturer → 403 · student → 403 | ✅ |
| Dashboard below-pass alert fires with matricule + total | ✅ |
| Student dashboard Released-results count = 1 | ✅ |
| Validation: 15/10 → *"must be between 0 and 10"*, abc → *"is not a number"* | ✅ |
| Regression sweep: 11/12 pages render (12th was my wrong filename — `students.php` verified separately) | ✅ |
| Lint 23/23 · 0 inline styles · TEST* data deleted · your data intact (11/6/5/5 + your release) | ✅ |

**Honest record — 4 test-script faults today, 0 code bugs.** (a) my CSV
regex ignored fputcsv's correct quoting of fields containing spaces;
(b) I looked for `roster.php` (it's `students.php`) and for the word
"exceed" (the message says *"must be between 0 and 10"*); (c) my
"incomplete" scenario re-saved the mark it had just deleted. All three
paths were then proven with a lean V1–V5 run. **4th appearance of the
lesson: read what the code actually emits before writing the assertion.**

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why |
|---|---|---|---|
| 1 | 1 new PHP page, 4 files changed | Written in repo | Day 9 features |
| 2 | Test data created then cascade-deleted (×2 runs) | HTTP E2E | Verification — your data untouched |
| 3 | No software installed, no schema changes | — | — |

---

# PART C — What YOU must do (clear steps)

## C1. Run the Day 9 test sheet (26 tests) — the FREEZE GATE

`docs/TESTSHEET-Day9.md` — A (CSV, 10) · B (alerts, 4) · C (dashboard, 2)
· D (regression sweep, 7). Section D passing = feature freeze is real.

## C2. Screenshots (2)

1. `day9-csv.png` — the opened CSV in Excel/LibreOffice
2. `day9-dashboard-alert.png` — lecturer dashboard below-pass alert

## C3. Commit and push

```powershell
cd C:\Users\elvis\GitHub\school-works
git status
git add .
git commit -m "Day 9: CSV grade sheet export, full below-pass alerts, student dashboard count - feature freeze"
git push origin main
```

## C4. 🚀 DEPLOY — CHECKPOINT A (overdue) + B (Day 10) — do A TODAY

Day 10 is submission day; deployment must not be first attempted then.

1. **A:** Create account → **infinityfree.com** (backup: profreehost.com)
2. Control panel → copy **MySQL host, DB name, user, password**
3. Create empty DB → phpMyAdmin → Import → `db/schema.sql`
4. Upload the **contents** of `ca-system/` (File Manager or FileZilla)
5. Edit `includes/db.php` with those credentials + correct `BASE_URL`
6. Open the URL → log in as admin → **change the admin password**
7. Paste me the URL + any error → I finish `docs/deployment.md` (that's B)

## C5. Portal homework (last chance for grade letters)

Grade bands A/B/C/D/F + pass mark confirm + attendance mechanics. Without
them we ship honest pass/fail with *"Grade letter: pending"* — acceptable,
but letters are one array away if the lecturer answers today.

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 10** | 🚀 Deploy Checkpoint B (live URL) · full test pass · practical doc assembly (spec + handovers + test sheets + log) · screenshots · **submit** |

**Today's win: 🚀 FEATURE FREEZE.** Every spec feature that isn't blocked
is now built: enrollment → components → scores → live totals → compilation
→ release → CSV export → alerts. Day 10 is deploy, verify, document.

---

*End of Day 9 handover.*
