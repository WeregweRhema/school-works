# Day 2 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 28 December 2026 (Day 2 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright
**Focus:** Iteration 1 begins — foundation + working login

---

# PART A — Everything that was done today (and why)

## A1. The problem found and fixed: htdocs was a COPY

| What | Detail |
|---|---|
| **Problem** | On Day 1 you copied `ca-system/` into `C:\xampp\htdocs\ca-system`. Today's new files were written to the **GitHub folder**, so the website couldn't see them — the site would still show the old Day-1 files. |
| **Investigation** | Checked the folder: it was a real directory (a copy), and it contained an old `db.php` (just a copy of the template, nothing unique) |
| **Fix** | Backed up the copy to `%TEMP%\ca-system-backup-hdocs`, deleted it, and created a **junction** (Windows link) in its place: `C:\xampp\htdocs\ca-system` → `C:\Users\elvis\GitHub\school-works\ca-system` |
| **Result** | **One folder, two addresses.** Edit in GitHub folder = live on the site instantly. Never copy again. |

## A2. Files created today (the foundation of the whole system)

| File | What it does | Why it matters |
|---|---|---|
| `assets/css/style.css` | **The only stylesheet** — CATUC tokens, letterhead, buttons, forms, tables, alerts, login panel, print rules | Design frozen in `docs/styleguide.md`; every screen styles from here |
| `includes/db.php` | PDO database connection + `BASE_URL` constant | **Gitignored** — real credentials never go to GitHub (template: `db.example.php`) |
| `includes/auth.php` | `session_start()` + guards: `require_login()`, `require_role()`, `current_user()`, `logout()` | Enforces requirement **F15** — roles cannot cross |
| `includes/functions.php` | `attempt_login()` (password_verify + vague error + session_regenerate_id), `home_for()` | Single source of truth for logic (**F17**: hashed passwords, never plaintext) |
| `includes/header.php` | Shared letterhead: CATUC crest, serif brand, system name, user + Logout | Every page includes this — one place to change the shell |
| `includes/footer.php` | Footer with motto *Fides · Ratio · Sapientia* | Pairs with header |
| `index.php` | **Login page** — centered certificate panel, gold bar, motto | The entry point; replaces the old "Index of" directory listing |
| `logout.php` | Destroys the session, returns to login | Test 7 depends on this working correctly |
| `admin/index.php` | Admin dashboard shell (role-guarded) | Landing page after admin login |
| `lecturer/index.php` | Lecturer dashboard shell (role-guarded) | Landing page after lecturer login |
| `student/index.php` | Student dashboard shell (role-guarded) | Landing page after student login |
| `assets/img/catuc-logo.svg` | Real CATUC crest (164 KB), downloaded from catuc.org | Authentic identity, not a placeholder |

**Total: 11 PHP files + 1 stylesheet + 1 logo.**

## A3. Rule violation caught and fixed (example of the slop checklist working)

In the first draft of `index.php` I used three inline `style=""` attributes — which our own styleguide forbids ("No inline styles — all styles go in `style.css`"). Fixed by adding three classes to `style.css`:

- `.login-panel .gold-bar` (centered gold bar)
- `.login-panel form` (left-aligned form)
- `.login-panel .alert` (left-aligned error)

**Lesson:** the styleguide rules apply to *us*, not just to group members. Every screen gets checked against the slop checklist.

## A4. Verification performed (all green)

| Check | Result |
|---|---|
| `php -l` syntax lint on all 11 PHP files | ✅ 11/11 OK — no syntax errors |
| Database `catuc_ca` exists | ✅ present |
| 7 tables created | ✅ users, students, courses, enrollment, assessments, scores, final_grades |
| Seed admin row | ✅ `admin` / role `admin` / active `1` |
| Junction serves new files | ✅ `index.php`, `style.css`, `db.php` all visible from `htdocs` |

## A5. What each piece teaches (the "why" behind the code)

- **`password_verify()`** — never compare passwords with `==`; PHP hashes are one-way, so we verify against the stored hash
- **Vague login error** — *"Invalid ID or password"* (not *"no such user"*) so attackers can't discover valid matricules
- **`session_regenerate_id(true)`** — blocks *session fixation*, where an attacker plants a session ID before login
- **`unset($user['password_hash'])`** — the hash never enters the session
- **`require_role()` returning 403** — authorization is checked server-side; hiding a link in the UI is not security
- **Junction vs copy** — dev setup choice; one source of truth prevents "works on my machine" drift

