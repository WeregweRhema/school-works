# CATUC Continuous Assessment (CA) System

A web application that tracks, calculates and updates student Continuous Assessment
grades progressively — scores entered throughout the term, totals recalculated on
every entry, final grades compiled from CA + exam.

**Course project for:** Introduction to SWE & Web Technologies · CATUC Bamenda

## Stack (course syllabus only)

HTML · CSS · JavaScript · **PHP** · **MySQL** · XAMPP (local) · free PHP hosting (live)

## Repository structure

```
ca-system/
├── README.md              ← you are here
├── docs/                  ← the practical document lives here
│   ├── spec.md            ← frozen requirements (Day 1)
│   ├── styleguide.md      ← design rules (catuc.org style)
│   ├── iteration-log.md   ← daily development log
│   ├── testing.md         ← test cases + results
│   ├── deployment.md      ← hosting steps
│   └── screenshots/       ← v0.1.png … v1.0.png
├── db/
│   └── schema.sql         ← full database + seed admin (import this)
├── includes/
│   ├── db.example.php     ← config template → COPY to db.php
│   ├── db.php             ← (gitignored — never committed)
│   ├── auth.php           ← session + role guards
│   └── functions.php      ← calculate_CA(), grade_band() — single source of truth
├── admin/  lecturer/  student/  export/
├── assets/  css/  js/
└── index.php              ← entry point (login)
```

## Local setup (XAMPP)

1. Install **XAMPP** → start **Apache** and **MySQL**
2. Clone this repo into `C:\xampp\htdocs\` (or copy the `ca-system` folder there)
3. Create the database: open `http://localhost/phpmyadmin` → Import → `db/schema.sql`
   (creates database `catuc_ca` + all tables + seed admin)
4. Create your config: copy `includes/db.example.php` → `includes/db.php`
   (XAMPP defaults are already correct: root / no password)
5. Open `http://localhost/ca-system/` → log in with the seed admin:
   - **Matricule/ID:** `admin`
   - **Password:** `CatucAdmin#2026` ← **change it immediately** (see `docs/spec.md`)

## Iterations

| Version | Days | Contents |
|---------|------|----------|
| v0.1 | 2–5 | Login (Admin/Lecturer/Student), courses, students, score entry · 🚀 deploy |
| v0.2 | 6–8 | Weights, auto-recalculation, grade bands, final compilation |
| v0.3 | 9 | CSV export, student results, below-pass alerts |
| v1.0 | 10 | Testing, documentation, final deployment |

## Design

Looks like catuc.org — simple, straight, to the point. See
[`docs/styleguide.md`](docs/styleguide.md) before touching any CSS or markup.

## Team

| Role | Member |
|------|--------|
| Auth (login/sessions) | _TBD — Day 1 sign-up_ |
| Admin CRUD | _TBD_ |
| Score entry | _TBD_ |
| Calculations | _TBD_ |
| Reporting | _TBD_ |
| Docs + Git + integration | _TBD_ |
