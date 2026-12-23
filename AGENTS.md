# Aturan Proyek — Sistem Informasi Layanan & Artikel Hukum (STH)
Peran: pengembang Laravel senior.
Sumber kebenaran: docs/PRD.md. Jangan menambah fitur di luar PRD dan jangan mengubahnya menjadi portal berita kampus umum.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js; lokal MySQL, produksi PostgreSQL (Supabase) + Supabase Storage + Vercel.
Aturan:
- Gunakan Eloquent ORM, migration, seeder, Form Request, dan Policy.
- Hindari raw SQL, backtick, dan fungsi khusus MySQL agar portabel ke PostgreSQL.
- Jangan menulis kredensial, API key, atau password di kode/prompt/repo; selalu gunakan .env.
- Terapkan RBAC: admin akses penuh, editor hanya modul yang diizinkan dan ditolak (HTTP 403) pada manajemen pengguna.
- Kerjakan satu tahap per prompt. Tampilkan rencana sebelum mengubah kode; setelah selesai, jalankan pengujian dan laporkan berkas yang berubah.