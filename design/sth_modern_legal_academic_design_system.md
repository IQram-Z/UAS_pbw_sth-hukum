---
name: "STH — Modern Legal Academic Design System"
description: "Sistem desain resmi Sekolah Tinggi Hukum (STH) yang memadukan wibawa institusi pendidikan tinggi hukum dengan profesionalisme firma hukum modern."
---

## Overview

Sistem desain ini dirancang untuk **Sekolah Tinggi Hukum (STH)** dengan konsep *Modern Legal Academic Institution*. Antarmuka memadukan ketegasan institusi akademik hukum—melalui tipografi serif klasik, hierarki editorial yang luas, dan warna biru dongker (*navy*)—dengan efisiensi serta keterpercayaan firma hukum modern.

Target audiens mencakup calon mahasiswa, sivitas akademika, pencari keadilan (pemohon bantuan hukum), praktisi hukum, serta pengelola internal (Admin dan Editor). Bahasa antarmuka menggunakan Bahasa Indonesia baku yang lugas, berwibawa, dan bebas dari jargon pemasaran yang berlebihan.

## Colors

Palet warna didominasi latar putih bersih (`#FFFFFF`) agar konten hukum dan artikel editorial nyaman dibaca, ditopang oleh spektrum *navy* untuk struktur dan otoritas, serta aksen emas institusional secara terbatas untuk penekanan CTA utama, garis dekoratif tipis, dan ikon *outline*.

- **Primary Navy (`#142B49`):** Digunakan untuk heading utama, tombol primer, dan elemen identitas institusi.
- **Deep Navy (`#0D1B2A`):** Digunakan khusus untuk *footer* publik dan *sidebar* navigasi internal.
- **Secondary Navy (`#24466D`) & Royal Blue (`#315784`):** Digunakan untuk status *hover* tombol/blok navy dan elemen pendukung interaktif.
- **Institutional Gold (`#C5A044`) & Light Gold (`#E5D3A0`):** Digunakan terbatas pada tombol CTA konsultasi utama, bingkai tipis, dan aksen ikon *outline*. Teks di atas emas menggunakan `#0D1B2A` demi kontras WCAG AA yang optimal.
- **Warna Status Fungsional:** Terpisah dari palet merek, hanya digunakan untuk indikator ketersediaan layanan, status publikasi, dan validasi formulir.

```yaml
colors:
  primary: "#142B49"
  on-primary: "#FFFFFF"
  primary-container: "#EBF1FF"
  on-primary-container: "#0D1B2A"
  secondary: "#24466D"
  on-secondary: "#FFFFFF"
  royal-blue: "#315784"
  on-royal-blue: "#FFFFFF"
  deep-navy: "#0D1B2A"
  on-deep-navy: "#FFFFFF"
  accent: "#C5A044"
  on-accent: "#0D1B2A"
  accent-light: "#E5D3A0"
  on-accent-light: "#0D1B2A"
  surface: "#FFFFFF"
  on-surface: "#374151"
  on-surface-strong: "#142B49"
  on-surface-variant: "#6B7280"
  surface-container-low: "#F8F9FB"
  surface-container: "#F1F3F5"
  outline: "#CBD5E1"
  outline-variant: "#E1E5EB"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#B91C1C"
  on-error: "#FFFFFF"
  error-container: "#FEE2E2"
  on-error-container: "#7F1D1D"
```

## Typography

Sistem tipografi memadukan **Libre Baskerville** untuk judul utama, tajuk artikel hukum, dan nama layanan guna menghadirkan wibawa akademik, dengan **Inter** untuk navigasi, tombol, formulir, tabel data, dan teks isi agar keterbacaan tetap tajam di semua ukuran layar.

```yaml
typography:
  display-lg:
    fontFamily: "Libre Baskerville"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 54px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Libre Baskerville"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Libre Baskerville"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 46px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Libre Baskerville"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Libre Baskerville"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Libre Baskerville"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Libre Baskerville"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.15px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.3px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimal `1280px`) dengan 12 kolom pada desktop dan sistem skala spasi kelipatan `4px` / `8px`. Halaman publik mempertahankan ruang putih yang lapang antar-seksi (`64px–80px` pada desktop, `40px` pada seluler), sedangkan halaman bacaan artikel editorial dibatasi pada lebar optimal `~800px`.

- **Responsivitas Wajib:** Rapi tanpa *horizontal overflow* pada lebar `360px` (1 kolom, menu *drawer* seluler), `768px` (tablet 2 kolom), `1366px` dan `1920px` (desktop 3–4 kolom proporsional).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Antarmuka menghindari *glassmorphism*, efek blur latar (*backdrop-blur*), maupun bayangan (*drop shadow*) yang berat. Hierarki kedalaman dibangun melalui kontras latar netral (`#FFFFFF` di atas `#F8F9FB`), garis batas tipis (`1px solid #E1E5EB`), dan bingkai aksen emas tipis (`1px solid #C5A044` atau `#E5D3A0`) pada elemen institusional terpilih.

## Shapes

Bentuk komponen bersifat tegas dan formal dengan sudut membulat minimal antara `4px` hingga `8px`. Tombol berbentuk kapsul (*pill button*) dihindari agar kesan institusi hukum yang serius dan terstruktur tetap terjaga.

```yaml
rounded:
  sm: 4px
  DEFAULT: 6px
  md: 8px
  lg: 8px
```

## Motion & Micro-interaction

Animasi bersifat cepat, fungsional, dan tidak mencolok. Perubahan warna pada *hover* tombol atau tautan berlangsung dalam `150ms`, sedangkan pembukaan menu *dropdown* atau panel *modal* menggunakan transisi `200ms` dengan kurva perlambatan yang halus.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Bicara:** Resmi, akademis, objektif, dan menenangkan. Menghindari klaim hiperbolis atau bahasa pemasaran kasual.
- **Kapitalisasi:** *Title Case* untuk judul layanan, program studi, dan tajuk navigasi; *Sentence Case* untuk deskripsi, paragraf artikel, label formulir, dan pesan status.
- **Label Aksi:** Gunakan kata kerja spesifik (*"Ajukan Konsultasi"*, *"Lihat Detail Layanan"*, *"Simpan Perubahan"*), bukan *"Submit"* atau *"OK"*.
- **Konsistensi Bahasa:** Seluruh label UI, placeholder, dan pesan validasi ditulis dalam Bahasa Indonesia.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`

## Do's and Don'ts

- **Lakukan:** Gunakan ikon *outline* (`Material Symbols Outlined`), latar putih dominan, tipografi serif *navy* pada judul, dan *border radius* 4–8px.
- **Jangan:** Jangan menggunakan emoji, *glassmorphism*, gradien mencolok, bayangan tebal, tombol *pill* (`rounded-full`) pada CTA/badge, atau fitur *marketplace*, pembayaran, *e-court*, dan registrasi publik.
