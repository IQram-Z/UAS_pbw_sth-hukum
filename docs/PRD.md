  # PRD — Sistem Informasi Layanan & Artikel Hukum (STH)
  
  ## 1. Ringkasan Produk
  Aplikasi web **Layanan Bantuan Hukum & Artikel Hukum** untuk Sekolah Tinggi Hukum. Fokus utamanya adalah direktori layanan bantuan hukum, alur pengajuan/penjadwalan konsultasi, serta publikasi artikel hukum terindeks—bukan portal berita kampus umum.
  
  ## 2. Peran & Pengguna
  - **Masyarakat / Pencari Bantuan Hukum:** mencari layanan hukum, membaca artikel hukum, melihat jadwal/syarat konsultasi.
  - **Editor:** mengelola layanan bantuan hukum, artikel hukum, dan dokumen/referensi pendukung yang diizinkan.
  - **Admin:** mengelola seluruh modul termasuk manajemen akun pengguna (`users`).
  
  ## 3. Fitur Utama (Publik)
  - Pencarian & filter katalog **Layanan Bantuan Hukum** (jenis layanan, bidang hukum, status ketersediaan) + halaman detail berbasis `slug` unik.
  - Pencarian & filter **Artikel Hukum** (topik/kategori, tahun/tanggal terbit, paginasi) + halaman detail berbasis `slug` unik.
  - Panduan singkat alur bantuan hukum & kontak klinik hukum (tanpa sistem pembayaran online).
  - Responsif di lebar **360 px** dan **1366 px**.
  
  ## 4. Fitur Utama (Internal / Admin)
  - Autentikasi sesi (login/logout, tanpa registrasi publik, pembatasan percobaan login).
  - Dashboard ringkasan jumlah layanan, artikel, kategori, dan status publikasi.
  - **CRUD `legal_services`** (layanan bantuan hukum & artikel hukum): judul, `slug` unik, jenis (`service`|`article`), ringkasan, isi/prosedur, unggah gambar/lampiran via disk konfigurasi, status terbit.
  - **CRUD Pendukung** (memenuhi minimal 4 tabel utama selain `users`):
    - `legal_categories` (bidang/kategori hukum)
    - `consultation_requests` (permohonan konsultasi masuk & status tindak lanjut)
    - `legal_references` (dasar hukum / peraturan rujukan terkait layanan atau artikel)
  - **Manajemen Pengguna** (khusus `admin`).
  
  ## 5. Hak Akses & Keamanan
  - **Admin:** akses penuh semua modul dan manajemen pengguna.
  - **Editor:** hanya akses modul konten hukum & tindak lanjut konsultasi; **HTTP 403** saat mengakses manajemen pengguna.
  - Validasi server (Form Request), CSRF, password hash, tanpa kredensial di kode/repo.
  
  ## 6. Portabilitas Data & Infrastruktur
  - Eloquent ORM tanpa raw SQL, backtick, atau fungsi khusus MySQL.
  - Lokal: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL.
  - Produksi: PostgreSQL di Supabase (Session pooler, Data API nonaktif), media di Supabase Storage (`s3` disk), aplikasi di Vercel.
  
  ## 7. Di Luar Lingkup
  - PMB mahasiswa baru, SIAKAD, pembayaran biaya perkara/jasa, e-court resmi.
  
  ## 8. Kriteria Selesai (Acceptance Criteria)
  - Layanan dan artikel hukum yang dipublikasikan tampil di halaman publik dengan `slug` unik dan paginasi.
  - `editor` menerima **403** pada route/aksi manajemen pengguna.
  - Minimal 5 feature test lulus (`php artisan test`).
  - Tampilan rapi di `360 px` dan `1366 px`.
  - Migrasi & seed sukses di PostgreSQL Supabase, gambar tersimpan di Supabase Storage, dan aplikasi aktif di Vercel.