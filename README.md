
# Sistem Informasi Layanan & Artikel Hukum (STH)

Aplikasi web **Layanan Bantuan Hukum & Artikel Hukum** untuk Sekolah Tinggi Hukum (STH). Sistem berfokus pada penyediaan informasi layanan bantuan hukum, pengajuan konsultasi, dan publikasi artikel hukum.

Aplikasi menyediakan halaman publik serta panel internal untuk pengelolaan konten dan tindak lanjut permohonan konsultasi.

## Fitur Utama

### 1. Halaman Publik
- Beranda yang menampilkan informasi layanan dan artikel hukum.
- Direktori layanan bantuan hukum.
- Pencarian dan penelusuran artikel hukum.
- Halaman detail layanan dan artikel hukum.
- Formulir permohonan konsultasi hukum.
- Halaman profil akademik STH.

### 2. Panel Admin
- Login dan logout pengguna internal.
- Dashboard ringkasan data layanan, artikel, kategori, dan konsultasi.
- Pengelolaan layanan bantuan hukum (CRUD).
- Pengelolaan artikel hukum (CRUD).
- Pengelolaan kategori hukum.
- Pengelolaan referensi dan dasar hukum.
- Pengelolaan permohonan konsultasi.
- Manajemen akun pengguna.

### 3. Hak Akses Pengguna

| Role | Hak Akses |
|---|---|
| Admin | Mengakses seluruh modul, termasuk manajemen pengguna. |
| Editor | Mengelola konten hukum, kategori, referensi, dan tindak lanjut konsultasi. |

Pembatasan hak akses diterapkan menggunakan autentikasi dan Laravel Policy.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3+ | Bahasa pemrograman backend |
| Laravel 13 | Framework backend |
| Laravel Blade | Template halaman |
| Tailwind CSS 4 | Styling antarmuka |
| Alpine.js | Interaktivitas frontend |
| Vite 7 | Build tool frontend |
| Laravel Eloquent | ORM |
| MySQL | Database pengembangan lokal |
| PostgreSQL / Supabase | Target infrastruktur database produksi |

## Struktur Direktori

```text
UAS_pbw_sth-hukum/
├── design/
│   └── Referensi desain dan design system
├── docs/
│   ├── PRD.md
│   ├── prompt-desain.md
│   └── screenshots/
├── portal/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   └── Requests/
│   │   ├── Models/
│   │   └── Policies/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── resources/
│   │   └── views/
│   ├── routes/
│   │   └── web.php
│   ├── .env.example
│   ├── composer.json
│   └── package.json
└── README.md
```

## Persyaratan Instalasi

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan npm.
- MySQL.
- Git.

## Panduan Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/IQram-Z/UAS_pbw_sth-hukum.git
```

Masuk ke direktori aplikasi Laravel:

```bash
cd UAS_pbw_sth-hukum/portal
```

### 2. Install Dependencies

Install seluruh dependensi backend dan frontend:

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Untuk Windows Command Prompt:

```bash
copy .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME="STH - Layanan & Artikel Hukum"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sth_portal
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `sth_portal` melalui MySQL.

### 4. Konfigurasi Akun Admin dan Editor

Tambahkan atau sesuaikan konfigurasi akun awal pada `.env`:

```env
SEED_ADMIN_EMAIL=admin@sth.ac.id
SEED_ADMIN_PASSWORD=password_admin

SEED_EDITOR_EMAIL=editor@sth.ac.id
SEED_EDITOR_PASSWORD=password_editor
```

Gunakan password yang aman dan jangan membagikan file `.env`.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Migrasi Database dan Seeder

Jalankan perintah:

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat tabel database sekaligus mengisi data awal aplikasi, termasuk akun pengguna dan data pendukung lainnya.

**Catatan:** Isi password Admin dan Editor pada `.env` sebelum menjalankan seeder agar kredensial awal dapat diketahui. Jika tidak diisi, seeder dapat menghasilkan password secara acak.

### 7. Konfigurasi Storage

Jalankan perintah berikut untuk menghubungkan penyimpanan publik:

```bash
php artisan storage:link
```

### 8. Jalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Kemudian buka terminal baru dan jalankan Vite:

```bash
npm run dev
```

Akses aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

### 9. Build Frontend untuk Produksi

Untuk membangun aset frontend:

```bash
npm run build
```

## Pengujian

Untuk menjalankan pengujian aplikasi:

```bash
php artisan test
```

Atau menggunakan Composer:

```bash
composer test
```

## Dokumentasi Tambahan

Dokumentasi proyek tersedia pada direktori `docs/`:

- **PRD.md** — Product Requirements Document yang berisi kebutuhan sistem, fitur, hak akses, dan kriteria penerimaan.
- **prompt-desain.md** — Dokumentasi arahan perancangan antarmuka.
- **screenshots/** — Dokumentasi proses perancangan.

## Catatan Pengembangan

Aplikasi dikembangkan menggunakan Laravel dengan database MySQL untuk lingkungan pengembangan lokal. Konfigurasi proyek juga menyediakan dukungan untuk pengembangan infrastruktur produksi menggunakan PostgreSQL/Supabase dan penyimpanan S3-compatible.

Seluruh konfigurasi kredensial dan layanan eksternal harus disesuaikan dengan lingkungan deployment masing-masing.

---

**UAS Pemrograman Berbasis Web (PBW)**  
**Sistem Informasi Layanan & Artikel Hukum (STH)**
