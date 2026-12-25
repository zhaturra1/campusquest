# 02. Panduan Frontend, Struktur View & Hak Akses Halaman

## 1. Ringkasan Design Spec
Standar visual lengkap terdokumentasi di [DESIGN.md](../DESIGN.md). Aturan utama agar tampilan seluruh modul seragam:
- **Framework CSS**: Tailwind CSS v3 terkompilasi statis ke `public/css/tailwind.css` (dilarang memuat `cdn.tailwindcss.com`).
- **Palet Warna Resmi**:
  - **Deep Navy**: `#000B7F` (sidebar aktif, strip konteks misi/posisi, tab aktif)
  - **Royal Blue**: `#0047BB` (podium #1, aksen primer, focus ring)
  - **Bright Cyan**: `#0096FF` (tombol Ikuti Kegiatan, pill peran aktif, rank #2)
  - **Periwinkle**: `#EDF0FD` / `#C2CDFF` (latar sidebar, panggung podium, area upload)
  - **Warm Cream**: `#FFF0D9` dengan teks `#5C3400` (pill kategori, status Menunggu, rank #3)
  - **Lime**: `#CBF36A` dengan teks `#143D2D` (badge `+XP`, status Disetujui, CTA utama)
  - **Canvas**: `#FBFBFA` (latar halaman), `#FFFFFF` (permukaan kartu)
- **Tipografi**: `Plus Jakarta Sans` (heading) dan `Inter` (body/label).
- **Standar State UI (Wajib di Setiap Halaman)**:
  - **Loading State**: Tombol submit dinonaktifkan (`disabled`) dan label berubah menjadi `Mengirim...` saat form dikirim.
  - **Empty State**: Setiap daftar (`@forelse`) memiliki pesan `@empty` yang jelas tanpa tampilan kosong rusak.
  - **Error State**: Alert validasi `@if($errors->any())` tampil di atas form dengan warna `bg-error-container text-on-error-container`.
  - **Aksesibilitas**: Minimal target sentuh `44x44px` (`min-h-[44px]`), kontras WCAG AA, dan responsif tanpa horizontal overflow di layar `390px`.

---

## 2. Struktur Folder View & Aset (Anti-Conflict)

```text
resources/
├── css/
│   └── tailwind-input.css        # Entry Tailwind CSS
└── views/
    ├── layouts/
    │   └── app.blade.php         # Shell utama (Sidebar + Header) - edit hanya lewat kesepakatan tim
    ├── components/
    │   ├── campusquest-logo.blade.php
    │   └── gamification/         # Komponen badge, rank journey, dll.
    ├── auth/
    │   └── login.blade.php       # Halaman Login (& nanti register.blade.php)
    ├── landing.blade.php         # Beranda publik (/)
    ├── dashboard.blade.php       # Epic 2 (Nathasya)
    ├── leaderboard.blade.php     # Epic 3 (Nur Syadira)
    ├── missions/                 # Epic 4 (Naira)
    │   ├── index.blade.php
    │   └── register.blade.php
    ├── submissions/              # Epic 1 (Nayla)
    │   └── index.blade.php
    ├── admin/                    # Epic 1 (Nayla)
    │   └── submissions.blade.php
    ├── teams/                    # Epic 5 (Anggita)
    │   └── index.blade.php
    └── portfolio/                # Epic 6 (Fathurrahman)
        └── index.blade.php

public/
├── css/
│   ├── tailwind.css              # Hasil build Tailwind (commit ke Git)
│   └── style.css                 # Transisi halaman, focus ring, & @media print PDF
└── images/
    ├── badges/                   # Ikon SVG badge resmi
    └── missions/                 # Ilustrasi SVG 16:9 kartu kegiatan
```

---

## 3. Daftar Route & Hak Akses Halaman

| Halaman | Route | Akses Publik | Wajib Login (Mahasiswa) | Khusus Admin |
| :--- | :--- | :---: | :---: | :---: |
| Beranda Publik | `/` | Ya | Ya | Ya |
| Login & Register | `/login`, `/register` | Ya | Redirect ke Dashboard | Redirect ke Admin |
| Dashboard | `/dashboard` | Tidak | Ya | Ya |
| Katalog Quest | `/missions` | Tidak | Ya | Ya |
| Pendaftaran Mitra | `/missions/{mission}/register` | Tidak | Ya | Ya |
| Pengajuan Misi | `/submissions` | Tidak | Ya | Ya |
| Leaderboard | `/leaderboard` | Tidak | Ya | Ya |
| Tim & Kolaborasi | `/teams` | Tidak | Ya | Ya |
| Portofolio Digital | `/portfolio` | Opsional (via link share) | Ya | Ya |
| Panel Verifikator | `/admin/submissions` | Tidak | Tidak (`403`) | Ya |
