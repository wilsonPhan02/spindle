<div align="center">

# 🧶 Spindle

**Spin A Yarn — ruang kerja untuk penulis merancang, membangun, dan menulis cerita.**

[![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![Livewire](https://img.shields.io/badge/Livewire-4.x-4E56A6?logo=livewire&logoColor=white)](https://livewire.laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](#-lisensi)

</div>

---

## 📑 Daftar Isi

- [Tentang Spindle](#-tentang-spindle)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Prasyarat](#-prasyarat)
- [Instalasi](#-instalasi)
- [Konfigurasi Environment](#-konfigurasi-environment)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Testing & Code Style](#-testing--code-style)
- [Struktur Proyek](#-struktur-proyek)
- [Skema Database](#-skema-database)
- [Daftar Rute](#-daftar-rute)
- [Internasionalisasi](#-internasionalisasi)
- [Deployment](#-deployment)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)

---

## ✨ Tentang Spindle

**Spindle** adalah aplikasi web *story planning & writing* yang membantu penulis novel mengubah ide mentah
menjadi naskah yang tersusun rapi. Alih-alih memaksa penulis melompat antara dokumen, spreadsheet, dan
papan catatan yang terpisah, Spindle menyatukan seluruh proses menulis dalam satu tempat:

> **Rancang struktur → Bangun karakter & relasinya → Kumpulkan riset → Tulis naskah.**

Setiap penulis punya **Project** (satu project = satu cerita). Di dalamnya tersedia kanvas struktur berbasis
template naratif populer, papan karakter beserta jaring relasinya, catatan bertingkat, dan editor naskah
per-bab dengan penghitung kata.

---

## 🚀 Fitur Utama

### 📚 Manajemen Project
- **Dashboard project** dengan *cover image*, ikon/emoji kustom, sinopsis, dan kategori.
- **Section** untuk mengelompokkan project (mis. "Serial Fantasi", "Cerpen").
- **Pin project** agar cerita yang sedang digarap selalu berada di paling atas.
- **Archive & restore** — project yang diarsipkan otomatis tidak bisa diakses lewat URL langsung.

### 🧩 Structure Canvas
- **7 template struktur naratif bawaan** yang siap pakai:
  | Template | Jumlah Beat |
  | :--- | :--- |
  | Three-Act Structure | 3 act |
  | Dan Harmon's Story Circle | 8 langkah |
  | Freytag's Pyramid | 5 tahap |
  | The Five Commandments (Story Grid) | 5 elemen |
  | Save The Cat! | 15 beat |
  | Seven Point Story | 7 titik |
  | 27 Chapter Method | 27 bab |
- Setiap template membawa **deskripsi dan penjelasan tujuan (goal)** tiap seksi sebagai panduan menulis.
- **Chapter card** yang bisa di-*drag & drop* (SortableJS) antar seksi struktur, lengkap dengan status,
  ringkasan (manual atau otomatis), *cover*, tag, dan daftar karakter yang muncul di bab tersebut.

### 👥 Karakter & Relasi
- **Character sheet** dengan foto, nama lengkap, nama panggilan, bio, dan hashtag.
- **Detail field dinamis** — bikin grup dan field sendiri dengan tipe: `text`, `long text`, `number`,
  `date`, `time`, `dropdown`, dan `yes/no` (lihat [`CharacterDetailFieldType`](app/Enums/CharacterDetailFieldType.php)).
  Grup default *Personal Identity* dan *Physical Appearance* dibuat otomatis saat project baru dibuat.
- **Relationship whiteboard** — kanvas dengan *pan & zoom* untuk menata karakter dan menarik garis relasi
  antar mereka, termasuk *curve offset* agar garis tidak saling tumpang tindih.
- **Relationship type** berwarna yang bisa dikustomisasi (default: Parent, Sibling, Friend, Enemy, Neighbor, Lover).

### 🗒️ Notes
- Catatan riset **bertingkat hingga 3 level** (tab → sub-tab → sub-sub-tab).
- *Rename*, *reorder*, dan *context menu* langsung dari sidebar.
- **Soft delete** sehingga catatan yang terhapus tidak langsung hilang permanen.

### ✍️ Manuscript Editor
- Editor **WYSIWYG** kustom: bold, italic, underline, strikethrough, heading, list, to-do list,
  perataan teks, warna teks, dan *highlight*.
- **Drag & drop antar blok** paragraf.
- **Auto-save** dengan *debounce* plus **word & character counter** real-time.
- Mendukung **multi-draft** per bab.

### 🔐 Autentikasi & Akun
- Registrasi/login email + password.
- **Google OAuth** via Laravel Socialite.
- **Verifikasi email dengan kode OTP 4 digit** (berlaku 10 menit); akun Google dianggap terverifikasi otomatis.
- **Onboarding** wajib (pengisian username) sebelum bisa mengakses dashboard.
- Reset password lewat email, ganti password, dan hapus akun.

### 🌍 Pengalaman Pengguna
- **5 bahasa**: English, Bahasa Indonesia, 日本語, 中文 (简体), 한국어.
- **Dark mode** yang tersimpan di `localStorage` dan preferensi profil.
- **Toast notification** terpusat lewat komponen `<x-toast-host />`.
- **Halaman error kustom** (403, 404, 419, 500, 503) plus *alert* error kritis ke webhook & email.
- Upload gambar fleksibel: disk **lokal** atau **AWS S3** (cukup ganti `FILESYSTEM_DISK`).

---

## 🛠️ Tech Stack

| Layer | Teknologi |
| :--- | :--- |
| **Backend** | PHP 8.4+, Laravel 13 |
| **Frontend** | Livewire 4 + Volt 1.10 (*single-file components*), Alpine.js 3 |
| **Styling** | Tailwind CSS 4, `@tailwindcss/typography` |
| **Drag & drop** | SortableJS 1.15 (dimuat via CDN di `layouts/app.blade.php`) |
| **Build tool** | Vite 8 + `laravel-vite-plugin` |
| **Database** | MySQL 8 (SQLite in-memory untuk testing) |
| **Auth pihak ketiga** | Laravel Socialite (Google) |
| **Storage** | Local disk / AWS S3 |
| **Testing** | Pest 4 + `pest-plugin-laravel` |
| **Code style** | Laravel Pint (preset `laravel`) |
| **CI/CD** | GitHub Actions → deploy otomatis ke EC2 |

---

## 📋 Prasyarat

Pastikan perangkat kamu sudah terpasang:

- **PHP** `>= 8.4` beserta ekstensi standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer** 2.x
- **Node.js** `>= 22` dan npm
- **MySQL** 8 (atau MariaDB yang kompatibel)

---

## ⚙️ Instalasi

### Cara cepat

Repo ini punya *script* setup siap pakai di `composer.json`:

```bash
git clone https://github.com/wilsonPhan02/spindle.git
```

```bash
cd spindle && composer setup
```

Perintah `composer setup` menjalankan: `composer install` → menyalin `.env` → `key:generate` →
`migrate --force` → `npm install` → `npm run build`.

### Cara manual (langkah demi langkah)

1. **Clone & install dependency PHP**

   ```bash
   composer install
   ```

2. **Siapkan file environment**

   ```bash
   cp .env.example .env
   ```

3. **Generate application key**

   ```bash
   php artisan key:generate
   ```

4. **Buat database** bernama `spindle_db` (atau sesuaikan `DB_DATABASE` di `.env`), lalu jalankan migrasi:

   ```bash
   php artisan migrate
   ```

5. **Seed template struktur naratif** (wajib — tanpa ini halaman Structure tidak punya template):

   ```bash
   php artisan db:seed
   ```

6. **Buat symlink storage** (dibutuhkan bila memakai disk `local` untuk upload gambar):

   ```bash
   php artisan storage:link
   ```

7. **Install & build asset frontend**

   ```bash
   npm install && npm run build
   ```

---

## 🔑 Konfigurasi Environment

Variabel penting di `.env`:

### Aplikasi & Database

```env
APP_NAME=Spindle
APP_URL=http://localhost
APP_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spindle_db
DB_USERNAME=root
DB_PASSWORD=
```

### Google OAuth

Buat OAuth Client di [Google Cloud Console](https://console.cloud.google.com/apis/credentials), lalu daftarkan
*Authorized redirect URI* ke `{APP_URL}/auth/google/callback`.

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

### Email (OTP verifikasi & reset password)

Secara default `MAIL_MAILER=log`, jadi email hanya ditulis ke `storage/logs/laravel.log` — cukup untuk
pengembangan lokal. Untuk mengirim email sungguhan, isi kredensial SMTP:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Penyimpanan file (opsional — AWS S3)

Biarkan `FILESYSTEM_DISK=local` untuk pengembangan. Untuk produksi, arahkan ke S3:

```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false
```

### Monitoring error (opsional)

```env
ERROR_WEBHOOK_URL=          # URL webhook (mis. Discord) untuk alert error kritis
ERROR_EMAIL_ADDRESS=        # Alamat email penerima alert error
FORCE_CUSTOM_ERRORS=true    # Set false agar halaman debug Laravel tampil saat APP_DEBUG=true
```

---

## ▶️ Menjalankan Aplikasi

**Satu perintah untuk semuanya** (server + queue worker + Vite berjalan paralel):

```bash
composer dev
```

Atau jalankan terpisah di dua terminal:

```bash
php artisan serve
```

```bash
npm run dev
```

Aplikasi bisa diakses di **http://localhost:8000**.

> 💡 Halaman utama (`/`) adalah *landing page*. Klik **Enter the Realm** untuk masuk ke dashboard —
> pengguna baru akan diarahkan ke alur register → verifikasi OTP → onboarding.

---

## 🧪 Testing & Code Style

Jalankan seluruh pemeriksaan (clear config → cek format → jalankan tes):

```bash
composer test
```

Perintah individual:

```bash
php artisan test
```

```bash
composer lint
```

```bash
composer lint:check
```

- `composer lint` — memperbaiki format kode dengan Pint.
- `composer lint:check` — hanya memeriksa tanpa mengubah file (dipakai di CI).

Tes dijalankan memakai **SQLite in-memory** (lihat [`phpunit.xml`](phpunit.xml)) sehingga tidak menyentuh
database pengembangan.

---

## 📁 Struktur Proyek

```
spindle/
├── app/
│   ├── Enums/               # CharacterDetailFieldType
│   ├── Helpers/             # TextHelper — normalisasi & lokalisasi nama default
│   ├── Http/
│   │   ├── Controllers/     # GoogleController (OAuth)
│   │   └── Middleware/      # CheckProjectAccess, EnsureEmailIsVerified,
│   │                        # EnsureOnboardingIsComplete, SetLocale
│   ├── Mail/                # OtpVerificationMail, ForgotPasswordMail
│   ├── Models/              # 18 model Eloquent (semuanya memakai UUID)
│   ├── Providers/
│   └── Traits/              # HandlesFileUpload — upload/replace/delete gambar
├── bootstrap/
│   └── app.php              # Registrasi middleware, alias, & handler exception kustom
├── config/
│   └── system_colors.php    # 12 preset pasangan warna (teks + latar) untuk tag & tipe relasi
├── database/
│   ├── migrations/          # Skema database
│   └── seeders/             # TemplateSeeder — 7 template struktur naratif
├── lang/                    # en / id / ja / ko / zh (format JSON)
├── resources/
│   ├── css/app.css          # Tailwind + design token kustom
│   ├── js/
│   │   ├── whiteboard.js        # Kanvas relasi karakter (pan, zoom, drag)
│   │   ├── structure-canvas.js  # Drag & drop chapter card
│   │   ├── text-editor.js       # Editor naskah WYSIWYG
│   │   ├── notes.js             # Manajemen tab catatan
│   │   ├── theme.js             # Toggle dark mode
│   │   └── landing.js           # Animasi landing page
│   └── views/
│       ├── components/      # Komponen Blade (button, avatar, toast-host, icons/…)
│       ├── emails/          # Template email OTP & reset password
│       ├── errors/          # Halaman error kustom
│       ├── layouts/         # app.blade.php & guest.blade.php
│       ├── livewire/        # Komponen Volt (auth, dashboard, projects, settings, archive)
│       └── partials/        # Terms of service per bahasa, starfield
├── routes/web.php
└── tests/                   # Pest (Unit & Feature)
```

### Catatan arsitektur

- **Volt SFC** — hampir seluruh halaman ditulis sebagai komponen Livewire Volt *single-file*: logika PHP
  berada di blok `<?php … ?>` paling atas file Blade yang sama. Tidak ada folder `app/Livewire`.
- **UUID di mana-mana** — semua model memakai `HasUuids` dengan primary key eksplisit
  (`project_id`, `character_id`, `note_id`, …), bukan `id` auto-increment.
- **Nama default yang bisa dilokalkan** — `TextHelper` menormalkan judul default (mis. "Untitled Project")
  ke bentuk token saat disimpan, lalu menerjemahkannya kembali sesuai bahasa aktif saat dibaca.

---

## 🗄️ Skema Database

```
users ──1:1── profiles
  │
  ├──< sections ──< projects
  │
  └──< projects
         ├──> templates ──< structure_sections
         ├──< project_categories
         ├──< chapter_cards ──< manuscripts
         │        ├──>< tags            (chapter_tag)
         │        └──>< characters      (chapter_character)
         ├──< characters
         │        ├──>< hashtags        (character_hashtag)
         │        ├──< relationships ──> relationship_types
         │        └──< character_detail_values
         ├──< character_detail_groups ──< character_detail_fields
         ├──< relationship_types
         └──< notes (self-referencing, maks. 3 level, soft delete)
```

| Tabel | Keterangan |
| :--- | :--- |
| `users` | Akun; menyimpan `google_id`, `email_otp`, `email_verified_at` |
| `profiles` | Username, avatar, pekerjaan, gender, tanggal lahir, bahasa, tema |
| `sections` | Folder pengelompokan project milik user |
| `projects` | Satu cerita; punya cover, ikon, sinopsis, pin, dan status arsip |
| `templates` / `structure_sections` | Template struktur naratif dan seksi-seksinya |
| `chapter_cards` | Kartu bab di dalam kanvas struktur (status default: `In Progress`) |
| `manuscripts` | Isi naskah per bab + `word_count`; mendukung banyak draft |
| `characters` | Karakter beserta posisi `canvas_top` / `canvas_left` di whiteboard |
| `character_detail_groups/fields/values` | Skema detail karakter yang bisa dikustomisasi per project |
| `relationships` / `relationship_types` | Relasi antar karakter beserta jenis dan warnanya |
| `notes` | Catatan riset bertingkat dengan soft delete |
| `tags` / `hashtags` | Label untuk bab dan karakter |

---

## 🗺️ Daftar Rute

| Method | URI | Nama | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | — | Landing page |
| `GET` | `/register` | `register` | Registrasi (guest) |
| `GET` | `/login` | `login` | Login (guest) |
| `GET` | `/auth/google` | `auth.google` | Redirect ke Google OAuth |
| `GET` | `/auth/google/callback` | `auth.google.callback` | Callback OAuth |
| `GET` | `/forgot-password` | `password.request` | Permintaan reset password |
| `GET` | `/reset-password/{token}` | `password.reset` | Form reset password |
| `GET` | `/lang/{locale}` | `lang.switch` | Ganti bahasa (guest & auth) |
| `GET` | `/email-verification` | `email.verification` | Input kode OTP |
| `GET` | `/onboarding` | `onboarding` | Pengisian profil awal |
| `GET` | `/dashboard` | `dashboard` | Daftar project & section |
| `GET` | `/archive` | `archive` | Project & section yang diarsipkan |
| `GET` | `/settings` | `settings` | Pengaturan akun |
| `GET` | `/projects/{project}` | `projects.show` | Overview project |
| `GET` | `/projects/{project}/structure` | `projects.structure` | Structure canvas |
| `GET` | `/projects/{project}/structure/{chapterCard}/manuscript` | `projects.manuscript` | Editor naskah |
| `GET` | `/projects/{project}/characters` | `projects.characters` | Whiteboard karakter |
| `GET` | `/projects/{project}/characters/{character}` | `projects.character.show` | Detail karakter |
| `GET` | `/projects/{project}/notes` | `projects.notes` | Catatan riset |

**Middleware yang berlaku:**

- `guest` — hanya untuk pengunjung yang belum login.
- `auth` → `EnsureOnboardingIsComplete` → `email.verified` — berlaku berurutan untuk seluruh area aplikasi.
- `project.access` (`CheckProjectAccess`) — memastikan project memang milik user yang login dan belum diarsipkan.

---

## 🌐 Internasionalisasi

Spindle mendukung 5 bahasa dengan berkas terjemahan berformat JSON di folder [`lang/`](lang):

| Kode | Bahasa |
| :--- | :--- |
| `en` | English *(default & fallback)* |
| `id` | Bahasa Indonesia |
| `ja` | 日本語 |
| `zh` | 中文 (简体) |
| `ko` | 한국어 |

Bahasa dipilih oleh middleware [`SetLocale`](app/Http/Middleware/SetLocale.php) dengan urutan prioritas:
**session** → **preferensi profil user** → **`APP_LOCALE`**. Saat user login mengganti bahasa, pilihannya
ikut tersimpan ke `profiles.language`.

**Menambahkan string baru:** bungkus teks dengan helper `__()` di Blade, lalu tambahkan pasangan
key–value yang sama ke setiap file `lang/*.json`.

```blade
{{ __('Add Structure') }}
```

Halaman *Terms of Service* punya versi terpisah per bahasa di [`resources/views/partials/terms/`](resources/views/partials/terms).

---

## 🚢 Deployment

Deployment berjalan otomatis lewat GitHub Actions. Setiap **push ke branch `main`**, workflow
[`deploy.yml`](.github/workflows/deploy.yml) akan SSH ke server EC2 dan menjalankan:

1. `php artisan down` — aktifkan mode maintenance
2. `git pull origin main`
3. `composer install --optimize-autoloader --no-dev` & `php artisan migrate --force`
4. `npm install` & `npm run build`
5. `optimize:clear` → `config:cache` → `route:cache` → `view:cache`
6. Perbaikan permission `storage/` dan `bootstrap/cache/`
7. `php artisan up` — kembali online

**Secrets yang dibutuhkan di repository:** `EC2_HOST`, `EC2_USERNAME`, `EC2_SSH_KEY`.

### Workflow CI lainnya

| Workflow | Pemicu | Fungsi |
| :--- | :--- | :--- |
| [`tests.yml`](.github/workflows/tests.yml) | push & PR ke `main` / `develop` | Menjalankan Pest pada PHP 8.4 & 8.5 |
| [`lint.yml`](.github/workflows/lint.yml) | push & PR ke `main` / `develop` | Memeriksa format kode dengan Pint |

---

## 🤝 Kontribusi

Proyek ini memakai framework **Adaptive Software Development (ASD)** dengan alur kerja Git yang sudah
disepakati tim. Baca panduan lengkapnya di **[CONTRIBUTING.md](CONTRIBUTING.md)** sebelum mulai.

**Ringkasan singkat:**

- **Branch utama:** `main` (production) dan `develop` (integrasi & testing).
- **Branch pendukung:** `feat/`, `fix/`, `hotfix/`, `refactor/`, `chore/`, `docs/` — dibuat dari `develop`.
- **Commit:** mengikuti *Conventional Commits* tanpa scope, mis. `feat: add drag and drop feature`.

Alur kerja umum:

```bash
git checkout develop && git pull && git checkout -b feat/nama-fitur
```

Setelah selesai, pastikan `composer test` hijau, lalu buka Pull Request ke `develop`.

---

## 📄 Lisensi

Dirilis di bawah [MIT License](https://opensource.org/licenses/MIT).

---

<div align="center">

**Spindle** — *Spin A Yarn* 🧶

</div>
