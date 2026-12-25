# 05. Ketentuan XP, Level, Badge & Poin Tim (CampusQuest)

Dokumen ini menjadi acuan resmi aturan gamifikasi **CampusQuest (Telkom University)** untuk implementasi backend (`FR-38` s.d. `FR-54` dan `FR-71`) serta panduan transparan bagi mahasiswa dan Admin/Verifikator.

## 1. Prinsip & Formula Dasar XP
- **Prinsip**: Semakin tinggi **skala kegiatan** (Kampus -> Regional -> Nasional -> Internasional) dan **tingkat capaian/peran** (Peserta -> Finalis/Panitia -> Juara/Ketua), semakin besar XP yang diperoleh.
- **Formula**: `Total XP = XP Dasar (Kategori & Skala) + Bonus Peran/Capaian`
- **Pemicu**: XP hanya cair secara otomatis ke akun mahasiswa setelah bukti partisipasi berstatus **Disetujui** oleh Admin/Verifikator.

---

## 2. Rincian XP per Kategori & Skala Kegiatan

### A. Lomba & Kompetisi (Akademik, Teknologi, Olahraga, E-Sport, Seni)
| Tingkat / Skala | Peserta | Finalis / Semifinalis | Juara 3 | Juara 2 | Juara 1 |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Kampus / Fakultas** | 100 XP | 200 XP | 250 XP | 300 XP | 400 XP |
| **Regional / Provinsi** | 150 XP | 300 XP | 400 XP | 450 XP | 550 XP |
| **Nasional** | 200 XP | 400 XP | 550 XP | 650 XP | 800 XP |
| **Internasional** | 350 XP | 600 XP | 850 XP | 1,000 XP | 1,250 XP |

### B. Akademik, Riset & Publikasi Ilmiah
| Jenis Capaian | Skala | XP |
| :--- | :--- | :---: |
| Asisten Praktikum / Asisten Dosen (per semester) | Kampus | 350 XP |
| Publikasi Prosiding / Jurnal Mahasiswa Kampus | Kampus | 300 XP |
| Publikasi Jurnal Nasional Terakreditasi (SINTA) | Nasional | 500 XP |
| Hak Kekayaan Intelektual (HKI / Paten Sederhana) | Nasional | 700 XP |
| Publikasi Jurnal / Konferensi Internasional (Scopus / IEEE) | Internasional | 900 XP |

### C. Kepanitiaan & Organisasi (BEM, HIMA, UKM, PKKMB, Event)
| Peran | Skala Kampus | Skala Nasional | Skala Internasional |
| :--- | :---: | :---: | :---: |
| **Anggota / Staff Divisi** | 150 XP | 250 XP | 400 XP |
| **Koordinator Divisi / Sekretaris / Bendahara** | 250 XP | 350 XP | 500 XP |
| **Ketua Pelaksana / Ketua Organisasi** | 300 XP | 450 XP | 650 XP |

### D. Seminar, Workshop & Sertifikasi Kompetensi
| Jenis Kegiatan | Skala | XP |
| :--- | :--- | :---: |
| Peserta Seminar / Workshop | Kampus | 100 XP |
| Peserta Seminar / Workshop | Nasional | 150 XP |
| Peserta Seminar / Workshop | Internasional | 250 XP |
| Bonus Pembicara / Narasumber / Moderator | Semua skala | +150 XP |
| Sertifikasi Kompetensi Resmi (AWS, Google, Cisco, BNSP, dll.) | Nasional / Internasional | 400 XP |

### E. Kegiatan Sosial & Pengabdian Masyarakat
| Jenis Kegiatan | Cakupan | XP |
| :--- | :--- | :---: |
| Relawan / Bakti Sosial 1 Hari | Kampus / Sekitar | 150 XP |
| Pengabdian Masyarakat / Desa Binaan Multi-Hari | Regional / Nasional | 250 XP |
| Inisiator / Koordinator Program Sosial | Regional / Nasional | 350 XP |

### F. Campus Exploration / Check-in Lokasi (Opsional `FR-62c`)
| Jenis Aktivitas | Syarat Validasi | XP |
| :--- | :--- | :---: |
| Check-in Pameran / Kegiatan Lintas Fakultas | GPS dalam radius lokasi, maks. 1x per misi | 50 XP |

---

## 3. Aturan Ambang Level & Rank Tier (`FR-42` s.d. `FR-44`)

