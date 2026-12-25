# 03. ERD, Kamus Data, Use Case, Sequence & Matriks RBAC (Backend)

## 1. Entity Relationship Diagram (ERD)
Mencakup **7 tabel yang sudah aktif** di migrasi serta **4 tabel perluasan backend** (`mission_registrations`, `location_checkins`, `notifications`, `xp_logs`) sesuai `FR campusquest`.

```mermaid
erDiagram
    USERS ||--o{ SUBMISSIONS : "mengajukan"
    MISSIONS ||--o{ SUBMISSIONS : "memiliki"
    USERS ||--o{ USER_BADGES : "meraih"
    BADGES ||--o{ USER_BADGES : "diberikan_ke"
    USERS ||--o{ TEAMS : "memimpin"
    TEAMS ||--o{ TEAM_MEMBERS : "beranggotakan"
    USERS ||--o{ TEAM_MEMBERS : "bergabung"
    USERS ||--o{ MISSION_REGISTRATIONS : "mendaftar"
    MISSIONS ||--o{ MISSION_REGISTRATIONS : "diikuti"
    USERS ||--o{ LOCATION_CHECKINS : "check_in"
    MISSIONS ||--o{ LOCATION_CHECKINS : "lokasi_misi"
    USERS ||--o{ NOTIFICATIONS : "menerima"
    USERS ||--o{ XP_LOGS : "riwayat_xp"

    USERS {
        bigint id PK
        string nim UK
        string name
        string email UK
        string faculty
        string role
        int xp
        int level
        string password
    }

    MISSIONS {
        bigint id PK
        string title
        string category
        string mission_type
        string achievement_level
        text description
        string location
        decimal latitude
        decimal longitude
        int checkin_radius_m
        string image_path
        string partner_name
        string registration_url
        int xp_reward
        date deadline
        boolean is_active
    }

    SUBMISSIONS {
        bigint id PK
        bigint user_id FK
        bigint mission_id FK
        bigint team_id FK
        string participation_role
        date activity_date
        string proof_file
        text notes
        string status
        text admin_notes
        bigint validated_by FK
        timestamp validated_at
        boolean is_visible_in_portfolio
    }

    BADGES {
        bigint id PK
        string name
        string icon
        string description
        int min_xp
    }

    USER_BADGES {
        bigint id PK
        bigint user_id FK
        bigint badge_id FK
        timestamp awarded_at
    }

    TEAMS {
        bigint id PK
        string name
        string quest_target
        bigint mission_id FK
        bigint leader_id FK
        int total_xp
        int progress_percent
    }

    TEAM_MEMBERS {
        bigint id PK
        bigint team_id FK
        bigint user_id FK
        string role_in_team
        string status
    }

    MISSION_REGISTRATIONS {
        bigint id PK
        bigint user_id FK
        bigint mission_id FK
        timestamp registered_at
    }

    LOCATION_CHECKINS {
        bigint id PK
        bigint user_id FK
        bigint mission_id FK
        decimal latitude
        decimal longitude
        int distance_m
        timestamp checked_in_at
    }

    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        string title
        text message
        boolean is_read
    }

    XP_LOGS {
        bigint id PK
        bigint user_id FK
        string source_type
        bigint source_id
        int amount
        string description
    }
```

---

## 2. Kamus Data Ringkas
| Tabel | Status Migrasi | Key & Constraint Penting | Fungsi Utama |
| :--- | :---: | :--- | :--- |
| `users` | Aktif | PK `id`, UK `nim`, UK `email` | Data mahasiswa & admin, menyimpan `xp` dan `level` |
| `missions` | Aktif (perlu tambah tipe & GPS) | PK `id` | Katalog kegiatan, mitra, `xp_reward`, dan koordinat opsional |
| `submissions` | Aktif (perlu tambah tanggal & `validated_by`) | PK `id`, FK `user_id`, FK `mission_id` | Bukti partisipasi, status `Menunggu/Disetujui/Ditolak`, portofolio |
| `badges` | Aktif | PK `id` | Master badge dan syarat `min_xp` |
| `user_badges` | Aktif (tambah UK) | PK `id`, UK `(user_id, badge_id)` | Koleksi badge yang sudah diraih mahasiswa (cegah duplikat) |
| `teams` | Aktif | PK `id`, FK `leader_id` | Data kelompok kolaborasi dan akumulasi `total_xp` |
| `team_members` | Aktif (tambah `status` & UK) | PK `id`, UK `(team_id, user_id)` | Keanggotaan & undangan tim (`pending/accepted/declined`) |
| `mission_registrations` | Rencana Tahap 1 | PK `id`, UK `(user_id, mission_id)` | Riwayat kegiatan mitra yang sudah diikuti mahasiswa |
| `location_checkins` | Rencana (jika GPS wajib) | PK `id`, UK `(user_id, mission_id)` | Bukti check-in GPS untuk modul Campus Exploration |
| `notifications` | Rencana Tahap 2 | PK `id`, FK `user_id` | Notifikasi in-app saat pengajuan disetujui/ditolak |
| `xp_logs` | Rencana Tahap 2 | PK `id`, FK `user_id` | Audit perubahan XP dan pencegahan pemberian XP ganda |