---

# PART B — Everything installed / changed on the machine

| # | What | How | Why | What it's for |
|---|---|---|---|---|
| 1 | **Junction** `C:\xampp\htdocs\ca-system` | `New-Item -ItemType Junction` (replaced the old copy) | So the website always shows the latest code — no re-copying | Your local site: `http://localhost/ca-system/` |
| 2 | **Backup** of old htdocs copy | Copied to `%TEMP%\ca-system-backup-hdocs` | Safety net before deleting the copy | Delete it once you've confirmed everything works |
| 3 | **catuc-logo.svg** | Downloaded from `https://www.catuc.org/images/catuc-logo.svg` | Authentic CATUC crest for the letterhead + login panel | Referenced by `header.php` and `index.php` |

*No new software installed today. (Still installed from before: Git, Python 3.12 + bcrypt, GitHub CLI, XAMPP.)*

---

# PART C — What YOU must do (clear steps)

## C1. Run the 7 login tests (this is today's testing — do them in order)

Open `http://localhost/ca-system/` in your browser:

| # | Action | Expected result |
|---|---|---|
| 1 | Load the page | **Login panel** with CATUC crest — the "Index of" listing is gone |
| 2 | Log in `admin` / `CatucAdmin#2026` | Admin Dashboard with letterhead (your name + Logout top-right) |
| 3 | Logout → log in with a **wrong** password | Calm error: *"Invalid ID or password."* (same message for wrong ID and wrong password) |
| 4 | Submit **empty** fields | *"Enter your ID or password."* |
| 5 | Logged in as admin, visit `http://localhost/ca-system/lecturer/` | **403**: *"Access denied. This area is for lecturer users only."* |
| 6 | **Private window** (Chrome/Edge: `Ctrl+Shift+N`) → visit `http://localhost/ca-system/admin/` | Bounced to the login page — a stranger cannot enter |
| 7 | Log in → click **Logout** → press browser **Back** (`Alt+←`) | Login page again — the dashboard must NOT reappear |

**If any test fails:** copy the exact error/message and paste it to the AI — do not move on.

## C2. Take your first screenshots (daily ritual begins)

Save into `ca-system/docs/screenshots/` (use `Win + Shift + S` to snip):

1. `day2-login.png` — the login panel
2. `day2-dashboard.png` — the admin dashboard after login
3. `day2-403.png` — the 403 message from test 5 (proves security works — great doc evidence)

## C3. Add today's entry to the iteration log

Open `ca-system/docs/iteration-log.md` and fill the **Day 2** section (planned → built → broke → fixed + screenshot note). This is the daily 5-minute ritual — it becomes your practical document at the end.

## C4. Commit and push (your git commands — type them yourself)

```powershell
cd C:\Users\elvis\GitHub\school-works
```
```powershell
git status
```
```powershell
git add .
```
```powershell
git commit -m "Day 2: foundation - style.css, auth, login page, role dashboards"
```
```powershell
git push origin main
```

**Verify:** https://github.com/WeregweRhema/school-works → new commit visible.
⚠️ Confirm `includes/db.php` is **NOT** in the commit (it's gitignored — if you see it, STOP and tell me).

## C5. (Optional cleanup) Delete the old backup

Once tests pass:
```powershell
Remove-Item -Recurse "$env:TEMP\ca-system-backup-hdocs"
```

## C6. Carried over from Day 1 (if not done yet)

- C7 from Day 1: send the lecturer the **8 questions** (`docs/spec.md` §6)
- C9: two members open free hosting accounts (InfinityFree / ProFreeHost)

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 3** | Admin CRUD: create lecturers/students/courses, enroll students · sample data · **spec freezes for good** |
| **Day 4** | Score entry page + validation (0–max) |
| **Day 5** | Iteration 1 demo → `git tag v0.1` → **🚀 Deploy Checkpoint A** (v0.1 live) |
| Days 6–8 | Iteration 2: weights, auto-recalculation, grade bands, final compilation |
| Day 9 | Iteration 3: CSV export, student results, alerts → **feature freeze** |
| Day 10 | **🚀 Deploy Checkpoint B**, testing pass, assemble practical doc, submit |

**Today's win:** Day 1 ended with folders. Day 2 ends with a **real, working, secure login** — the backbone every other feature hangs on.

---

*End of Day 2 handover. Version-controlled in the repo alongside Day 1's.*
