# 01. PRD Ringkas, User Flow & Kontrak Route (Lintas Tim)

## 1. PRD Ringkas (MVP CampusQuest)
**Tujuan**: Mendorong keaktifan non-akademik & akademik mahasiswa Telkom University melalui sistem misi (quest), verifikasi bukti partisipasi, XP, level, badge, leaderboard, tim kolaborasi, dan portofolio digital siap ekspor PDF.

### Daftar Role Pengguna
1. **Guest (Publik)**: Melihat beranda publik (`/`), login (`/login`), dan registrasi akun baru (`/register` - tahap backend).
2. **Mahasiswa**: Menjelajahi Katalog Quest, mendaftar kegiatan mitra, mengajukan bukti kegiatan, memantau Dashboard (XP, level, badge), melihat Leaderboard (Mahasiswa, Fakultas, Kelompok), mengelola Tim, dan mengekspor Portofolio Digital PDF.
3. **Admin / Verifikator**: Memeriksa bukti partisipasi mahasiswa, menyetujui/menolak pengajuan beserta catatan, memicu distribusi XP & badge, serta mengelola data misi & badge.

### Ruang Lingkup MVP (6 Epic)
| Epic | Modul | PIC | Fitur Inti |
| :-: | :--- | :--- | :--- |
| 1 | Pengajuan & Validasi Misi | Nayla Assyifa | Form pengajuan bukti, riwayat status, panel verifikasi Admin |
| 2 | Sistem Gamifikasi | Nathasya Yuan M. | Dashboard XP, level otomatis, koleksi badge & notifikasi |
| 3 | Leaderboard & Peringkat | Nur Syadira | Podium pilar Mahasiswa, Fakultas, Kelompok, dan posisi pribadi |
| 4 | Campus Exploration & Katalog | Naira Cahaya P. | Katalog Quest visual, pendaftaran mitra, eksplorasi lokasi (GPS) |
| 5 | Team Quest | Anggita Cahyati H. | Buat tim, undang anggota, terima/tolak undangan, progres & XP tim |
| 6 | Digital Achievement Portfolio | Fathurrahman A. | Portofolio otomatis dari misi disetujui, filter kategori, ekspor PDF |

### Batasan Sistem
- Satu aplikasi web monolith Laravel (tanpa mobile native app terpisah).
- Upload bukti dibatasi pada format `PDF`, `JPG`, `PNG` (maksimal `5 MB`).
- Pengajuan ganda untuk misi yang sama ditolak jika status sebelumnya masih `Menunggu` atau `Disetujui`.

---

## 2. User Flow / Flowchart Sistem

```mermaid
flowchart TD
    A["Beranda Publik (/)"] --> B["Login / Register"]
    B --> C{"Role Pengguna?"}
    C -- "Mahasiswa" --> D["Dashboard (XP, Level, Badge)"]
    C -- "Admin" --> K["Panel Verifikator (/admin/submissions)"]

    D --> E["Katalog Quest (/missions)"]
    E --> F["Ikuti Kegiatan Mitra (/missions/{id}/register)"]
    E --> G["Ajukan Bukti (/submissions?mission_id={id})"]
    F --> G
    G --> H["Status: Menunggu Validasi"]

    K --> I{"Validasi Bukti"}
    I -- "Disetujui" --> J["Tambah XP, Update Level, Auto-Badge, Update XP Tim"]
    I -- "Ditolak" --> L["Kirim Alasan Penolakan ke Mahasiswa"]
    J --> M["Tampil di Leaderboard & Portofolio Digital (Ekspor PDF)"]

    D --> N["Logout"]
    K --> N
```

---

## 3. Kontrak Route & Payload (Laravel Blade / Form / AJAX)

### A. Endpoint Sudah Aktif Saat Ini
| Method | URL | Payload / Query | Response Sukses | Response Gagal |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | - | `200 HTML` (Landing page) | `500` |
| `GET` | `/login` | - | `200 HTML` (Form login SSO) | `500` |
| `GET` | `/dashboard` | - | `200 HTML` (Ringkasan XP, misi prioritas, badge) | `500` |
| `GET` | `/missions` | `?q=` (opsional) | `200 HTML` (Daftar misi aktif) | `500` |
| `GET` | `/missions/{mission}/register` | - | `200 HTML` (Form pendaftaran mitra) | `404` |
| `POST` | `/missions/{mission}/register` | `participant_name`, `participant_nim`, `participant_email` | `302 Redirect` + flash `registered` | `302` / `422` validation error |
| `GET` | `/submissions` | `?mission_id=` (opsional) | `200 HTML` (Form pengajuan + riwayat) | `500` |
| `POST` | `/submissions` | `mission_id`, `user_id`*, `participation_role`, `proof_file_name` (akan jadi file `proof_file`), `notes` | `302 Redirect` atau `200 JSON` (`Accept: application/json`) | `422 JSON` / `302` errors |
| `GET` | `/leaderboard` | - | `200 HTML` (Tab Mahasiswa, Fakultas, Kelompok) | `500` |
| `GET` | `/teams` | - | `200 HTML` (Tim aktif & undangan) | `500` |
| `POST` | `/teams/{team}/members` | `user_id`, `role_in_team` | `302 Redirect` + flash `success` | `422` / `302` errors |
| `POST` | `/teams/{team}/respond` | `action` (`accept` atau `decline`) | `302 Redirect` + flash `success` | `422` / `302` errors |
| `GET` | `/portfolio` | `?nim=` (opsional) | `200 HTML` (Portofolio tervalidasi + cetak PDF) | `500` |
| `GET` | `/admin/submissions` | - | `200 HTML` (Antrean validasi Admin) | `403` (setelah RBAC) |
| `POST` | `/admin/submissions/{submission}/status` | `status` (`Disetujui` / `Ditolak`), `admin_notes` | `302 Redirect` atau `200 JSON` | `422` / `403` |

*\*Catatan*: `user_id` pada `POST /submissions` akan digantikan otomatis oleh `auth()->id()` setelah modul Auth diaktifkan.

### B. Endpoint Rencana Tahap Backend Berikutnya
| Method | URL | Payload | Response |
| :--- | :--- | :--- | :--- |
| `POST` | `/register` | `name`, `nim`, `email`, `faculty`, `password`, `password_confirmation` | `302` ke `/dashboard` |
| `POST` | `/login` | `email` (atau `nim`), `password`, `remember` | `302` ke `/dashboard` atau `/admin/submissions` |
| `POST` | `/logout` | `_token` | `302` ke `/` |
| `POST` | `/admin/missions` | `title`, `category`, `mission_type`, `xp_reward`, `deadline`, `partner_name` | `302` + flash `success` |
| `POST` | `/missions/{mission}/checkin` | `latitude`, `longitude`, `accuracy` | `200 JSON` / `422 JSON` (di luar radius) |

### Contoh Response JSON (AJAX / `Accept: application/json`)
**Sukses (`200 OK`)**:
```json
{
  "success": true,
  "message": "Pengajuan bukti misi berhasil disimpan dan menunggu validasi Admin!"
}
```

**Gagal Validasi (`422 Unprocessable Entity`)**:
```json
{
  "message": "The mission id field is required.",
  "errors": {
    "mission_id": ["The mission id field is required."],
    "proof_file": ["File harus berformat PDF, JPG, atau PNG maksimal 5 MB."]
  }
}
```
