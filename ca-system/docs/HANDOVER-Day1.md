# Day 1 Handover Document — CATUC CA System

**Project:** Iterative Continuous Assessment (CA) System
**Repo:** https://github.com/WeregweRhema/school-works (`ca-system/` folder)
**Date:** 27 December 2026 (Day 1 of 10)
**Prepared by:** AI assistant (OpenCode) — working with Weregwe Rhema Bright

---

# PART A — Everything that was done (and why)

## A1. GitHub account linked to this machine

| Step | Detail |
|---|---|
| GitHub CLI installed | So the account can be managed from the terminal (create repos, push, edit) — see Part B |
| Device-login | `gh auth login` → you authorized at github.com/login/device (code 197F-1B1E) |
| Extra permission added | `gh auth refresh -s user` → needed to edit profile name/bio (code 0AE4-24E5) |
| Old account conflict fixed | Your machine had leftover credentials for an **old GitHub account (`rhemabright72-spec`)** stored in Windows Credential Manager. They were deleted, and `gh` was configured as git's credential helper. **All git pushes now authenticate as `WeregweRhema`.** |

**Profile updated** (via GitHub API):
- **Name:** Weregwe Rhema Bright
- **Bio:** *Software Engineering studentls CATUC (200 level) | Aspiring AI/ML engineer | Exploring how AI can transform healthcare and medicine*
- Email: **not set** — GitHub rejected it because the address is unverified (see Part C)

## A2. Repositories created (all public, all pushed)

| Repo | Purpose |
|---|---|
| `WeregweRhema/WeregweRhema` | Profile README (the front page of your GitHub) |
| `swe-projects` | Your Software Engineering projects |
| `ai-ml-projects` | Your AI/ML learning projects |
| `ai-swe-projects` | Projects that merge both |
| `school-works` | **CATUC coursework — the CA system lives here** |
| `final-year-project` | Reserved for next year's final-year project |

Each has a professional README + Python `.gitignore`. Local copies: `C:\Users\elvis\GitHub\<repo-name>`.

## A3. Research done (before writing any code)

1. **Fetched your school portal** `www.catuc.cloud/student/dashboard.php` — read its HTML + full CSS. Extracted its colors (blue `#1d4ed8`, gold `#eab308`, Inter font).
2. **Fetched the official site** `www.catuc.org` — read its HTML + full CSS (`/_next/static/chunks/…css`). Extracted the **official design system**: fonts (Libre Baskerville + Inter), colors in OKLCH, converted to hex for you:
   - primary `#348DCF` · gold `#FBD530` · amber `#EFA831` · ink `#0C121A` · muted `#4C5A69` · border `#DEE6EC` · tint `#E9F5FF` · cream `#F8F1DF` · red `#DF2225`
3. **Decision:** the CA system will look like **catuc.org — simple, straight, to the point.** All design rules frozen in `docs/styleguide.md`.

## A4. Planning artifacts produced (before code — the SWE way)

| Plan | Where it ended up |
|---|---|
| Requirements (17 functional, 5 non-functional, 8 open questions) | `docs/spec.md` |
| Data model (7 tables) | `db/schema.sql` |
| 10-day workflow, 3 iterations, 2 deployment checkpoints, team roles | `docs/spec.md` §8 + `docs/deployment.md` |
| Testing strategy (15 test cases) | `docs/testing.md` |
| Design system (tokens, components, slop checklist) | `docs/styleguide.md` |
| Daily log template with Day 1 entry | `docs/iteration-log.md` |

## A5. Day 1 scaffold — every file created, and what it's for

```
ca-system/
├── README.md                Project overview, XAMPP setup steps, iteration plan, team table
├── .gitignore               Keeps secrets (includes/db.php) and junk out of git
├── docs/
│   ├── spec.md              THE requirements document — build to this, send to lecturer
│   ├── styleguide.md        THE design rules — read before touching any CSS/markup
│   ├── iteration-log.md     Daily "planned → built → broke → fixed" journal
│   ├── testing.md           Test table — fill Actual/Pass columns as you test
│   ├── deployment.md        Hosting candidates + deployment steps + local-vs-prod table
│   └── screenshots/         v0.1.png … v1.0.png go here (evidence for the doc)
├── db/
│   └── schema.sql           Full MySQL schema (7 tables) + seeded admin account
├── includes/
│   └── db.example.php       PDO connection TEMPLATE — copy to db.php to use
├── admin/ lecturer/ student/ export/    (empty, for Iteration 1 pages)
└── assets/css/ assets/js/               (empty, for the shared stylesheet)
```

