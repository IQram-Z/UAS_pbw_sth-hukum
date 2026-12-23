Rancang antarmuka web resmi Sekolah Tinggi Hukum (STH) dalam bahasa Indonesia dengan konsep Modern Legal Academic Institution—menggabungkan wibawa institusi pendidikan tinggi hukum dengan profesionalisme firma hukum modern. Jangan membuat tampilan seperti portal berita kampus generik, marketplace, SaaS dashboard di halaman publik, e-court, atau sistem pembayaran.

Gunakan gambar referensi yang dilampirkan sebagai acuan utama untuk komposisi hero dua kolom, tipografi serif berwarna navy, aksen emas, tata letak luas dan proporsional, serta latar putih dominan. Jangan menyalin nama, logo, atau identitas firma hukum pada gambar referensi; adaptasikan seluruhnya menjadi identitas Sekolah Tinggi Hukum (STH).

Sistem warna & gaya visual (konsisten di semua halaman):
- Warna utama: Deep Navy (#0D1B2A) untuk footer & sidebar, Primary Navy (#142B49) untuk heading & tombol utama, Secondary Navy (#24466D) untuk blok/hover, Royal Blue (#315784) untuk elemen pendukung.
- Aksen: Institutional Gold (#C5A044) & Light Gold (#E5D3A0) secara terbatas untuk CTA, garis dekoratif, dan ikon outline.
- Netral: Putih (#FFFFFF) dominan, Off White (#F8F9FB), Soft Gray (#F1F3F5), border (#E1E5EB), teks isi (#374151), metadata (#6B7280).
- Tipografi: Libre Baskerville atau Playfair Display untuk judul/artikel/layanan; Inter untuk navigasi, tombol, form, tabel, dan isi.
- Komponen: border radius tegas 4–8px, ikon outline (tanpa emoji), tanpa glassmorphism, tanpa gradient/shadow berlebihan, tanpa tombol pill berlebih.
- Responsif: rapi pada lebar 360px (tanpa overflow horizontal), 768px, 1366px, dan 1920px.

Struktur halaman & modul wajib (sesuai PRD UAS No. 9 — fokus Layanan Bantuan Hukum & Artikel Hukum):
1. Beranda:
   - Header sticky putih: logo/nama STH, menu Beranda, Profil (dropdown: Sambutan, Visi & Misi, Fasilitas), Program Studi, Layanan Hukum, Artikel Hukum, Informasi (dropdown: Berita, Pengumuman), tombol CTA emas "Ajukan Konsultasi".
   - Hero 2 kolom (45% teks navy/gold + 2 CTA tegas, 55% foto gedung hukum terbelah 3 panel vertikal berjarak tipis dengan tinggi bervariasi).
   - Layanan Bantuan Hukum (grid 3 kolom, bidang hukum, status ketersediaan, link lihat layanan).
   - Sambutan Ketua STH (2 kolom, bingkai emas tipis, placeholder jelas jika belum ada data resmi).
   - Artikel Hukum (editorial asimetris: 1 unggulan besar + 3 daftar/thumbnail).
   - Berita Kampus (3 kolom) & Pengumuman (daftar horizontal).
   - Visi & Misi (background navy), Program Studi, Fasilitas, Consultation CTA (navy), Footer 4 kolom (#0D1B2A).
2. Direktori Layanan Hukum: header navy + breadcrumb, pencarian, filter jenis/bidang/status, paginasi, empty state, grid 3 kolom.
3. Detail Layanan Hukum (/layanan-hukum/{slug}): layout 70/30 (konten, syarat, prosedur, dasar hukum + sidebar sticky & tombol Ajukan Konsultasi).
4. Permohonan Konsultasi: panduan singkat, form validasi, notifikasi sukses (tanpa pembayaran atau registrasi publik).
5. Indeks & Detail Artikel Hukum (/artikel-hukum/{slug}): editorial ~800px, kategori, tanggal, referensi peraturan, artikel terkait.
6. Halaman institusi pendukung: Profil, Program Studi, Fasilitas, Berita, Pengumuman (header, breadcrumb, footer konsisten).
7. Login Internal: 2 kolom (kiri navy + arsitektur, kanan form email/password + toggle lihat password, tanpa registrasi publik).
8. Dashboard & CRUD Admin/Editor: sidebar navy (Dashboard, Layanan Bantuan Hukum, Artikel Hukum, Kategori Hukum, Referensi Hukum, Permohonan Konsultasi, serta Manajemen Pengguna khusus Admin), topbar, statistik ringkas, tabel & form CRUD (judul, slug, jenis service/article, kategori, ringkasan, isi/prosedur, gambar, lampiran, referensi hukum, status publikasi).