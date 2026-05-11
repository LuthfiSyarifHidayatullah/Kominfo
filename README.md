# Portal Berita Diskominfo

Landing page modern + portal berita + **admin panel** untuk **Dinas Komunikasi dan Informatika**.
Dibangun dengan **Laravel 11 + Inertia.js + Vue 3 + Tailwind CSS + TipTap**.

## Fitur

### Publik
- **Landing page** modern dengan hero mesh gradient, breaking news marquee, headline asimetris, mini stats, chip kategori, daftar berita terbaru + sidebar populer + agenda, grid layanan, CTA partisipasi.
- **Portal berita** - daftar (search + filter + sort + pagination), detail (share, meta, related).
- **Halaman lain** - Tentang, Layanan (filter), Kontak (form + peta + sosmed), Kategori index & detail.

### Admin Panel (baru)
Akses di `/admin/login`.

- **Role terpisah: admin & editor**
  - **Admin** — full access: CRUD Berita, Kategori, Tag, Pengguna
  - **Editor** — CRUD Berita *miliknya sendiri* saja
- **Dashboard** — statistik terpublikasi/draft/pembaca + top berita + admin-only stats
- **CRUD Berita** — list dengan filter (status/kategori/cari), form lengkap:
  - Judul, ringkasan, konten rich text (TipTap: heading, list, blockquote, link, image, undo/redo)
  - Upload gambar cover (file) atau pakai URL
  - Flag headline / breaking news
  - Jadwal publikasi + simpan sebagai draft
  - Tags (multi-select)
  - Author otomatis dari user login
- **CRUD Kategori** (admin) — modal dengan color picker
- **CRUD Tag** (admin) — inline editor
- **CRUD Pengguna** (admin) — role picker, proteksi admin terakhir

### UI
- Palette brand biru Kominfo + accent oranye
- Font Sora & Plus Jakarta Sans
- Sidebar admin + topbar dengan user menu, mobile drawer, dropdown klik-luar
- Flash message toast dari session

## Stack

| Lapisan      | Teknologi                                        |
| ------------ | ------------------------------------------------ |
| Backend      | Laravel 11, PHP 8.2+                             |
| Auth         | Laravel native + role middleware kustom          |
| Frontend     | Vue 3, Inertia.js 1.x                            |
| Styling      | Tailwind CSS 3 + forms + typography              |
| Editor       | TipTap 2 (StarterKit + Link + Image + Placeholder) |
| Upload       | Laravel Storage (`storage/app/public`)           |
| Database     | SQLite (default) — bisa MySQL/PgSQL              |
| Build        | Vite 5                                           |

## Setup

```bash
git clone https://github.com/LuthfiSyarifHidayatullah/Kominfo.git
cd Kominfo
composer install
npm install

cp .env.example .env              # Windows: copy .env.example .env
php artisan key:generate

# SQLite kosong
touch database/database.sqlite    # Windows: New-Item -Path database\database.sqlite -ItemType File

# Migrasi + seed data demo
php artisan migrate --seed

# Symlink public storage (agar gambar upload bisa diakses)
php artisan storage:link

# Jalankan 2 terminal:
php artisan serve      # terminal 1
npm run dev            # terminal 2
```

Buka:
- http://localhost:8000 — situs publik
- http://localhost:8000/admin/login — admin panel

## Akun demo

| Email                                  | Password | Role    |
| -------------------------------------- | -------- | ------- |
| `admin.utama@diskominfo.go.id`         | password | **admin**   |
| `arif.pratama@diskominfo.go.id`        | password | admin   |
| `dewi.anggraini@diskominfo.go.id`      | password | editor  |
| `budi.santoso@diskominfo.go.id`        | password | editor  |
| `siti.rahmawati@diskominfo.go.id`      | password | editor  |

## Routes

