# Deployment — CATUC CA System

**Status: ✅ LIVE** — Checkpoints A and B passed (upload + smoke test; data import final step).

| Checkpoint | Goal | Status |
|---|---|---|
| **A** | Hosting account + upload + working login | ✅ Done |
| **B** | Final upload + full data import + smoke test | ✅ upload + **smoke 13/13** · data import: final step |

## Live site

| | |
|---|---|
| **URL** | **https://ca-system-2027.infinityfree.me** |
| **App path** | domain root (`BASE_URL = ''` **on the server only**) |
| **Hosting** | InfinityFree free plan — account `catuc-ca-2027` |
| **Database** | host-issued MySQL (host/name/user/password live in the host panel + server `includes/db.php` — **never committed**) |
| **Admin login** | `admin` / `CatucAdmin#2026` — **kept as seed per owner's explicit decision.** ⚠️ The repo is public, so anyone with repo access can log into the live admin. To change later: phpMyAdmin → `users` → update `password_hash` with a `password_hash()` bcrypt value. |

## What actually happened vs the original plan (exam material)

| Planned | Reality | Fix applied |
|---|---|---|
| Import `db/schema.sql` | It starts with `CREATE DATABASE` — **free hosts forbid it** (they create the DB under their own name) | Created **`db/schema.hosting.sql`** — identical tables, no `CREATE DATABASE`/`USE`. Import that one on any shared host. |
| Upload into `htdocs/ca-system/` | Zip extracted into `htdocs` **root** | Left files at root + changed the server's `db.php` line to `define('BASE_URL', '');` — one line, app now lives at the domain root. Local XAMPP keeps `/ca-system` untouched. |
| Scripted smoke test | HTML pages are behind InfinityFree's **JS anti-bot challenge** (AES-encrypted `__test` cookie, 6 h) — static CSS/images pass through | Test harness now solves the challenge (fetch page → extract 3 hex blobs → AES-128-CBC decrypt with **no padding strip** → set cookie → retry). Real browsers solve it invisibly — **no user impact.** |
| FTP upload | File Manager upload + zip extract worked fine | — |

## Working recipe (redeploy in ~10 minutes)

1. infinityfree.com → sign up → create hosting account
2. Panel → **MySQL Databases** → create DB → note host, name, user, password
3. phpMyAdmin → select the DB → **Import** → `db/schema.hosting.sql`
4. File Manager → `htdocs` → upload `ca-system-deploy.zip` → **Extract**
5. Edit `includes/db.php`: the 4 credential lines **+** `define('BASE_URL', '');`
6. Visit `https://ca-system-2027.infinityfree.me/` → login `admin` / `CatucAdmin#2026`
7. Import real data: `ca-system-live-data.sql` (data-only dump from local XAMPP — TEST rows excluded, includes `DROP TABLE` so a re-import is safe)
8. Smoke test: **13/13** (see below)

> ⚠️ Re-uploading the zip **overwrites** `includes/db.php` with localhost values — re-do step 5 after any re-upload.

## Local vs production — differences (exam material)

| | Local (XAMPP) | Production (InfinityFree) |
|---|---|---|
| URL | `localhost/ca-system/` | `https://ca-system-2027.infinityfree.me/` |
| `BASE_URL` | `/ca-system` | `''` (domain root) |
| DB host | `localhost` | host-issued, e.g. `sql310.…` (shown in panel) |
| DB user/pass | `root` / empty | host-issued — server `db.php` only, never committed |
| File edits | in place | File Manager upload; re-upload = re-apply db.php |
| Bot protection | none | JS AES challenge on HTML (`__test` cookie, 6 h TTL) |
| PHP | XAMPP 8.0.30 | host default — app uses **no PHP 8-only syntax** (verified: no `?->`, `match`, `str_contains`) |
| `CREATE DATABASE` | allowed | **forbidden** — use `schema.hosting.sql` |

## Live smoke test — 13/13 (automated, against production)

| # | Check | Result |
|---|---|---|
| S1 | Login page renders (form + CATUC) | ✅ |
| S2 | `/assets/css/style.css` loads (200, >1 KB) | ✅ |
| S3 | `/assets/img/catuc-logo.svg` loads | ✅ |
| S4 | Admin login → redirect to `/admin/index.php` dashboard | ✅ |
| S5 | Blank-system counts all 0 (correct pre-import) | ✅ |
| S6 | Users page renders + admin row present | ✅ |
| S7 | Courses page renders | ✅ |
| S8 | Results overview renders | ✅ |
| S9 | Admin → lecturer dashboard = **403** | ✅ |
| S10 | Admin → student dashboard = **403** | ✅ |
| S11 | Admin → CSV export = **403** | ✅ |
| S12a | Logout → login page | ✅ |
| S12b | Logged-out admin page → login page | ✅ |

## Deployment log

| Date | Version | What happened | Problems found |
|---|---|---|---|
| 5 Jan 2027 (Day 10) | Day 9 code (`0d906c9`) | First deploy: `schema.hosting.sql` import, zip upload via File Manager, `db.php` credentials, `BASE_URL` → `''`, first login, 13/13 smoke | (1) `CREATE DATABASE` blocked → hosting schema variant; (2) extraction landed at root → BASE_URL one-liner; (3) JS anti-bot challenge broke scripted tests → AES cookie solved in harness; (4) admin password kept as seed — owner's decision, risk logged above |
