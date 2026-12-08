# AGENTS.md

Village-office web app ("Desa Kilang"). Laravel 12 (PHP ^8.2) + Blade + Vite/Tailwind v4, with
`maatwebsite/excel` for resident import/export. Single server-rendered app, no API routes.
UI, docs, and business terms are in **Indonesian** — keep user-facing strings in Indonesian.

## Commands

- Full dev stack: `composer dev`
- Frontend only: `npm run dev`; production assets: `npm run build`
- Tests: `composer test` (clears config, then `php artisan test`). Single test:
  `php artisan test --filter=ExampleTest`
- Formatting: `vendor/bin/pint`
- First-time setup: `composer setup`

## Environment / database

- `.env` disiapkan untuk **produksi InfinityFree** (MySQL). Isi `DB_HOST`, `DB_DATABASE`,
  `DB_USERNAME`, dan `DB_PASSWORD` dari Control Panel InfinityFree sebelum deploy.
- `.env.local` (gitignored) dipakai untuk **development lokal** dengan SQLite. Jalankan perintah
  lokal dengan `--env=local`, misalnya `php artisan serve --env=local` atau
  `php artisan migrate --seed --env=local`.
- Di Windows, `php artisan serve` bisa gagal dengan `Failed to listen on 127.0.0.1:8000
  (reason: ?)` karena env `Path`/`SystemRoot` tidak diteruskan ke proses PHP anak. Gunakan
  `php artisan serve --env=local --no-reload` sebagai gantinya.
- Tes berjalan di sqlite `:memory:` (lihat `phpunit.xml`); tidak perlu MySQL untuk `php artisan test`.
- File `.env` dan `.env.local` gitignored; jangan commit. `APP_KEY` dipertahankan per environment.

## Auth & roles

- Middleware alias `role` is registered in `bootstrap/app.php` (Laravel 12 has **no**
  `app/Http/Kernel.php`). Use `->middleware('role:Admin')` / `'role:Admin,User'`.
- `RoleMiddleware` resolves the role name from the `roles` table via `role_id` on every request.
  Roles: `1 = Admin`, `2 = User`. Unauthorized users are redirected to `login`;
  logged-in users with the wrong role get 403.
- `/` is the public homepage (`beranda`). `/login` is the login page (route name `login`).
  Never rely on `/` being the login page.
- Login throttled `5,1`, register `10,1`. Seeded credentials: `admin@gmail.com` / `password`.

## Routes & controllers

- Human-controlled admin routes are hand-written in `routes/web.php` (no resource controllers);
  add each method explicitly with its own `role:` middleware.
- `app/Models/complaint.php` still declares lowercase class `complaint`; renaming requires
  updating every `App\Models\complaint` import.
- Resident ↔ user matching is being migrated from `Resident::where('name', ...)` to a
  `residents.user_id` foreign key. Prefer the relation once the migration is in place.

## Uploads

- **Inconsistent legacy paths** — do not assume a disk:
  - Complaints move files to `public/storage/upload/...` (legacy).
  - Gallery moves files to `public/galeri/` (path stored as `galeri/...`).
  - News moves files to `public/news/` (served directly).
  - Village official photos move to `public/perangkat-desa/` (path stored as
    `perangkat-desa/...`), via `VillageOfficialController`.
  - Village documents move to `public/dokumen/` (path stored as `dokumen/...`).
  - Resident import temp files go to `storage/app/imports`.
- New work should use the `public` disk (`storage/app/public`) + `php artisan storage:link`.

## Frontend

- Public pages use Tailwind only (`resources/css/public.css`) and the Blade component
  `resources/views/components/public/nav.blade.php`. React was removed — do not reintroduce it
  for simple navigation.
- Admin pages use the Tailwind shell in `resources/views/layouts/app.blade.php`
  (`sidebar.blade.php`, `navbar.blade.php`, `footer.blade.php`, `flash.blade.php`) with styles from
  `resources/css/app.css`. The legacy SB Admin 2 shell (`public/template/`) has been removed.
- Admin views share the `ak-*` utilities (`ak-card`, `ak-btn`, `ak-table`, `ak-input`, `ak-badge`, …)
  defined in `resources/css/app.css`; prefer them over repeated utility strings.
- Font Awesome is served from `public/fontawesome/`. Asset paths are lowercase so they work on
  case-sensitive Linux hosting.

## Deploy

- `.github/workflows/deploy-infinityfree.yml` deploys to shared hosting via FTP.
- Treat executable config/scripts as source of truth over prose docs.

## Testing notes

- Feature tests exist in `tests/Feature` and use `RefreshDatabase`.
- Call `$this->withoutVite()` in new feature tests unless `public/build` exists.