### Publik
| URL                         | Nama             |
| --------------------------- | ---------------- |
| `/`                         | `home`           |
| `/berita`                   | `berita.index`   |
| `/berita/{slug}`            | `berita.show`    |
| `/kategori`                 | `kategori.index` |
| `/kategori/{slug}`          | `kategori.show`  |
| `/layanan`                  | `layanan`        |
| `/tentang`                  | `tentang`        |
| `/kontak`                   | `kontak`         |

### Admin (butuh login)
| URL                          | Nama                      | Role          |
| ---------------------------- | ------------------------- | ------------- |
| `/admin/login`               | `admin.login`             | guest         |
| `/admin`                     | `admin.dashboard`         | admin+editor  |
| `/admin/berita`              | `admin.berita.index`      | admin+editor* |
| `/admin/berita/create`       | `admin.berita.create`     | admin+editor  |
| `/admin/berita/{id}/edit`    | `admin.berita.edit`       | admin+editor* |
| `/admin/kategori`            | `admin.kategori.index`    | admin         |
| `/admin/tag`                 | `admin.tag.index`         | admin         |
| `/admin/user`                | `admin.user.index`        | admin         |

*Editor hanya bisa melihat/edit/hapus berita yang dibuatnya sendiri.

## Struktur

```
app/
  Http/
    Controllers/
      Admin/                     # Admin panel controllers
        AuthController.php
        DashboardController.php
        BeritaController.php     # dengan upload + role check
        KategoriController.php
        TagController.php
        UserController.php
      BeritaController.php       # Publik
      HomeController.php
      KategoriController.php
      PageController.php
    Middleware/
      HandleInertiaRequests.php  # Share auth user + routes
      EnsureUserHasRole.php      # Role-based access
  Models/
    Berita.php, Kategori.php, Tag.php, User.php (isAdmin/isEditor)
database/
  migrations/                    # users(+role), kategoris, tags, beritas, berita_tag
  seeders/DatabaseSeeder.php     # 5 user (1 admin utama + 2 admin + 2 editor)
resources/
  js/
    Layouts/
      PublicLayout.vue
      AdminLayout.vue            # Sidebar + topbar admin
    Components/
      TopBar.vue, SiteNavbar.vue (tombol Admin/Login), SiteFooter.vue
      NewsCard.vue, FlashMessage.vue
      RichEditor.vue             # TipTap wrapper
    Pages/
      Home.vue
      Berita/{Index,Show}.vue
      Kategori/{Index,Show}.vue
      Layanan.vue, Tentang.vue, Kontak.vue
      Admin/
        Auth/Login.vue
        Dashboard.vue
        Berita/{Index,Form}.vue
        Kategori/Index.vue
        Tag/Index.vue
        User/Index.vue
routes/web.php                   # Publik + admin prefix
```

## Kustomisasi

- **Warna brand**: `tailwind.config.js` → `theme.extend.colors.brand` / `accent`
- **Nama aplikasi**: `.env` → `APP_NAME`
- **Navigasi**: `app/Http/Middleware/HandleInertiaRequests.php`
- **Menu admin**: `resources/js/Layouts/AdminLayout.vue` → `menu` computed

## Troubleshooting

**Error "bootstrap/cache must be writable"** — folder storage/bootstrap belum ter-create. Sudah di-fix di commit sebelumnya; jalankan `git pull` atau buat manual:
```powershell
mkdir bootstrap\cache
mkdir storage\app\public, storage\app\private, storage\framework\cache\data, storage\framework\sessions, storage\framework\views, storage\framework\testing, storage\logs
```

**Gambar upload tidak muncul** — pastikan sudah `php artisan storage:link` dan APP_URL di `.env` benar.

**Error 419 saat login/form** — session expired, reload halaman login.

## Catatan

- Semua konten berita pada seeder bersifat fiktif / demo.
- Gambar cover seeder memakai `images.unsplash.com` — ganti sebelum produksi.
- Password default `password` untuk semua akun demo — **wajib diganti** di produksi.