Level mahasiswa naik otomatis setiap kali total XP mencapai ambang batas berikut:

| Level | Ambang Minimum XP | Rank Tier | Keterangan |
| :-: | :---: | :--- | :--- |
| **1** | 0 XP | Newcomer | Akun baru hasil registrasi |
| **2** | 200 XP | Explorer | Menyelesaikan 1-2 kegiatan awal |
| **3** | 450 XP | Explorer II | Mulai aktif lintas kegiatan |
| **4** | 750 XP | Contender | Aktif di kepanitiaan / seminar / sosial |
| **5** | 1,100 XP | Contender II | Konsisten berkontribusi tiap semester |
| **6** | 1,400 XP | Scholar | Memiliki portofolio terverifikasi beragam |
| **7** | 1,700 XP | Scholar II | Berprestasi di lomba atau riset |
| **8** | 1,950 XP | Master Scholar | Peringkat atas di skala universitas |
| **9** | 2,500 XP | Master Scholar II | Kontributor unggulan multi-kategori |
| **10** | 3,200 XP | Campus Legend | Pencapaian tertinggi (lanjut +800 XP per level) |

---

## 4. Ketentuan Badge & Kriteria Auto-Award (`FR-45` s.d. `FR-48`)

Badge diberikan otomatis oleh sistem tanpa duplikat (`unique(user_id, badge_id)`):

| Nama Badge | Kategori | Syarat Perolehan | Status |
| :--- | :--- | :--- | :---: |
| **Pemula Kampus** | Onboarding | Total XP >= 100 XP (misi pertama disetujui) | Aktif di Seeder |
| **Aktif Seminar** | Pengembangan Diri | Total XP >= 500 XP atau >= 2 misi kategori Seminar | Aktif di Seeder |
| **Social Warrior** | Sosial & Kepanitiaan | Total XP >= 1,000 XP atau >= 2 misi Sosial/Kepanitiaan | Aktif di Seeder |
| **Juara Lomba** | Kompetisi | Total XP >= 1,500 XP atau >= 1 misi Lomba (Juara 1-3) | Aktif di Seeder |
| **Global Achiever** | Internasional | Minimal 1 kegiatan skala **Internasional** disetujui | Rekomendasi Lanjutan |
| **Squad Leader** | Team Quest | Memimpin tim dan menuntaskan >= 1 misi bertipe Tim | Rekomendasi Lanjutan |

---

## 5. Ketentuan XP Tim & Aturan Leaderboard (`FR-52`, `FR-71`, `FR-72`)
1. **Distribusi XP Misi Tim**: Ketika pengajuan misi bertipe `tim` disetujui Admin, setiap anggota tim berstatus `accepted` menerima **100% XP misi** ke akun masing-masing.
2. **Total XP Tim**: `teams.total_xp` dihitung otomatis sebagai jumlah total XP seluruh anggota aktif di dalam tim tersebut.
3. **Skala Fakultas**: Total XP fakultas di tab **Fakultas** adalah akumulasi `users.xp` seluruh mahasiswa aktif di fakultas tersebut.
4. **Aturan Tie-Break (`FR-52`)**: Jika dua mahasiswa memiliki total XP yang persis sama, peringkat lebih tinggi diberikan kepada mahasiswa yang mencapai total XP tersebut **lebih awal** (berdasarkan waktu persetujuan terakhir paling awal).

---

## 6. Aturan Validasi & Anti-Kecurangan (`FR-24`, `FR-25`, `FR-27`, `FR-40`)
- **Satu Misi Satu Klaim**: Mahasiswa tidak dapat mengajukan ulang misi yang sama jika masih berstatus `Menunggu` atau sudah `Disetujui`. Jika status `Ditolak`, mahasiswa boleh mengajukan ulang dengan bukti yang diperbaiki.
- **Anti Double-XP**: Backend wajib memeriksa `previousStatus !== 'Disetujui'` sebelum menambahkan XP, dan mencatat setiap penambahan ke tabel `xp_logs`.
- **Standar Bukti**: File wajib berformat `PDF`, `JPG`, atau `PNG` maksimal `5 MB`, terbaca jelas, serta mencantumkan nama kegiatan dan identitas mahasiswa.
- **Hak Koreksi Admin**: Jika ditemukan bukti tidak valid di kemudian hari, Admin dapat mengubah status ke `Ditolak` dengan alasan wajib tertulis agar tercatat di riwayat mahasiswa.