**Key details:**
- `db/schema.sql` creates database **`catuc_ca`** with tables: `users`, `students`, `courses`, `enrollment`, `assessments`, `scores`, `final_grades`.
- It seeds one **admin account**: matricule `admin`, password `CatucAdmin#2026` (a real bcrypt hash — change it after first login).
- `includes/db.example.php` contains ready-to-use PDO code (prepared statements, exceptions on) — this is the standard "example file + gitignored real file" pattern used in professional projects.

---

# PART B — Everything that was installed

| # | What | How it was installed | Why | What it's used for |
|---|---|---|---|---|
| 1 | **GitHub CLI (`gh`) v2.108.0** | `winget install --id GitHub.cli` | To link your GitHub account to this machine and manage repositories from the terminal | `gh repo create` (made all 6 repos), `gh api` (edited your profile), `gh auth` (signs git in — `git push` works without typing a password) |
| 2 | **GitHub auth token** | `gh auth login` + `gh auth refresh -s user` (you approved both in browser) | The programmatic "key" that lets git and gh act as you | Stored in Windows Credential Manager. Auto-refreshes; expires ~6 months from now (refresh token to 2027-06-26) |
| 3 | **Python package `bcrypt`** | `python -m pip install bcrypt` | To generate a **genuine** bcrypt password hash for the seed admin in `schema.sql` | Used once, to produce `$2y$10$8aBdnqa…` so `password_verify()` accepts the admin login. Nothing else in the project needs it |
| 4 | *(tried, not installed)* **shadcn/ui skills** | `npx skills add shadcn/ui` | Attempted earlier for future React work | **BLOCKED by a security audit** (unpinned command execution flagged). Not installed, not needed — the CA system is PHP, not React. Revisit only when you start React projects, and review https://skills.sh/shadcn-ui/ui/shadcn first |

**Already on your machine (not installed by me):** Git 2.55.0, Python 3.12.0, Node/npm (via `npx`), XAMPP (per you — see Part C for setup steps).

---

# PART C — What YOU must do (clear steps)

> You said XAMPP and the rest are already installed — steps below assume that.

## C1. Push Day 1 work to GitHub (if you haven't yet)

Open **PowerShell** and run one line at a time:

```powershell
cd C:\Users\elvis\GitHub\school-works
```
```powershell
git status
```
*(you should see `ca-system/` listed in red/untracked — this is git showing you the changes)*
```powershell
git add .
```
```powershell
git commit -m "Day 1: scaffold CA system - spec, styleguide, schema, docs"
```
```powershell
git push origin main
```

**Verify:** open https://github.com/WeregweRhema/school-works — you should see the `ca-system` folder and the commit.
**If any command prints an error:** copy the error text and ask me — do not skip past it.

## C2. Start XAMPP (Apache + MySQL)

1. Open **XAMPP Control Panel** (search "XAMPP" in the Start menu)
2. Click **Start** next to **Apache** → it must turn **green**
3. Click **Start** next to **MySQL** → it must turn **green**
4. If a Windows Firewall popup appears → **Allow access**

## C3. Create the database (import the schema)

1. Open your browser → go to **`http://localhost/phpmyadmin`**
2. Click the **Import** tab (top menu)
3. Click **Choose File** → navigate to `C:\Users\elvis\GitHub\school-works\ca-system\db\schema.sql`
   *(or, if you cloned into `C:\xampp\htdocs\ca-system`, use `C:\xampp\htdocs\ca-system\db\schema.sql`)*
4. Click **Go** at the bottom
5. **Success check:** on the left sidebar you should see a database called **`catuc_ca`** — expand it and confirm **7 tables**: `users`, `students`, `courses`, `enrollment`, `assessments`, `scores`, `final_grades`

## C4. Make the project reachable in the browser

