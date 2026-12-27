# Grading Model — CA & Exam (CONFIRMED v2 — Day 3)

**Status:** ✅ Composition confirmed by Weregwe from the school portal.
**Still open:** grade bands, pass mark, attendance mechanics (§6).

---

## 1. The components — CATUC rule

From the portal screenshot (`ATTENDANCE 8.75/10 · CA 8.00/30 · EXAM 0.00/60 · TOTAL 16.75/100`)
plus Weregwe's confirmation of how CA /30 is built:

| # | Component | Max | Weight |
|---|---|---|---|
| 1 | **Attendance** | **/10** | 10% |
| 2 | **Practical** | **/10** | 10% |
| 3 | **Assignment** | **/10** | 10% |
| 4 | **Written CA** | **/10** | 10% |
| | *CA subtotal (2+3+4)* | */30* | *30%* |
| 5 | **Final Exam** | **/60** | 60% |
| | **TOTAL** | **/100** | **100%** |

```
Attendance 10 + Practical 10 + Assignment 10 + Written CA 10 + Exam 60 = 100 ✓
CA = Practical + Assignment + Written CA = 30 ✓  (matches portal "CA SCORE 8.00 /30")
```

> **Note:** the earlier "3 CAs each /20, average taken, practical, exam /100"
> description is **superseded** by this confirmed structure.

## 2. Worked example (portal numbers, real)

Student's running record mid-term:

| Component | Mark | Out of | Running total |
|---|---|---|---|
| Attendance (7 of 8 classes) | 8.75 | 10 | 8.75 |
| Practical | 8.00 | 10 | 16.75* |
| Assignment | — | 10 | not yet marked |
| Written CA | — | 10 | not yet marked |
| Final exam | — | 60 | not yet sat |
| **So far** | | | **16.75 / 100** ← exactly what the portal shows |

\* the portal's `CA SCORE 8.00/30` at that moment = whatever of practical/assignment/written
had been entered; `TOTAL = attendance + CA + exam`.

> **Key idea:** raw marks are never overwritten. Attendance, practical, assignment,
> written CA and exam are **five separate rows** — the total is *derived* each time
> anything changes. Correct an assignment mark → the CA subtotal and total update
> instantly. One source of truth.

## 3. How the lecturer uses the system over time

| When | Lecturer does | System does |
|---|---|---|
| **Start of term** | (Admin creates course → publishes *available* → students self-enroll → admin assigns course to lecturer.) Lecturer sees enrolled students on his dashboard | Structure ready, no marks yet |
| **During term** | Marks attendance / enters assignment & practical marks / runs the written CA test → *Enter scores* → raw marks 0–10 per student, **Save** | Stores raw marks, recalculates CA subtotal + running total *(auto-recalc = Iteration 2)* |
| **Anytime** | Fixes a mistyped mark | **Update** (same row), `updated_at` records when |
| **Mid-term** | Glances at below-pass list | Flags students under the pass mark *(Iteration 3)* |
| **After final exam** | Enters exam marks 0–60 | **Final compilation** → grade letter released to students |
| **End of term** | Exports grade sheet | One click → CSV / printable *(Iteration 3)* |

**Student side:** logs in → sees only *their* five components, running total, and
(final, when released) grade. Never other students' marks.

## 4. How this maps to our database (no schema change needed)

Five rows in `assessments` — the table was designed for exactly this:

```
assessments (course_id, name, weight_pct, max_marks)
├── 'Attendance'  weight 10  max 10
├── 'Practical'   weight 10  max 10
├── 'Assignment'  weight 10  max 10
├── 'Written CA'  weight 10  max 10
└── 'Final Exam'  weight 60  max 60      → weights total 100% ✓ (spec F6)
```

- **Raw marks** → `scores` (one row per assessment × student, editable)
- **Derived values** (CA subtotal, total, grade) → computed in `includes/functions.php`,
  never stored twice (spec §5 single source of truth)
- `courses.ca_max = 30`, `exam_max = 60`, `pass_mark` = pending §6
- **Elegant property:** weight% = max marks (both out of 100) — the form can auto-fill

## 5. Rules to enforce (score entry, Day 4–5)

- [ ] The five components above are the **default assessment set** a course starts with
- [ ] Max marks fixed: attendance/practical/assignment/written = **10**, exam = **60**
- [ ] Score entry accepts **0 … max_marks** only (F16)
- [ ] Re-entering a score = UPDATE, never a duplicate row
- [ ] Weights always total **100%** (F6)
- [ ] Attendance may be derived from classes held/present — or entered directly
      *(pending §6.3 — simplest: lecturer enters the /10 mark directly)*

## 6. Remaining questions for the portal / lecturer

1. **Grade bands:** A/B/C/D/F thresholds and GPA scale
2. **Pass mark** for the final grade (we defaulted to 50%)
3. **Attendance:** does the system track classes held/present like the portal
   ("7 of 8 classes"), or does the lecturer just enter the /10 mark?
4. **Are the five components fixed for every course**, or can a lecturer adjust?

---

*Confirmed model frozen for Iteration 2 (Days 6–8) math. Anything in §6 gets
answered before we build the calculation engine.*