---

## 3. Use Case Diagram

```mermaid
flowchart LR
    M["Mahasiswa"]
    A["Admin / Verifikator"]

    UC1(["Register & Login"])
    UC2(["Lihat Katalog & Daftar Kegiatan Mitra"])
    UC3(["Ajukan Bukti Partisipasi"])
    UC4(["Lihat Dashboard, Badge & Leaderboard"])
    UC5(["Kelola Tim & Undangan"])
    UC6(["Lihat & Ekspor Portofolio PDF"])
    UC7(["Verifikasi Bukti (Setujui / Tolak)"])
    UC8(["Kelola Misi & Badge"])

    M --> UC1
    M --> UC2
    M --> UC3
    M --> UC4
    M --> UC5
    M --> UC6

    A --> UC1
    A --> UC7
    A --> UC8
```

---

## 4. Sequence Diagram: Pengajuan Bukti & Validasi Admin

```mermaid
sequenceDiagram
    actor Mhs as Mahasiswa
    participant SubCtrl as SubmissionController
    participant DB as Database
    actor Admin as Admin / Verifikator
    participant ValCtrl as AdminValidationController

    Mhs->>SubCtrl: POST /submissions (mission_id, proof_file, notes)
    SubCtrl->>DB: Cek pengajuan ganda (Menunggu / Disetujui)
    alt Belum ada pengajuan aktif
        SubCtrl->>DB: Simpan file bukti & insert submissions (status: Menunggu)
        SubCtrl-->>Mhs: Redirect + pesan sukses
    else Sudah pernah diajukan
        SubCtrl-->>Mhs: Error 422 (Misi sudah diajukan)
    end

    Admin->>ValCtrl: POST /admin/submissions/{id}/status (Disetujui)
    ValCtrl->>DB: Cek status != Disetujui (cegah double XP)
    ValCtrl->>DB: Update status = Disetujui, validated_by, validated_at
    ValCtrl->>DB: Tambah users.xp, hitung users.level, insert xp_logs
    ValCtrl->>DB: Berikan badge otomatis (user_badges) jika xp >= min_xp
    ValCtrl->>DB: Update teams.total_xp & buat notifikasi mahasiswa
    ValCtrl-->>Admin: Redirect + konfirmasi validasi berhasil
```

---

## 5. Matriks Autentikasi & Otorisasi (RBAC)

| Resource / Modul | Middleware | Guest | Mahasiswa | Admin / Verifikator |
| :--- | :--- | :--- | :--- | :--- |
| Beranda, Login, Register | `web` | Read / Submit Auth | Read | Read |
| Katalog Quest (`/missions`) | `auth` | - | Read, Register | Read, Create, Update, Delete |
| Pengajuan Misi (`/submissions`) | `auth` | - | Create, Read (milik sendiri), Edit/Cancel saat `Menunggu` | Read (semua) |
| Panel Verifikator (`/admin/*`) | `auth`, `role:admin` | - | `403 Forbidden` | Read, Approve, Reject |
| Dashboard & Badge | `auth` | - | Read (milik sendiri) | Read, Kelola Master Badge |
| Leaderboard | `auth` | - | Read (Mahasiswa, Fakultas, Kelompok) | Read |
| Tim & Kolaborasi (`/teams`) | `auth` | - | Create Tim, Invite (Ketua), Accept/Decline | Read |
| Portofolio Digital (`/portfolio`) | `auth` | Read (jika link share aktif) | Read, Toggle Visibilitas, Export PDF | Read |