The web server serves files from `C:\xampp\htdocs\`. Two options:

**Option 1 (recommended): copy the folder there**
```powershell
Copy-Item -Recurse "C:\Users\elvis\GitHub\school-works\ca-system" "C:\xampp\htdocs\ca-system"
```

**Option 2 (keeps one copy): create a symlink**
```powershell
New-Item -ItemType Junction -Path "C:\xampp\htdocs\ca-system" -Target "C:\Users\elvis\GitHub\school-works\ca-system"
```
*(With Option 2, edits in GitHub folder = changes on the site, no re-copying.)*

## C5. Create `includes/db.php`

1. Open PowerShell:
```powershell
Copy-Item "C:\xampp\htdocs\ca-system\includes\db.example.php" "C:\xampp\htdocs\ca-system\includes\db.php"
```
*(If you used a symlink, copy inside the GitHub folder instead: `C:\Users\elvis\GitHub\school-works\ca-system\includes\`)*

2. **Why:** `db.php` holds your local database credentials. It is **gitignored** so real passwords never go to GitHub — this is professional practice, not an inconvenience.
3. For XAMPP you do **not** need to edit it — the defaults (`root`, empty password) are correct.

## C6. First login (test the whole chain)

1. Go to **`http://localhost/ca-system/`**
2. **Expected:** a login page (mostly plain — there's no UI code yet, that starts Day 2)
3. Log in:
   - **Matricule / Staff ID:** `admin`
   - **Password:** `CatucAdmin#2026`
4. ⚠️ There is no admin dashboard yet — Day 1 has no PHP pages. **If you see a PHP fatal error about a missing page, that's expected**; the important thing is Apache serves the folder and the DB connects.
5. **Immediately change the admin password** once the change-password feature exists (Iteration 1), or at minimum note it in the team docs: `CatucAdmin#2026` is public in the repo — every member must know it, outsiders must not.

**Troubleshooting quick table:**

| Symptom | Fix |
|---|---|
| `localhost` refuses to connect | Apache not running (C2) |
| phpMyAdmin 404 | Apache not running, or wrong URL |
| Import error in step C3 | Re-choose the file; make sure you clicked **Go**, and check you're not already inside another database |
| "Database connection failed" page | MySQL not running (C2), or you skipped C5 |

## C7. Email/message the lecturer — the 8 confirmation questions

Copy-paste this to him (WhatsApp/email), then record his answers in `docs/spec.md` §6:

> Dear [Lecturer], our group has drafted our understanding of the Iterative CA System project. Kindly confirm these points so we build exactly to your expectation:
> 1. Is the Continuous Assessment total out of **30 or 40** marks (or configurable per course)?
> 2. What **grade bands** should we use (A/B/C/D/F thresholds), and which GPA scale?
> 3. Should the **final exam score** also be entered into the system for the final compilation?
> 4. Is a **CSV export** sufficient for reports, or is **PDF** required?
> 5. Should we **seed an admin account**, or will you create users?
> 6. What **sections/markings** should the practical document contain?
> 7. Do you recommend a particular **free hosting platform**?
> 8. Is the **live hosted URL** part of the assessment?
> We are building iteratively (v0.1 login+data, v0.2 calculations, v0.3 reports) and will show progress at each stage. Thank you.

## C8. Group meeting — Day 1 agenda (send to the group chat)

Agenda items (15 minutes):
1. **Walk the spec** — open `ca-system/docs/spec.md` together; everyone reads the requirements table
2. **Sign roles** — fill the table in `ca-system/README.md`:
   - Auth lead (login/sessions) — *start first, everyone depends on it*
   - Admin CRUD (users, courses, enrollment)
   - Score entry
   - Calculations (`functions.php` — the heart)
   - Reporting (CSV, alerts)
   - Docs + Git + integration *(you)*
3. **Dependency rule:** Auth → CRUD → Scoring → Calculation → Reporting — nobody builds downstream before the schema exists (it does — Day 1)
4. **Daily rhythm:** 10-min morning standup in the chat (each says today's task + blockers) · every member adds 5 lines to `iteration-log.md` each evening · commit before ending each day
5. **Definition of done:** works in browser · validates bad input · survives refresh · committed with a proper message · screenshot logged
6. **Feature freeze:** no new features after Day 9 evening

## C9. Create free hosting accounts (2 members, insurance for Checkpoint A)

Two different members each register on:
1. **InfinityFree** — https://infinityfree.com (first choice)
2. **ProFreeHost** — https://profreehost.com (backup)

Steps once registered:
1. Create a hosting account → note: control panel URL, **MySQL host** (often NOT `localhost`), database name, DB user, DB password
2. Create an empty MySQL database in the panel
3. Record everything in `ca-system/docs/deployment.md` (the candidate table is waiting)

*You do NOT deploy yet — that's Checkpoint A at end of Day 5. Today you only secure the accounts.*

## C10. (Optional, 2 minutes) Finish your GitHub profile

- **Verify your email:** github.com/settings/emails → then your profile can show it
- **Upload an avatar:** github.com/settings/profile
- **Pin your repos:** your profile page → *Customize your pins* → pin the 5 project repos

---

# Part D — What happens next

| Day | Focus |
|---|---|
| **Day 2** | Everyone confirms XAMPP + login works; roles signed; **Iteration 1 begins** — auth lead builds login + session guards; UI lead builds `assets/css/style.css` from the styleguide |
| Days 3–5 | Iteration 1 finishes → **🚀 Checkpoint A: v0.1 live** on free hosting |
| Days 6–8 | Iteration 2: weights, auto-recalculation, grades |
| Day 9 | Iteration 3: CSV, alerts → feature freeze |
| Day 10 | **🚀 Checkpoint B**, testing, assemble practical doc from `docs/` → submit |

**Golden rule of this project:** *docs as you go.* Screenshot + 3 lines in `iteration-log.md` every evening = the practical document writes itself at the end.

---

*End of handover. Everything above is also in the repository — this file is version-controlled so your group can read it anytime.*
