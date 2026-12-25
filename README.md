# CampusQuest: Gamifikasi Pengembangan Diri Mahasiswa

Aplikasi web manajemen keaktifan dan portofolio digital mahasiswa Telkom University berbasis **Laravel 13**, **Blade**, **Tailwind CSS**, dan **SQLite** (kompatibel MySQL). Dikembangkan oleh **Kelompok 5 (S1 Teknologi Informasi)**.

## Tech Stack
- **Backend**: Laravel 13 (PHP 8.2+), Eloquent ORM
- **Frontend**: Laravel Blade, Tailwind CSS v3 (terkompilasi statis di `public/css/tailwind.css`), Vanilla JavaScript
- **Database**: SQLite (`database/database.sqlite`, dapat beralih ke MySQL melalui `.env`)

## Instalasi Lokal
```bash
# 1. Clone repo & masuk ke folder proyek
git clone https://github.com/zhaturra1/campusquest.git
cd campusquest

# 2. Install dependency PHP
composer install

# 3. Salin konfigurasi environment & buat APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Siapkan database SQLite & jalankan migrasi + data awal
# Windows PowerShell: New-Item -ItemType File -Force database/database.sqlite
touch database/database.sqlite
php artisan migrate:fresh --seed

# 5. Jalankan server lokal
php artisan serve
```

Buka aplikasi di `http://127.0.0.1:8000`.
> **Catatan CSS**: `public/css/tailwind.css` sudah ikut di-commit, sehingga anggota tim tidak wajib menjalankan `npm run build` kecuali mengubah kelas Tailwind baru.

## Akun Demo (Hasil Seeder)
| Role | Nama | NIM | Email | Password |
| :--- | :--- | :--- | :--- | :--- |
| Mahasiswa | Nathasya Yuan Maharani | `103032400001` | `nathasya@student.telkomuniversity.ac.id` | `password123` |
| Mahasiswa | Fathurrahman Alfarizi | `103032400035` | `fathur@student.telkomuniversity.ac.id` | `password123` |
| Mahasiswa | Nayla Assyifa | `103032400078` | `nayla@student.telkomuniversity.ac.id` | `password123` |
| Admin / Verifikator | Admin Kemahasiswaan | `ADMIN-001` | `admin@telkomuniversity.ac.id` | `password123` |

## Dokumentasi Proyek
- [01. PRD Ringkas, User Flow & Kontrak Route](docs/01-PRD-dan-Alur-Sistem.md)
- [02. Panduan Frontend, Struktur View & Hak Akses Halaman](docs/02-Frontend-dan-Akses-Halaman.md)
- [03. ERD, Kamus Data, Use Case, Sequence & Matriks RBAC](docs/03-Backend-ERD-dan-RBAC.md)
- [04. Progress Tugas Besar & Preview Halaman](docs/04-Progress-Tubes-dan-Preview-Halaman.md)
- [05. Ketentuan XP, Level, Badge & Poin Tim](docs/05-Ketentuan-XP-Level-dan-Badge.md)
- [DESIGN.md](DESIGN.md) (Palet warna Navy-Blue-Lime, tipografi, dan standar komponen UI)
- [CONTRIBUTING.md](CONTRIBUTING.md) (Pembagian Epic, branch, dan alur Git Kelompok 5)

## Pengujian
```bash
php artisan test
```
