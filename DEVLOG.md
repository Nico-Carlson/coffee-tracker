# Devlog for Coffee Tracker

## Goal

- This is an app that is able to track pour over history. I wanted an app where i can store all my favorite coffees. What went right, and what went wrong.

## Stack

- PHP 8.x, PDO, MySQL/MariaDB, XAMPP, vanilla HTML/CSS

## Features

- create users, log in/out, add/delete different beans (with optional bag photos), add/edit/delete different brews, view brew history, view brew metrics, admin per-method default settings

## How to work with me (instructions for any assistant)

- I write all the code myself to learn it. Show only the lines that change, and
  send a whole file only when it fixes syntax or style errors LazyVim flags.
  (When I explicitly ask you to write a file, do that.)
- One step at a time. Wait for my output before the next step. Never queue a
  list of steps.
- Tell me when to commit, branch, merge and tag. Give git commands with the
  message inline (`-m`), never open the editor.
- After every commit, tell me to push it (`git push`; the first push of a new
  branch is `git push -u origin <branch>`). Do not wait until the merge.
- Say when something is a guess. Ask me to paste output instead of assuming
  database or file state.
- Keep this file current: record context, decisions and gotchas as we go.

## Context

- Purpose: final project for the web programming course ("PHP Mini-Site",
  theme: Student's Choice, 100 pts). **Final rubric posted 2026-12-03**; see
  "Rubric compliance" below, which is now the source of truth. 
- Instructor requirements seen earlier (still apply): (1) store images in the
  database, (2) an admin sign-in page that lets the admin change certain settings.
- **Deliverables (4 separate items):**
  1. Source code: all PHP and HTML files, submitted separately (not zipped).
  2. One `.sql` file: creates the DB and all tables, inserts the five required
     sample content items (with a real image file), may include an admin account.
  3. Screenshots of the major pages OR a written walk-through.
  4. A separate ZIP of the whole project folder (images, CSS, other assets).
     Do not zip the source files together with it.

## Environment

- XAMPP on Linux (Arch), updated 2026-12-02. PHP 8.5.13 (`/opt/lampp/bin/php -v`).
  The old "do not upgrade" decision is dropped. Docker, when done, should pin
  the same major version as XAMPP (8.5, not 8.4); check code against 8.5.
- `~/main-vault/School/Web-Programming/wp` is a symlink to `/opt/lampp/htdocs/wp`,
  a real folder in the new XAMPP install. Nothing needed changing.
- Database changes are applied by hand in phpMyAdmin from files in
  `database/migrations/` (numbered, run in order). Regenerate `schema.sql` from
  the live DB after migrations.
- LazyVim shows PSR-12 style warnings. Follow them: function braces on their own
  line, braces on every `if`, spaces around operators and after casts.

## Code map

- Root pages: `index`, `login`, `logout`, `newUser`, `coffees`, `newBrew`,
  `editBrew`, `brewHistory`, `metrics`, `admin`, `image`, `errors`. `delete/`
  holds the two delete handlers. `includes/` holds `db_connect.php`
  (git-ignored; template is `db_connect.example.php`), `auth.php`, `helpers.php`,
  and the nav files (`brewNav.php`, `signInNav.php`).
- `includes/auth.php`: `requireLogin()`, `requireAdmin()` (checks
  `!empty($_SESSION['isAdmin'])`).
- `includes/helpers.php`: `post()`, `e()` (escape output, use it for all echo),
  `parseBrewTime()`, `formatBrewTime()`, `readBrewInput()` (validates the brew
  form, returns `[params, errors]`), `csrfToken()`, `csrfField()`, `csrfValid()`,
  `prepareBagImage()` (validates MIME via `finfo`, resizes with GD to <= 1000 px
  wide, re-encodes JPEG at quality 82, enforces < 900 KB).
- Tables: `tblUser` (includes `isAdmin`), `tblCoffee` (unique per user + name),
  `tblMethod` (lookup table with per-method brew defaults), `tblBrew`
  (`coffeeId` FK to `tblCoffee` `ON DELETE CASCADE`, `methodId` FK to
  `tblMethod` `ON DELETE RESTRICT`), `tblCoffeeImage` (1:1 `coffeeId` FK to
  `tblCoffee` `ON DELETE CASCADE`, stores `MEDIUMBLOB`).

## Conventions and gotchas

- PDO prepared statements everywhere; every query on user data has
  `userID = :uid` in the WHERE.
- PDO can return IDs as strings. Cast to int before any strict `in_array`.
- Deleting a coffee also deletes its brews and bag image (`ON DELETE CASCADE`).
- `declare(strict_types=1)` is not enabled yet: `formatBrewTime(?int)` can
  receive numeric strings from PDO. Add it after checking every caller.
- MariaDB `max_allowed_packet` is `1048576` (1 MB) while PHP `upload_max_filesize`
  and `post_max_size` are `40M`. Any blob stored in MariaDB must stay under
  900 KB after compression so packet overhead never trips an insert failure.
- Git: one descriptive branch per piece of work; commit after each working
  step; merge to `main` with `--no-ff` when a branch is done; tag each
  finished milestone before deleting a branch. Do not merge a schema change
  before the code that uses it works (this was done once: `main` briefly had
  a NOT NULL column the forms did not fill).

## Workflow notes

- Shell is fish: quote globs (`--include="*.php"`). Editor is LazyVim (nvim) and
  flags PSR-12 style issues; fix them.
- Local tools: XAMPP at `/opt/lampp`, so `/opt/lampp/bin/mysqldump`,
  `/opt/lampp/bin/mysql`, `/opt/lampp/bin/php`. The MySQL user in
  `db_connect.php` cannot CREATE DATABASE, so a scratch database for testing a
  restore is not possible until Docker.
- `includes/db_connect.php` holds real credentials. Confirmed 2026-11-09: it is
  git-ignored (`.gitignore` line 2), not tracked, and never appeared in history
  (`git log --all -- includes/db_connect.php` is empty).
- Git: one descriptive branch per piece of work; commit after each working
  step; merge with `git merge --no-ff -m "<message>" <branch>`; tag
  milestones before deleting the branch. Tags so far:
  `brews-linked-by-coffee-id`, `utf8mb4-schema-cleanup`, `style-security-review`,
  `csrf-protection`, `brew-methods`, `admin-settings`.
- Schema changes go in numbered files in `database/migrations/`, run by hand in
  phpMyAdmin. The matching code must change in the same sitting: do not test
  between the two (a NOT NULL column briefly broke inserts once).
- phpMyAdmin: `DATABASE()` can be `information_schema`, so filter by
  `TABLE_NAME LIKE 'tbl%'`. `SHOW CREATE TABLE` output is truncated; use
  `information_schema` queries instead.
- Push main and tags after each merge; run git fetch before starting work, since GitHub’s web interface can add commits.
- PHP-CS-Fixer config is .php-cs-fixer.dist.php at the repo root (@PSR12); always dry-run (--dry-run --diff) before fixing, because templates mix PHP and HTML.

## Rubric compliance (final PHP Mini-Site rubric, 100 pts)

| Category (pts) | What the rubric wants | Status / what to do |
|---|---|---|
| Theme & landing page (10) | One theme; home page introduces it and links to Create Account, Login and other pages | Check `index.php`: theme intro text, links to `newUser.php`, `login.php` and the content page |
| Registration (10) | First name, last name, username (email allowed), password; saved in MySQL; no blank fields; no duplicate usernames | Duplicate check and password rules done (`newUser.php`, SQLSTATE `23000`). **Check** that `tblUser` and the form have first name AND last name; add both (migration `011`) if not. Check blank-field errors for every field |
| Login / logout (10) | Authenticates and routes to the content page; logout ends session, lands on a public page | Done in `login.php`, `logout.php`. **Check** login redirects to the content page and logout lands on a public page |
| Protected content + access (10) | Only logged-in users see the content page | `requireLogin()` exists. **Check** it is the first thing on the content page and `image.php` |
| Content item + keyword filter (10) | Each item has a picture, TWO descriptive facts and a keyword; users filter by keyword | **Gap.** `tblCoffee` has a photo but no keyword or two-fact fields, and there is no filter. See "Content model decision" |
| Admin access (10) | Admin-only access enforced | Done (`isAdmin`, `requireAdmin()`, `admin.php`). **Check** a non-admin gets `errors.php` |
| Admin actions (10) | Delete users; add, edit and delete content (images, descriptions, keywords). Or add and delete content | **Gap.** `admin.php` only edits per-method brew defaults. Needs user delete plus content add/edit/delete |
| Database & SQL (5) | Tables well structured; SQL file runs cleanly | Schema is normalized. **Gap:** `schema.sql` is not yet tested on a fresh DB and has no `CREATE DATABASE` |
| Five pre-loaded items (5) | Five sample items appear right after install, with a real image file | **Gap.** `schema.sql` seeds only the 7 brew methods. `DemoSeeder.php` is a CLI script, so it does not count as part of the `.sql` file |
| Styling & UX (10) | Some color, basic layout, one or two static theme images | CSS exists (`assets/coffee.css`). **Check** for at least one static theme image (logo or hero) on the landing page; add if missing |
| Code quality & AI policy (10) | Descriptive variables; clearly commented code; AI use disclosed in comments | **Gap:** audit needed, see "Next steps" 6 |

### Content model decision (decide before building anything)

The rubric's "content" needs a picture, two facts and a keyword, shown to every
logged-in user, with admin-managed items. My coffees are per-user and brews are
personal, so a new grader account would see an empty content page.

- **Option A (small):** add `keyword`, `factOne`, `factTwo` to `tblCoffee`, filter
  `coffees.php` by keyword, seed the five items under a demo/admin user. Risk:
  other users still see nothing.
- **Option B (recommended):** new shared table, e.g. `tblContent` ("Coffee
  Library"): `contentId`, `title`, `keyword`, `factOne`, `factTwo`, image
  (`MEDIUMBLOB` + `mimeType`, same pattern as `tblCoffeeImage`). All logged-in
  users can browse and filter it; only admins add, edit and delete. Personal
  coffees and brews stay as the extra feature. This matches the rubric's admin
  and "five items appear immediately" wording most directly.
- Either way: the image endpoint needs a variant that serves shared content
  without the `c.userID = :uid` filter (still `requireLogin()`).

### SQL file notes

- Needs `CREATE DATABASE IF NOT EXISTS ...; USE ...;` at the top, all tables
  (users, content, coffee, brew, method, images) and the method seed.
- Five sample content rows each with a real image. Insert with `UNHEX('...')`
  (hex doubles the size) or use `LOAD_FILE` only if the FILE privilege exists.
  Keep each image around 100 KB or less and use one INSERT per image, because
  `max_allowed_packet` is 1 MB.
- Optional admin account: bcrypt hash generated with `password_hash()` in PHP;
  write the username and password in the walk-through.
- **Test it for real:** the `nico` user cannot create databases, but XAMPP's
  `root` can (guess: no password by default). Try
  `/opt/lampp/bin/mysql -u root < schema.sql` against a fresh database name. This
  removes the "needs Docker" blocker.
- Do not use the `--no-data` dump alone: it drops the seed rows (see the
  `schema-seed-methods` entry).

## Status

- [x] Brews linked to coffees by foreign key (`coffeeId`); `coffeeType` dropped
- [x] New/edit brew, brew history and coffees pages use `coffeeId` (JOINs)
- [x] Tables on utf8mb4; PDO connection on utf8mb4 with explicit options
- [x] `schema.sql` regenerated from the live database
- [x] Demo-data seeder (`database/seeds/DemoSeeder.php`)
- [x] Style/security review: all files reviewed (see the 2026-11-09 entry)
- [x] CSRF tokens on every state-changing POST form, plus `SameSite=Lax`
  (merged, tagged `csrf-protection`, 2026-11-10)
- [x] Brew methods lookup table, NOT NULL + FK constraint (migrations `006`–`007`),
  new/edit forms, history Method column, and seeder (merged, tagged `brew-methods`)
- [x] Admin sign-in + settings page (`isAdmin` on `tblUser`, `requireAdmin()`,
  per-method defaults on `tblMethod`, dynamic prefill in `newBrew.php`,
  migrations `008`–`009`; merged, tagged `admin-settings`, 2026-12-02)
- [x] Images in the DB: `tblCoffeeImage` (migration `010`), `image.php?id=`,
  `prepareBagImage()` GD resize/compression, `coffees.php` transactional
  upload and card display (merged, tagged `coffee-images`)
- [x] `schema.sql` includes `tblCoffeeImage` and seeds the seven brew methods
- [ ] Replace browser `confirm()` popups with a styled `<dialog>` modal (optional; keep the
  cascade warning on coffee delete)
- [ ] `declare(strict_types=1)` after checking callers (optional; PDO ints vs `?int` params)
- [x] Metrics dashboard: KPI cards, by roast, by coffee, date range filter
  (by process and charts not done)
- [ ] Router and repositories (MVC), JSON API, async search (optional, not in rubric)
- [ ] Docker (PHP 8.5 pinned) and CI with PHPStan and PHP-CS-Fixer (optional, not in
  rubric; the clean-install test of `schema.sql` is now required, see Next steps 4)
- [ ] Rubric: shared content table with picture, two facts, keyword (Option B)
- [ ] Rubric: keyword filter on the content page
- [ ] Rubric: admin deletes users and adds/edits/deletes content
- [ ] Rubric: `schema.sql` with CREATE DATABASE, all tables, five sample items with real images, optional admin
- [ ] Rubric: landing page theme intro and static theme image(s)
- [ ] Rubric: comment and variable-name audit, AI disclosure comments
- [ ] Rubric: package the four deliverables
- [ ] README refresh and new screenshots (`docs/screenshots` are from before
  the refactor; retake for the rubric's screenshots deliverable). Demo video optional
- [x] Course rubric checked 2026-12-03 (see Rubric compliance; new tasks are in Next steps)

## Future features

- Optional HEIC/HEIF conversion if CLI tools (`heif-convert` / `magick`) are added.
- Replace or remove an existing coffee bag photo without deleting the coffee.
- Change the favicon to a coffee-themed icon.
- Transition to a mobile app (the JSON API is the first step).
- Optional schema tightening: `roast` as ENUM, drop NOT NULL on optional text
  columns, add `createdAt`/`brewDate` precision if the dashboard needs it.
- Sortable table columns on the metrics page (click a header to toggle). Do it
  server-side with `?sort=` and `?dir=` mapped through a whitelist array to a
  fixed `ORDER BY` fragment, since column names cannot be bound parameters.
- Optional: fix or delete the early test brews with implausible `totalSeconds`.

## Next steps (in order)

Rubric items first, by points at risk. One step at a time, as always.

1. **Verify what already exists** (grep or browser): `index.php` links and theme
   text; first and last name in `newUser.php` and `tblUser`; login redirect target;
   logout destination; `requireLogin()` placement on every protected page; a
   static theme image on the landing page.
2. **Decide the content model** (Option A or B above), then write migration `011`
   (content table or columns, plus first/last name if missing). Change the code in
   the same sitting.
3. **Content page**: show picture, two facts and keyword; add the keyword filter
   (whitelist or bound parameter; a keyword dropdown built from the DB is simplest).
4. **Admin page**: delete users (POST, CSRF token, cannot delete yourself or the last
   admin; cascades remove their data) and add/edit/delete content with image upload
   (reuse `prepareBagImage()`).
5. **SQL file**: rebuild `schema.sql` with `CREATE DATABASE`, all tables, method seed,
   five content items with real images, optional admin. Test on a fresh database
   as XAMPP `root`; confirm the five items show right after install and the
   admin login works.
6. **Quality pass**: every file has a header comment and comments on non-obvious
   logic; rename short or vague variables; add `// AI assistance used for
   debugging this section` where AI helped debug. Be honest: if an AI helped with
   anything beyond debugging (for example the style/security reviews or CSRF
   design in this log), ask the instructor how to handle it rather than leaving
   it undisclosed.
7. **Styling check**: some color, basic layout, one or two static theme images.
8. **Package the four deliverables**: separate source files; the `.sql`; retaken
   screenshots of every major page (landing, register, login, content with filter,
   admin) or a written walk-through (include admin and demo credentials); a
   separate ZIP of the project folder. Before zipping, make sure `db_connect.php`
   does not ship real credentials (use a safe local user or tell the grader to copy
   `db_connect.example.php`), and leave out `.git`.
9. Only after all of the above: README refresh, optional video, then the optional
   roadmap (recipes, Docker, CI, router/API).

- New chat: paste this file first, plus the file being edited.

## Changelog

### 2026-12-03: Final rubric posted

- **Change:** the instructor posted the final "PHP Mini-Site" rubric (100 pts).
  Added "Rubric compliance", the content model decision, SQL file notes and a
  rewritten Next steps list. Updated Context (deliverables, video now optional,
  stale deadline removed) and the AI-policy rule.
- **Biggest gaps:** content needs picture + two facts + keyword + keyword filter;
  admin must delete users and manage content; `schema.sql` needs `CREATE DATABASE`,
  five seeded content items with real images, and a clean-install test; AI
  disclosure comments and a comment audit.
- **Not required, so paused:** Docker, CI, router/API, modal, strict types.

### 2026-12-02: Seed methods in schema.sql (branch `schema-seed-methods`)

- **Problem:** `schema.sql` created `tblMethod` but left it empty, so a fresh
  install could not save brews.
- **Change:** added `INSERT IGNORE` for the seven methods and their defaults,
  with explicit IDs because the seeder relies on 1-7.
- **Not tested:** loading into an empty database (do this with Docker).
- **Gotcha:** a `--no-data` dump drops these rows, so re-add the `INSERT` after
  regenerating `schema.sql`.

### 2026-12-02: Coffee bag images (branch `coffee-images`, merged)

- **Schema (`010_add_coffee_images.sql`):** added `tblCoffeeImage` (`imageId`,
  `coffeeId` UNIQUE FK to `tblCoffee` `ON DELETE CASCADE`, `mimeType`,
  `byteSize`, `imageData` `MEDIUMBLOB`, `uploadedAt`). Separate table keeps
  blobs out of normal `tblCoffee` queries.
- **Image endpoint (`image.php`):** requires `requireLogin()`, validates `?id=`,
  joins `tblCoffeeImage` to `tblCoffee` with `WHERE c.userID = :uid`, checks
  MIME whitelist (`image/jpeg`, `image/png`, `image/webp`), sends
  `Content-Type`, `Content-Length`, `X-Content-Type-Options: nosniff`, and
  `Cache-Control: private, max-age=3600`.
- **Upload & GD compression (`includes/helpers.php`, `coffees.php`):**
  `prepareBagImage()` accepts JPEG/PNG/WebP up to 15 MB, verifies MIME via
  `finfo`, downscales images wider than 1000 px with GD, re-encodes as JPEG
  (quality 82), and enforces a 900 KB limit so inserts stay below MariaDB's
  `max_allowed_packet` (`1048576`). `coffees.php` inserts the coffee and
  optional image inside a PDO transaction and renders `<img class="bag-photo">`
  when `MAX(i.imageId) IS NOT NULL`.
- **CSS (`assets/coffee.css`):** added `.bag-photo` (`aspect-ratio: 4 / 3`,
  `object-fit: cover`) and updated `.bag` grid areas for desktop, tablet
  (`<= 900px`), and phone (`<= 600px`).
- **Gotchas:**
  - `max_allowed_packet` is 1 MB while PHP allows 40 MB uploads; server-side GD
    downscaling is required for phone photos.
  - Missing `enctype="multipart/form-data"` on the `coffees.php` form caused
    `$_FILES['bagImage']` to arrive empty until fixed.
  - Putting the file input inside the coffee-card `foreach` rendered a file
    picker on every card instead of the `Add a coffee` form.

### 2026-12-02: Admin role and per-method brew defaults (branch `admin-settings`, merged)

- **Schema (`008_add_admin_role.sql`, `009_add_method_defaults.sql`):** added
  `isAdmin TINYINT(1) NOT NULL DEFAULT 0` to `tblUser` and six default columns
  (`defaultCoffeeGrams`, `defaultWaterGrams`, `defaultWaterTemp`,
  `defaultGrindSize`, `defaultBloomTime`, `defaultTotalSeconds`) to `tblMethod`,
  seeded with method-appropriate defaults for all 7 methods.
- **Auth & Nav (`login.php`, `includes/auth.php`, `includes/brewNav.php`):**
  `login.php` stores `(int) $user['isAdmin']` in `$_SESSION['isAdmin']`;
  `requireAdmin()` redirects non-admins to `errors.php`; `brewNav.php` shows
  the `Admin` link only when `!empty($_SESSION['isAdmin'])`.
- **Admin page & New Brew prefill (`admin.php`, `newBrew.php`):** `admin.php`
  lets admins edit and validate each method's defaults with CSRF protection.
  `newBrew.php` loads all method defaults from `tblMethod`, prefills the form
  on load (preserving `$_POST` on validation errors), and swaps defaults live
  via JS when `#methodId` changes.
- **Merged & tagged:** `admin-settings` merged into `main` (`490a0b5`), tagged
  `admin-settings`.

### 2026-12-02: Method column and seeder (branch `brew-methods`)

- **Done:** `brewHistory.php` JOINs `tblMethod` and shows a Method column
  (empty-state `colspan` is now 10). `DemoSeeder.php` writes `methodId` from a
  fixed cycle `[1, 1, 1, 1, 2, 3, 4, 5, 6, 7]`, so the demo user has 24 Pour over
  and 6 of each other method. The cycle uses no `mt_rand`, so the earlier roast
  counts and ratings are unchanged. Checked with a GROUP BY on the demo user.
- **Mobile pass (separate commit):** `coffee.css` restyled for phones; the
  history table cells got `data-label` attributes, a `viewport-fit=cover` meta
  tag and an empty-state row. Commits: `2f30749` (CSS), `63f8e9a` (Method column).
- **Completed:** migration `007` (`methodId` NOT NULL + FK `fk_brew_method`,
  `ON DELETE RESTRICT`), regenerated `schema.sql`, merged and tagged `brew-methods`.
- **Gotchas:**
  - Run git commands from inside the repo; outside it `git diff` just prints usage.
  - `git diff` opens a pager, so press `q`, or use `git --no-pager diff`.
  - A stray `tyles"` file appeared from a bad paste (a redirect). It held
    pasted diff output. Delete it with `rm 'tyles"'` if it's still there.

### 2026-11-10: Brew methods (branch `brew-methods`)

- **Decision:** a fixed shared list of methods (lookup table), not user-defined.
  Seeded: Pour over (1), French press (2), AeroPress (3), Espresso (4), Moka
  pot (5), Cold brew (6), Automatic drip (7). Add more with a new migration.
- **Migration `006_add_brew_methods.sql`:** creates `tblMethod` (unique name),
  seeds it, adds `tblBrew.methodId` as NULLABLE and backfills every existing
  brew to Pour over. Checked: 70 brews, 0 missing `methodId`.
- **Order of work:** nullable column first, code second, NOT NULL + foreign key
  last (migration 007). That avoids the broken-inserts problem from the
  `coffeeId` change.
- **Code:** `readBrewInput()` now takes `($allowedCoffeeIds, $allowedMethodIds)`
  and returns `:methodId`; `newBrew.php` and `editBrew.php` load the method list,
  show a Method dropdown and write `methodId`.
- **Gotcha:** with `EMULATE_PREPARES => false`, PDO throws on a bound parameter
  the SQL does not use, so `helpers.php` and both pages had to change together.

### 2026-11-10: CSRF tokens, part 2 (branch `csrf-tokens`)

- **Wired:** add-coffee form (`coffees.php`), `newBrew.php`, the save branch of
  `editBrew.php`, `login.php`, `newUser.php`, and logout. Each POST branch
  starts with `if (!csrfValid())` and sends "Your form expired" to `errors.php`.
- **Gotcha:** `csrfValid()` takes no argument and reads `$_POST['csrfToken']`
  itself. Check an existing helper's signature before calling it.
- **Edit button decision:** the form in `brewHistory.php` posts only `brewID`
  (no `save`), so `editBrew.php` treats it as a load and writes nothing. It has
  no token on purpose; a forged request can only display the form.
- **Logout:** now a POST form with a token in both nav files (`.logout-form`,
  `.logout-btn` in `coffee.css`). `logout.php` calls `session_start()` itself,
  so it requires `includes/helpers.php` directly. A plain GET just redirects
  home. A login page left open across a logout will say "form expired".
- **Session cookie:** `session_set_cookie_params()` sets `SameSite=Lax` and
  `HttpOnly` before `session_start()` in `db_connect.php`. `secure` is left off
  because XAMPP is plain HTTP; turn it on with Docker and HTTPS.
- **Template drift fixed:** `db_connect.example.php` had no `session_start()`,
  no `helpers.php` require and no `$dbStatus`, so a fresh clone would not run.
  It now mirrors the real file. Update both whenever one changes.
- **Final check:** every file with `method="post"` also uses `csrfField()`;
  `brewHistory.php` checked per form (delete has a token, Edit does not).
- **Tested by hand:** each form works normally, and a tampered `csrfToken`
  lands on the error page with nothing changed.
- **Known gaps:** no login rate limiting, no `secure` cookie flag yet.

### 2026-11-09: CSRF tokens, part 1 (branch `csrf-tokens`, not merged yet)

- **Why:** the delete handlers pass every existing check (POST only, logged in,
  `userID` scoped) when another site auto-submits a hidden form with the user's
  session cookie. Tokens prove the user actually loaded our form.
- **Helpers** in `includes/helpers.php`: `csrfToken()` (one random token per
  session, `bin2hex(random_bytes(32))`), `csrfField()` (hidden input, goes in
  every POST form) and `csrfValid()` (`is_string()` guard, then
  `hash_equals()`, so a posted `csrfToken[]` cannot throw).
- **Wired so far:** the delete forms in `brewHistory.php` and `coffees.php`, and
  the matching checks in `delete/deleteBrew.php` and `delete/deleteCoffee.php`.
  A failed check sets `errMessage` ("Your form expired...") and redirects to
  `errors.php`. The check goes after the POST/id guard and before the `try`.
- **Tested by hand:** both deletes work normally; editing the hidden
  `csrfToken` value to `bad` in dev tools lands on the error page and nothing
  is deleted.
- **Done in part 2 (see above), in this order:**
  1. Add-coffee form and POST branch in `coffees.php`.
  2. `newBrew.php`.
  3. `editBrew.php`. Guess, check the file first: it probably takes a POST from
     the Edit button in `brewHistory.php` to load the brew and a POST to save
     it. The save needs a token; the Edit button form in `brewHistory.php` may
     need one too, depending on how the page tells the two apart.
  4. `login.php` and `newUser.php`. These need tokens as well ("login CSRF"),
     even though nobody is logged in. The session already exists from
     `db_connect.php`.
  5. Logout: change the link in both nav files to a small POST form with a
     token, and make `logout.php` check it. Closes the logout-by-GET gap.
  6. Optional second layer: set `SameSite=Lax` explicitly where the session
     starts (`includes/db_connect.php` line 22, before `session_start()`).
  7. Final check: grep every `method="post"` and `method="POST"` form against
     `csrfField` so none are missed. Then merge with `--no-ff` and tag.
- **Talking point:** tokens plus `SameSite` cookies is defense in depth, since
  modern browsers already default session cookies to `Lax` but tokens do not
  depend on browser behavior.
- **Gotcha:** the token must be in the form of any `<dialog>` modal later, so
  the modal work comes after this.

### 2026-11-09: Style/security review, part 2 (branch `review-untouched-files`)

- **Reviewed:** `logout.php`, `index.php`, `errors.php`, `delete/deleteBrew.php`,
  `includes/brewNav.php`, `includes/signInNav.php`. This finishes the review.
- **logout.php:** also clears the session cookie after `session_destroy()`.
  Logout is still a GET, so it can be triggered cross-site (nuisance only);
  becomes a POST form with the CSRF work.
- **index.php:** removed a stray docblock, `==` to `===`, red inline style
  replaced by the `.error` class, viewport tag no longer blocks zoom, added
  the missing `</main>`. Confirmed `auth.php` sends `error=falseLoginStatus`
  and the message shows.
- **errors.php:** `errMessage` is read and cleared at the top instead of an
  `unset` after `</html>`; the `<p>` wrapper (invalid around `<h3>`) is now a
  `<div>`. It shows `brewNav.php` when logged in and `signInNav.php` otherwise,
  which fixed the unstyled links (the old hand-written `<nav>` had no
  `.brew-nav` class; `login.php` now stores only the heading).
- **Rule:** `errMessage` holds trusted HTML and is echoed raw. A grep of every
  assignment showed only fixed strings. Never put user input in it.
- **delete/deleteBrew.php:** `is_string()` guard before `ctype_digit()` (a
  posted `brewID[]` is an array), redirect moved out of the `try`, style fixes.
  Already correct: POST only, `userID` in the WHERE, prepared statement.
- **brewNav.php:** doc comment now lists `metrics`. Every nav page sets
  `$activePage` correctly. `signInNav.php` needed no change (guests see
  Logout and Coffees links; cosmetic).
- **Known gaps:** no CSRF tokens (matters most for the delete handlers), no
  login rate limiting, logout via GET.
- **Merged and tagged:** `style-security-review`.

### 2026-11-05: Style/security review, part 1 (branch `review-untouched-files`)

- **Reviewed so far:** `auth.php`, `login.php`, `newUser.php`.
- **auth.php:** PSR-12 brace placement, single-quoted `Location:` header.
  No security change. Note: `requireLogin()` relies on `db_connect.php` having
  started the session, so it must be required first.
- **login.php:** removed stray docblock, added `is_string()` guard on the
  password (a posted `password[]` made `password_verify()` throw a TypeError),
  single quotes, `(int)` cast spacing, closing `</main>`, and the viewport tag
  no longer blocks pinch zoom. Already correct: prepared query, bcrypt verify,
  `session_regenerate_id(true)`, same error for bad user or bad password.
- **newUser.php:** same `is_string()` guard, password length now 8 to 72
  (bcrypt ignores bytes past 72), SQLSTATE compared as the string `'23000'`,
  `echo` HTML block replaced by plain HTML with `e()` and the `.error` class,
  nav moved inside `<main class="center">`.
- **Gotcha:** a half-applied edit left an old block and a dangling `echo('`
  in `newUser.php`; `/opt/lampp/bin/php -l newUser.php` caught it. Run `php -l`
  after every large edit.
- **Not done (known gaps, good "next" talking points):** no login rate
  limiting, unknown usernames respond slightly faster than wrong passwords,
  no CSRF tokens yet.
- **Still to review:** `logout.php`, `index.php`, `errors.php`,
  `delete/deleteBrew.php`, `includes/brewNav.php`, `includes/signInNav.php`.
  Also check that `index.php` shows the `error=falseLoginStatus` message and
  that `errors.php` echoes `errMessage` as intended.
- **Tested by hand:** the four browser tests for `newUser.php` (signup, duplicate,
  short password, form loads) passed, and `php -l` is clean.

### 2026-11-05: Metrics dashboard (branch `metrics-dashboard`)

- **Change:** new `metrics.php` with a date range filter (30 days, 90 days, all
  time), four KPI cards (brews, avg rating, avg ratio, avg flow), a "By roast"
  table and a "By coffee" table. Aggregation is done in SQL (`COUNT`, `AVG`,
  `GROUP BY`, JOIN `tblBrew` to `tblCoffee`), scoped by `userID` like every
  other query. Metrics link added to `includes/brewNav.php`.
- **Definitions:** ratio = `waterGrams / coffeeGrams` (shown as 1:x). Flow rate =
  `waterGrams / totalSeconds` in g/s, bloom included. Both use `NULLIF` for
  zero divisors, and `AVG` skips NULL `waterGrams`.
- **Range filter:** `$_GET['range']` is checked against a whitelist array and
  falls back to 30. "All time" uses `1970-01-01` as the since-date, because
  `EMULATE_PREPARES => false` does not allow the same named parameter twice in
  one query (so no `:since IS NULL OR ...`).
- **Checked against the seeded data:** all-time roast counts 25/8/27 and ratings
  match the seeder entry; by-coffee brew counts sum to 60.
- **Empty state:** both tables show "No brews in this range."; KPI cards show
  dashes for averages.
- **Gotchas:**
  - PHP turns numeric array keys like `'30'` into ints, so comparing with
    `$range` needs a `(string)` cast.
  - Averages over 1 or 2 brews are noisy (Sumatra: 4.00 from one brew), so the
    Brews column stays next to the rating.
  - Early test users (6 and 8) have `totalSeconds` of 25000 to 31000. My guess
    is an old version stored times with the colon removed. `parseBrewTime()` is
    correct. Left alone, since the dashboard only shows the logged-in user.
  - One commit rewrote `assets/coffee.css` wholesale (716 changed lines): an
    editor formatter on save. Content is fine, the diff is just noisy.
- **Still open:** no "by process" breakdown, no chart, no sortable columns.

### 2026-11-05: Demo-data seeder (branch `demo-seeder`)

- **Change:** `database/seeds/DemoSeeder.php` creates a `demo` user (password
  `demo-password-123`, hashed with bcrypt cost 12 like `newUser.php`), 12
  coffees from 11 roasters, and 60 brews over the last 90 days.
- **Run:** `/opt/lampp/bin/php database/seeds/DemoSeeder.php` from the repo root.
  CLI only (it exits when run through a web server).
- **Design:** one PDO transaction, so it is all-or-nothing. Re-runnable: it
  deletes the old `demo` user first and the `ON DELETE CASCADE` foreign keys
  remove that user's coffees and brews. `mt_srand(2026)` makes the data
  identical on every run, so screenshots and the video stay reproducible.
  Ratings, grind, water temperature and notes follow the coffee's roast, so
  the dashboard has real differences to show.
- **Check:** average rating by roast on the seeded data was Light 4.16 (25
  brews), Medium 3.59 (27), Dark 3.88 (8). The small Dark sample explains why
  it is above Medium.
- **Note:** `userID` keeps increasing on each run (AUTO_INCREMENT), which is
  harmless. The demo password is a local development credential only.

### 2026-11-03: Regenerate schema.sql (branch `regenerate-schema-sql`)

- **Change:** `schema.sql` now matches the live database (including `coffeeId` on
  `tblBrew`, no `coffeeType`, utf8mb4). Generated with:
  `mysqldump -u nico -p --no-data --compact wp_miniSite tblUser tblCoffee tblBrew`
  piped through `sed` to strip `AUTO_INCREMENT=` counters and the `/*!40101*/`
  lines, and to add `IF NOT EXISTS`.
- **Note:** `text` columns show as `mediumtext` because `CONVERT TO utf8mb4`
  widens them. Column order is the live order (`userID` last), which is
  cosmetic.
- **Not tested:** loading `schema.sql` into a fresh database. The `nico` MySQL
  user cannot create databases. Test it for real when Docker is set up.
- **Still open:** looser types than ideal (`roast` is varchar not ENUM, some text
  columns NOT NULL). Fix in a later migration if time allows.

### 2026-11-03: Schema cleanup (branch `schema-cleanup`)

- **Found by:** dumping the live schema with `mysqldump --no-data` and
  comparing it to `schema.sql`. The live database had drifted from the repo.
- **Migrations** (run by hand in phpMyAdmin, in order):
  - `004_tidy_coffee_table.sql`: dropped the unused `tblCoffee.numBrews`
    column (grep confirmed nothing read it) and a duplicate unique index
    (`userID_2`).
  - `005_convert_to_utf8mb4.sql`: converted `tblUser`, `tblCoffee` and
    `tblBrew` from latin1 to `utf8mb4_unicode_ci`.
- **Connection:** `includes/db_connect.php` now sets `charset=utf8mb4` and PDO
  options (exception errors, associative fetch, real prepared statements with
  `EMULATE_PREPARES => false`). Without the charset, the connection would
  still have talked latin1 to the converted tables.
- **Gotcha:** `information_schema` queries run in phpMyAdmin may have
  `DATABASE()` set to `information_schema`. Filter by table name
  (`WHERE TABLE_NAME LIKE 'tbl%'`) instead.
- **Tested by hand:** accented coffee name saves and displays correctly;
  brew history, edit, and new brew still work after the fetch-mode change.
- **Still open:** `schema.sql` still describes the old schema and needs to be
  regenerated.

### 2026-11-03: Drop brews.coffeeType (branch `brews-use-coffee-id`)

- **Change:** `database/migrations/003_drop_brew_coffee_type.sql` drops
  `tblBrew.coffeeType`. `newBrew.php` and `editBrew.php` no longer write it.
  A repo-wide grep confirmed nothing else read it.
- **Order matters:** the column was NOT NULL with no default, so the code had to
  stop writing it and the migration had to run back to back, with no testing in
  between.
- **Tested by hand:** add brew, edit brew and change its coffee, existing brews
  still show the right names.
- **Still open:** `schema.sql` is out of date (still has `coffeeType`, lacks
  `coffeeId`). Regenerate it from the live database.

### 2026-11-03: PHP pages use coffeeId (branch `brews-use-coffee-id`)

- **Problem:** after the schema change, `coffeeId` is NOT NULL but the forms
  still posted and validated a coffee name.
- **Change:**
  - `includes/helpers.php`: `readBrewInput()` now takes a list of the user's
    coffee IDs, validates `coffeeId` as an int that must be in that list, and
    returns `:coffeeId`. This also stops a user logging a brew against
    another user's coffee.
  - `newBrew.php` and `editBrew.php`: the dropdown submits `coffeeId` (label
    is the coffee name); INSERT and UPDATE write `coffeeId`.
  - Style pass for LazyVim/PSR-12: braces on their own lines, braces on every
    `if`, spacing, `echo` HTML block replaced by plain HTML, and the
    `options()` helper in `editBrew.php` replaced by inline loops.
- **Gotcha:** PDO can return IDs as strings, so IDs are cast to int before the
  strict `in_array` check. Without the cast every coffee fails validation.
- **Temporary:** INSERT and UPDATE still write `coffeeType` (copied from the
  coffee's name) because it is NOT NULL and `brewHistory.php` still reads it.
- **Tested by hand:** add brew, failed validation keeps the selected coffee,
  edit rating only, switch a brew to another coffee.
- **Also changed:** `brewHistory.php` and `coffees.php` read through `coffeeId`
  (JOINs). The Coffees delete confirm used to say a coffee's brews "stay in
  your history", which stopped being true after the cascade, so it now says the
  brews are deleted too. `delete/deleteCoffee.php` got style fixes and a comment.

### 2026-11-03: Link brews to coffees (branch `link-brews-to-coffees`)

- **Problem:** `tblBrew` referenced a coffee only by the free-text column
  `coffeeType`, so a brew was not tied to a real row in `tblCoffee`.
- **Change:** added `tblBrew.coffeeId` (INT NOT NULL) with foreign key
  `fk_brew_coffee` -> `tblCoffee(coffeeId)`, `ON DELETE CASCADE` (deleting a
  coffee deletes its brews, same pattern as user -> coffee).
- **Migrations** (run by hand in phpMyAdmin, in order):
  - `database/migrations/001_link_brews_to_coffees.sql`: adds `coffeeId` as
    nullable and backfills it by matching `userID` + `coffeeName`.
  - `database/migrations/002_enforce_brew_coffee_fk.sql`: makes `coffeeId`
    NOT NULL and adds the foreign key.
- **Verified:** before migrating, a LEFT JOIN check found 0 brews without a
  matching coffee. After 001, 7 of 7 brews had a `coffeeId`. After 002,
  `information_schema` lists both `fk_brew_coffee` and `fk_brew_user`.
- **Still open:**
  - The live database's column order differs from `schema.sql`, so
    `schema.sql` needs to be regenerated from the real database.