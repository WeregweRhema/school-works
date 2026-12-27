# Styleguide — "catuc.org, the working tool"

## Concept

The screen should feel like a **clean, official CATUC document** — the working sibling
of [catuc.org](https://www.catuc.org). Simple, straight, to the point. No flashy stuff.

**Design review question for every screen:** *What would catuc.org do?*

## The seven rules

1. **White background** (`#FFFFFF`), ink text — no tinted sections, no dark mode
2. **Serif headings** (Libre Baskerville), sans body (Inter) — the whole personality
3. **Hairline borders** (`1px #DEE6EC`) instead of shadows and floating cards
4. **No gradients, no animations, no hover-lifts**
5. **Left-aligned, generous whitespace** — nothing centered except the login panel
6. **Gold only as thin accents** (bars, rules) — never big fills, never small text
7. **Tables are the interface** — this is a grades system; design them well

## Tokens (sampled from catuc.org production CSS)

| Token | Hex | Use |
|---|---|---|
| `--primary` | `#348DCF` | Header letterhead, links, primary buttons |
| `--gold` | `#FBD530` | Thin accent bars, active nav underline |
| `--amber` | `#EFA831` | Paired with gold in gradient bars |
| `--ink` | `#0C121A` | Body text |
| `--muted` | `#4C5A69` | Secondary text, column headers |
| `--border` | `#DEE6EC` | Table/grid hairlines |
| `--tint` | `#E9F5FF` | Subtle background tint (tables, panels) |
| `--cream` | `#F8F1DF` | Report panel tone |
| `--danger` | `#DF2225` | Errors, below-pass |
| radius | `4px` | Everything |

## Typography

- **Headings:** Libre Baskerville, 700 (Google Fonts)
- **Body/UI:** Inter, 400/500/600 (Google Fonts)
- **All scores:** `font-variant-numeric: tabular-nums` — numbers align in columns
- **Eyebrow labels:** `.eyebrow { font-size:.7rem; letter-spacing:.3em; text-transform:uppercase; color:var(--primary) }`
- **Section heading:** serif title + gold bar underneath:
  `width:56px; height:4px; border-radius:999px; background:linear-gradient(90deg,var(--gold),var(--amber))`

## Components

| Element | Recipe |
|---|---|
| **Letterhead** (every page) | crest logo + serif "CATUC" + tracked "Bamenda, Cameroon" · gold hairline under bar · system name right · user + logout |
| **Buttons** | 1 style: `background:var(--primary); color:#fff; border-radius:4px; padding:10px 18px` — variant outline (1px border), variant danger |
| **Tables** | 1px `--border` rules · uppercase tracked column headers in `--muted` · zebra rows `--tint` · right-aligned `tabular-nums` scores · no vertical gridlines |
| **Forms** | labels above inputs · inputs `1px --border`, radius 4px, focus `--primary` · errors in `--danger` below field, registrar tone: *"Score must be between 0 and 40"* |
| **Alerts** | single line, left 3px border in green/red, tinted background |
| **Empty states** | one muted line + action: *"No scores entered yet — add your first assessment"* |
| **Login panel** | centered box, `border:4px double` primary at 40% + inset 1px frame (catuc.org admissions box) · motto footer `Fides · Ratio · Sapientia` |
| **Icons** | one set (Lucide via CDN, like catuc.org) — **never emoji as icons** |

## Print

`@media print` stylesheet: hide nav/buttons, keep tables and letterhead — grade sheets must print clean.

## Slop checklist (reject any screen that fails)

- [ ] No gradients (except the 56px gold bar)
- [ ] No emoji used as icons
- [ ] No cards-inside-cards, no big border-radius, no drop shadows
- [ ] Nothing centered except login panel
- [ ] All numbers tabular-nums and column-aligned
- [ ] Every empty table has an empty state
- [ ] Every error message written calmly and specifically
- [ ] Fonts loaded: Libre Baskerville + Inter

## File rule

**One stylesheet** `assets/css/style.css` holds all tokens and components.
**No inline `style=""` attributes on pages.** New styles go into the shared file.
Every page includes `includes/header.php` + `includes/footer.php` (the letterhead shell).
