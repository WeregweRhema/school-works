# Deployment

Two checkpoints — **never deploy for the first time on submission day.**

| Checkpoint | When | Goal |
|---|---|---|
| **A** | End of Day 5 / morning Day 6 | v0.1 login page LIVE — proves the host works |
| **B** | Day 10 morning | Final upload + full SQL import + smoke test |

## Hosting candidates (free PHP 8 + MySQL + phpMyAdmin)

| Platform | Account created by | Status |
|---|---|---|
| InfinityFree | _member 1_ | ⬜ |
| ProFreeHost | _member 2_ | ⬜ |
| AwardSpace | fallback | ⬜ |

> Day 1 task: two members each create an account so we're never blocked by one platform.

## Deployment steps (fill in at Checkpoint A)

1. Sign up → note: control panel URL, **MySQL host** (often not `localhost`!), DB name, user, password
2. Create empty MySQL database in the host's control panel
3. Import `db/schema.sql` via the host's phpMyAdmin
4. Edit `includes/db.php` **on the server** with production credentials (do not commit)
5. Upload files via FTP/FileZilla (or host file manager) — most free hosts have no git push
6. Visit the live URL → log in with seed admin → change password
7. Record: **Live URL:** _TBD_

## Local vs production — differences to document (exam material)

| | Local (XAMPP) | Production (free host) |
|---|---|---|
| URL | `localhost/ca-system/` | `https://...` |
| DB host | `localhost` | usually something like `sql###` — check panel |
| DB user/pass | `root` / empty | host-issued credentials |
| File edits | in place | upload via FTP |
| PHP version | XAMPP's | host's — note it if something breaks |

## Deployment log

| Date | Version | What happened | Problems found |
|---|---|---|---|
| | | | |
