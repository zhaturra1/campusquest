# 04. Progress Tugas Besar & Preview Halaman (CampusQuest)

Dokumen ini merangkum progres pengembangan **CampusQuest (Kelompok 5, S1 Teknologi Informasi, Telkom University)** beserta tangkapan layar aktual setiap halaman.

## 1. Ringkasan Progress per Modul

| Area / Modul | PIC | Status Frontend | Status Backend | Catatan Progres |
| :--- | :--- | :---: | :---: | :--- |
| Beranda Publik (`/`) & Login (`/login`) | Tim | Selesai | Tahap Berikutnya | Landing editorial Navy-Blue-Lime & halaman Login SSO sudah aktif; login nyata (`POST /login`) & `/register` dijadwalkan di Tahap 1 Backend. |
| Epic 1: Pengajuan & Validasi Misi (`/submissions`, `/admin/submissions`) | Nayla Assyifa | Selesai | Berjalan | Form pengajuan 2 panel clean dengan strip misi aktif + grup "Sudah Diikuti", tersimpan ke SQLite; upload file asli & auto-XP dijadwalkan di Tahap 2 Backend. |
| Epic 2: Dashboard Gamifikasi (`/dashboard`) | Nathasya Yuan M. | Selesai | Berjalan | Layout bersih 2 kolom (Misi Prioritas + Koleksi Badge), terhubung langsung ke tabel `users`, `missions`, dan `badges`. |
| Epic 3: Leaderboard (`/leaderboard`) | Nur Syadira | Selesai | Berjalan | Podium pilar bertingkat (#1 di tengah) untuk 3 tab (`Mahasiswa`, `Fakultas`, `Kelompok`), Strip Posisi Anda, logo badge mahasiswa, dan Prestasi Terbaru. |
| Epic 4: Katalog Quest & Pendaftaran Mitra (`/missions`) | Naira Cahaya P. | Selesai | Berjalan | Kartu visual 16:9 dengan ilustrasi kegiatan, tombol **Ikuti Kegiatan** ke halaman pendaftaran mitra (`/missions/{id}/register`), dan tombol **Ajukan Bukti** langsung ke `/submissions?mission_id=...`. |
| Epic 5: Tim & Kolaborasi (`/teams`) | Anggita Cahyati H. | Aktif (siap poles) | Berjalan | Tambah anggota tim dan terima/tolak undangan sudah tersimpan ke SQLite. |
| Epic 6: Portofolio Digital (`/portfolio`) | Fathurrahman A. | Aktif (siap poles) | Berjalan | Menampilkan pencapaian tervalidasi + ekspor cetak PDF (`@media print`). |
| Fondasi Teknis & Kualitas | Tim | Selesai | Selesai | Tailwind CSS statis (tanpa CDN blocking), 3 automated feature tests (47 assertions lulus), dokumentasi lengkap, dan sinkronisasi 8 branch GitHub. |

---

## 2. Preview Tampilan per Halaman

### 1. Beranda Publik (`/`)
Halaman utama publik berpalet Navy, Royal Blue, Cyan, Warm Cream, dan Lime yang menampilkan ringkasan statistik kampus, misi unggulan, dan mahasiswa teratas.

![Beranda Publik CampusQuest](screenshots/01-landing.png)

### 2. Halaman Login SSO (`/login`)
Halaman masuk akun mahasiswa dan verifikator dengan tampilan fokus satu kolom yang selaras dengan beranda.

![Halaman Login SSO](screenshots/02-login.png)

### 3. Dashboard Mahasiswa (`/dashboard`)
Ringkasan level, total XP, misi prioritas, dan koleksi badge mahasiswa dengan layout yang bersih dan ringan dibaca.

![Dashboard Mahasiswa](screenshots/03-dashboard.png)

### 4. Katalog Quest (`/missions`)
Daftar kegiatan mitra kampus dalam bentuk kartu visual 16:9 lengkap dengan pencarian, filter kategori, tombol **Ikuti Kegiatan**, dan tombol **Ajukan Bukti**.

![Katalog Quest](screenshots/04-missions.png)

### 5. Halaman Pendaftaran Kegiatan Mitra (`/missions/{id}/register`)
Halaman pendaftaran kegiatan yang terhubung langsung dari tombol **Ikuti Kegiatan** pada Katalog Quest.

![Pendaftaran Kegiatan Mitra](screenshots/05-partner-register.png)

### 6. Pengajuan Misi (`/submissions`)
Alur pengajuan satu pintu dengan strip misi aktif (Deep Navy), pilihan peran partisipasi (Cyan), area unggah bukti, catatan opsional untuk verifikator, dan panel Riwayat Pengajuan.

![Pengajuan Misi](screenshots/06-submissions.png)

### 7. Leaderboard (`/leaderboard`)
Papan peringkat visual bergaya podium pilar bertingkat (#1 di tengah) untuk 3 kategori (**Mahasiswa**, **Fakultas**, **Kelompok**), lengkap dengan Strip Posisi Anda, logo badge mahasiswa, dan Prestasi Terbaru.

![Leaderboard CampusQuest](screenshots/07-leaderboard.png)

### 8. Tim & Kolaborasi (`/teams`)
Pengelolaan skuad kolaborasi mahasiswa, daftar anggota, tambah anggota, serta respon undangan tim.

![Tim dan Kolaborasi](screenshots/08-teams.png)

### 9. Portofolio Digital (`/portfolio`)
Portofolio pencapaian tervalidasi otomatis beserta ringkasan XP, koleksi badge, dan dukungan cetak/ekspor PDF.

![Portofolio Digital](screenshots/09-portfolio.png)

### 10. Panel Verifikator Admin (`/admin/submissions`)
Antrean validasi bukti partisipasi mahasiswa bagi Admin/Verifikator untuk menyetujui atau menolak pengajuan.

![Panel Verifikator Admin](screenshots/10-admin-verifikator.png)

---

## 3. Target Tahap Berikutnya
1. **Backend Tahap 1**: Migrasi tabel `mission_registrations` + halaman `/register` + Login/Logout & middleware RBAC (`auth`, `role:admin`).
2. **Backend Tahap 2**: Upload file bukti asli (`storage/app/public/proofs`) + automasi penambahan XP, kenaikan level, pemberian badge otomatis, dan sinkronisasi XP tim saat Admin menyetujui bukti.
3. **Poles Frontend Sisa**: Merapikan tampilan `/teams`, `/portfolio`, dan `/admin/submissions` mengikuti gaya clean terbaru.
