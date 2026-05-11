# Portal Berita Diskominfo

Landing page modern sekaligus portal berita resmi untuk **Dinas Komunikasi dan Informatika**, dibangun dengan **Laravel 11 + Inertia.js + Vue 3 + Tailwind CSS**.

## Fitur

- **Landing page modern** - hero dengan mesh gradient, breaking news marquee, headline layout asimetris, mini statistik.
- **Portal berita lengkap** - daftar, detail, pencarian, filter kategori, sorting (terbaru / terlama / populer), pagination.
- **Kategori dinamis** - halaman index + detail kategori dengan warna brand masing-masing.
- **Berita detail** - cover image, breadcrumb, meta (penulis, waktu baca, jumlah dibaca), tombol share (Twitter / Facebook / WhatsApp / copy link), sidebar populer, rekomendasi terkait.
- **Halaman publik lain** - Tentang (visi/misi/nilai/struktur), Layanan (grid dengan filter kategori), Kontak (form + info kantor + peta + sosmed).
- **Komponen reusable** - `TopBar`, `SiteNavbar` (sticky, mobile menu, search), `SiteFooter` (newsletter), `NewsCard` (3 variant), `FlashMessage`.
- **UI system** - Tailwind dengan palette brand biru Kominfo + accent oranye, font Sora/Plus Jakarta Sans, animasi halus.
- **Responsif** - mobile first, desktop mewah.
- **Seeder realistis** - 14 berita contoh + 8 kategori + 4 akun redaksi + 12 tag.

## Stack

| Lapisan      | Teknologi                             |
| ------------ | ------------------------------------- |
| Backend      | Laravel 11, PHP 8.2+                  |
| Frontend     | Vue 3, Inertia.js 1.x                 |
| Styling      | Tailwind CSS 3 + forms + typography   |
| Database     | SQLite (default) - bisa ke MySQL/PgSQL |
| Build        | Vite 5                                |

## Struktur Utama

```
app/
  Http/
    Controllers/
      HomeController.php         # Landing page
      BeritaController.php       # List & detail berita
      KategoriController.php     # Kategori
      PageController.php         # Tentang / Layanan / Kontak
    Middleware/
      HandleInertiaRequests.php  # Share data global
  Models/
    Berita.php, Kategori.php, Tag.php, User.php
database/
  migrations/                    # Skema: users, kategoris, tags, beritas, berita_tag
  seeders/DatabaseSeeder.php     # Data demo
resources/
  js/
    Layouts/PublicLayout.vue
    Components/
      TopBar.vue, SiteNavbar.vue, SiteFooter.vue,
      NewsCard.vue, FlashMessage.vue
    Pages/
      Home.vue
      Berita/Index.vue, Berita/Show.vue
      Kategori/Index.vue, Kategori/Show.vue
      Layanan.vue, Tentang.vue, Kontak.vue
    utils/route.js               # route(), formatTanggal, formatRelatif, formatAngka
    app.js
  css/app.css                    # Tailwind layers + custom components
  views/app.blade.php            # Inertia root
routes/web.php
```

## Cara Setup

```bash
# 1) Install dependencies
composer install
npm install

# 2) Siapkan environment
cp .env.example .env
php artisan key:generate

# 3) Buat database SQLite + migrasi + seed
touch database/database.sqlite
php artisan migrate --seed

# 4) Jalankan (butuh 2 terminal)
php artisan serve
npm run dev
```

Buka http://localhost:8000

### Default akun redaksi (demo)

| Email                                  | Password |
| -------------------------------------- | -------- |
| arif.pratama@diskominfo.go.id          | password |
| dewi.anggraini@diskominfo.go.id        | password |
| budi.santoso@diskominfo.go.id          | password |
| siti.rahmawati@diskominfo.go.id        | password |

> Saat ini modul admin belum di-scaffold. Data redaksi dipakai sebagai author berita pada seeder.

## Routes

| URL                         | Nama             | Halaman                          |
| --------------------------- | ---------------- | -------------------------------- |
| `/`                         | `home`           | Landing page + headline + terbaru |
| `/berita`                   | `berita.index`   | Daftar berita + filter + search  |
| `/berita/{slug}`            | `berita.show`    | Detail berita                    |
| `/kategori`                 | `kategori.index` | Grid kategori                    |
| `/kategori/{slug}`          | `kategori.show`  | Daftar berita per kategori       |
| `/layanan`                  | `layanan`        | Layanan publik digital           |
| `/tentang`                  | `tentang`        | Profil, visi-misi, struktur      |
| `/kontak`                   | `kontak`         | Form kontak + info kantor        |

## Kustomisasi Cepat

- **Warna brand**: `tailwind.config.js` -> `theme.extend.colors.brand` / `accent`.
- **Nama aplikasi**: `.env` -> `APP_NAME`.
- **Navigasi**: `app/Http/Middleware/HandleInertiaRequests.php` -> `navigation`.
- **Kategori & berita**: edit `database/seeders/DatabaseSeeder.php` atau tambah data lewat tinker / admin (perlu scaffold tambahan).

## Catatan Kebijakan

- Semua konten berita pada seeder bersifat fiktif / demo.
- Gambar cover memakai layanan publik `images.unsplash.com` - ganti dengan aset resmi sebelum produksi.
