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
- `.env.xampp` (gitignored) dipakai untuk **lokal via XAMPP** (Apache + MySQL/MariaDB). Vhost di
  `C:/xampp/apache/conf/extra/httpd-vhosts.conf` (`Listen 8090`, `SetEnv APP_ENV xampp`)
  mengarah langsung ke `public/` proyek — tidak perlu menyalin ke `htdocs`. Buka
  <http://localhost:8090>; database `desa_kilang` (user `root`, password kosong). Perintah CLI
  pakai PHP XAMPP: `C:\xampp\php\php.exe artisan migrate --env=xampp`.
- XAMPP memakai PHP 8.2. Bila `vendor/` terlanjur di-install dengan PHP 8.3 sehingga muncul
  "Composer detected issues in your platform", regenerasi autoload dengan
  `C:\xampp\php\php.exe D:\web_desa_kilang\tools\php83\composer.phar dump-autoload --ignore-platform-reqs`.
  XAMPP juga punya `gd`/`intl`, jadi seluruh test lulus di PHP 8.2.
- `C:/xampp/mysql/bin/my.ini` di-set `max_allowed_packet=64M` (bawaan XAMPP hanya `1M`). Dengan
  `1M` penyimpanan data berukuran besar bisa gagal ("MySQL server has gone away"). Restart MySQL
  lewat XAMPP Control Panel bila nilai ini diubah.

## Letter templates (Layanan Surat)

- `letter_templates.content` menyimpan **HTML terbatas** hasil editor surat. Operator memakai
  toolbar format (tebal, miring, perataan, daftar, tabel) tanpa melihat kode HTML;
  `LetterRenderer` menyusun kop surat, judul, tabel penduduk, dan tanda tangan menjadi dokumen A4.
- `HtmlSanitizer` membuang tag/atribut/CSS berbahaya saat menyimpan dan merender. Tag yang
  diizinkan: paragraf, format teks dasar, daftar, tabel, dan heading.
- Token yang mudah dibaca: `[Nama Penduduk]`, `[NIK]`, `[Alamat]`, `[Keperluan]`,
  `[Tabel Data Penduduk]`, `[Tanda Tangan Kepala Desa]`, dst. Token lama `{{nama}}` dan template
  lama berupa teks biasa tetap didukung.
- `title` adalah judul yang dicetak; bila kosong dipakai nama template dalam huruf kapital
  (`LetterTemplate::display_title`).
- Impor `.docx` memakai `DocxToHtml` dan mempertahankan format umum Word (tebal, miring,
  perataan, indentasi, daftar, tabel). Impor `.txt` diubah menjadi paragraf HTML.
- Kop surat dan logo selalu otomatis dari Profil Desa (`village_profiles.logo_path`); gambar di
  dalam file Word tidak diimpor. Logo diunggah di `/admin/profil-desa`.
- Pratinjau formulir memakai `POST /admin/surat/pratinjau`; pratinjau popup "Gunakan Surat"
  memakai `POST /admin/surat/{template}/render`.

## Persyaratan surat (halaman publik)

- `letter_templates.requirements` menyimpan **syarat pembuatan surat**, satu butir per baris.
  Diisi dari panel admin `/admin/surat` lewat textarea "Persyaratan Pembuatan Surat" —
  bukan dari file Word.
- Seksi "Persyaratan Surat" pada `/layanan-desa` membaca tabel `letter_templates`. Scan file statis
  di `public/templates/surat` dan filter (cari/kategori/ekstensi) yang lama sudah dihapus.
- Hanya surat dengan `is_active = true` **dan** `is_public = true` yang tampil di halaman publik
  (scope `LetterTemplate::public()`). `is_public` disetel dari panel admin.
- Isi surat (`content`) boleh kosong selama `requirements` terisi; keduanya kosong ditolak.
- `LetterTemplateSeeder` mengisi 10 jenis surat beserta syaratannya untuk instalasi baru, memakai
  `updateOrCreate` per nama sehingga aman dijalankan berulang kali.
- 70 file `.docx`/`.rtf`/`.doc` lama di `public/templates/surat` **tetap ada** sebagai arsip,
  tapi sudah tidak tampil di halaman publik.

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

## Public navigation

- Header menu items are stored in `navigation_items` and managed at `/admin/navigasi`
  (`NavigationItemController`, views under `pages/admin/navigasi`).
- `NavigationItem::publicTabs()` feeds `components/public/nav.blade.php` and falls back to
  `NavigationItem::DEFAULTS` when the table is empty or missing (e.g. before the
  InfinityFree SQL import runs).
- `url` accepts internal paths (`/profil-desa`), anchors (`#layanan`), and full URLs
  (`https://...`); internal values are normalized to a leading slash. Active state is derived
  from the URL path.

## Homepage content

- `homepage_settings` is a singleton (`HomepageSetting::currentOrDefault()`) holding the hero
  text, two hero buttons, three stat cards, and an optional hero background image. Empty stat
  values fall back to computed numbers (hamlet count, area, route count). The uploaded hero
  photo is stored in `public/beranda/` (path saved as `beranda/...`).
- `homepage_stops` holds the numbered "Rute Layanan" cards (`HomepageStop::publicStops()`) with
  icon, href, order, and active flags. Both are managed at `/admin/beranda`
  (`HomepageController`, views under `pages/admin/beranda`).
- `pages/home.blade.php` receives `$home` and `$stops` from `AuthController::beranda()`.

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
