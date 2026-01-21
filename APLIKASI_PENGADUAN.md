# Aplikasi Pengaduan Bullying Sekolah

Platform web untuk pelaporan kasus bullying di sekolah dengan sistem Role-Based Access Control (RBAC).

## Fitur Utama

### 1. Role & Hak Akses

**Siswa**
- Membuat pengaduan dengan kategori (verbal, fisik, siber, lainnya)
- Melihat status pengaduan miliknya
- Upload bukti (opsional)
- Chat dengan Kesiswaan/BK setelah disetujui wali kelas
- Opsi pelaporan anonim

**Guru (Wali Kelas)**
- Melihat pengaduan dari siswa di kelas/rombel yang mereka tangani
- Menyetujui atau menolak pengaduan
- Memberikan catatan penolakan
- Chat untuk klarifikasi

**Kesiswaan/BK**
- Melihat hanya pengaduan yang sudah disetujui wali kelas
- Mengirim tanggapan/feedback via chat
- Mengubah status pengaduan (ditindak → selesai)
- Akses ke laporan statistik

**Admin**
- Full CRUD untuk semua master data (user, guru, siswa, kelas, rombel, jurusan)
- Melihat semua pengaduan tanpa batasan
- Kelola permissions per role
- Akses ke audit log lengkap

### 2. Alur Pengaduan & Status

```
Siswa membuat pengaduan
         ↓
  [Menunggu Persetujuan]
         ↓
   Wali Kelas review
    ↙          ↘
[Disetujui]  [Ditolak]
   ↓
[Disetujui Wali Kelas]
   ↓
Kesiswaan menangani
   ↓
[Ditindak Kesiswaan]
   ↓
[Selesai]
```

**Status Pengaduan:**
- `menunggu_persetujuan` - Baru dikirim siswa
- `disetujui_walikelas` - Disetujui wali kelas, bisa dilihat Kesiswaan
- `ditolak_walikelas` - Ditolak wali kelas dengan catatan
- `ditindak_kesiswaan` - Sedang ditangani oleh Kesiswaan
- `selesai` - Pengaduan telah diselesaikan

### 3. Fitur Chat

- Chat per pengaduan (thread-based)
- Hanya bisa diakses: siswa pemilik, wali kelas terkait, kesiswaan, admin
- Kesiswaan diberi badge "Bagian Kesiswaan/BK"
- Timestamp untuk setiap pesan

### 4. Laporan Bulanan

- Statistik jumlah siswa pelapor bulan ini vs bulan lalu
- Breakdown status pengaduan
- Breakdown kategori bullying
- Filter: bulan-tahun, kelas/rombel, jurusan

### 5. Audit Trail

Pencatatan aktivitas untuk:
- Login/Logout
- Create pengaduan
- Approve/Reject pengaduan
- Perubahan status
- Kirim chat
- Upload bukti

Format: `actorRole`, `actorId`, `action`, `entityType`, `entityId`, `meta`, `createdAt`

## Database Schema

### Tabel Utama

```
users
├── id, name, email, username, password, role_id, status

roles
├── id, name, display_name, description

permissions
├── id, name, display_name, description

role_permission
├── role_id, permission_id

jurusans
├── id, nama, kode, deskripsi

kelas
├── id, nama, tingkat (X, XI, XII)

rombels
├── id, nama, kode, kelas_id, jurusan_id, wali_kelas_guru_id

gurus
├── id, user_id, nip, nama_lengkap, nomor_telepon, is_wali_kelas, wali_kelas_rombel_id

siswas
├── id, user_id, nis, nama_lengkap, nomor_telepon, nama_ortu, kontak_ortu
├── kelas_id, jurusan_id, rombel_id

pengaduans
├── id, siswa_id, judul, kategori, kronologi, lokasi, tanggal_kejadian
├── terlapor, kelas_terlapor, is_anonim, status
├── catatan_penolakan, approved_at, rejected_at, handled_at, completed_at

pengaduan_bukties
├── id, pengaduan_id, file_url, file_type, original_filename, file_size

pengaduan_chats
├── id, pengaduan_id, sender_role, sender_id, message_text

audit_logs
├── id, actor_role, actor_id, action, entity_type, entity_id, meta, ip_address
```

## API Endpoints

### Auth
```
POST   /api/login              - Login
POST   /api/logout             - Logout
GET    /api/me                 - Get current user info
POST   /api/refresh            - Refresh token
```

### Pengaduan
```
POST   /api/pengaduan                          - Create pengaduan (siswa)
GET    /api/pengaduan/siswa                    - List pengaduan user (siswa)
GET    /api/pengaduan/guru                     - List pengaduan siswa (guru/wali kelas)
GET    /api/pengaduan/kesiswaan                - List pengaduan approved (kesiswaan)
GET    /api/pengaduan/admin                    - List semua pengaduan (admin)
GET    /api/pengaduan/{id}                     - Get detail pengaduan
POST   /api/pengaduan/{id}/approve             - Approve pengaduan (wali kelas)
POST   /api/pengaduan/{id}/reject              - Reject pengaduan (wali kelas)
POST   /api/pengaduan/{id}/handle              - Handle pengaduan (kesiswaan)
POST   /api/pengaduan/{id}/complete            - Complete pengaduan
```

### Chat
```
GET    /api/pengaduan/{id}/chat                - Get chats untuk pengaduan
POST   /api/pengaduan/{id}/chat                - Send chat message
```

### Laporan
```
GET    /api/laporan/bulanan                    - Get monthly report
GET    /api/laporan/audit-log                  - Get audit logs (admin)
```

### Master Data (Admin)
```
GET    /api/admin/master/jurusan               - Get all jurusan
POST   /api/admin/master/jurusan               - Create jurusan
PUT    /api/admin/master/jurusan/{id}          - Update jurusan
DELETE /api/admin/master/jurusan/{id}          - Delete jurusan

GET    /api/admin/master/kelas                 - Get all kelas
POST   /api/admin/master/kelas                 - Create kelas
PUT    /api/admin/master/kelas/{id}            - Update kelas
DELETE /api/admin/master/kelas/{id}            - Delete kelas

GET    /api/admin/master/rombel                - Get all rombel
POST   /api/admin/master/rombel                - Create rombel
PUT    /api/admin/master/rombel/{id}           - Update rombel
DELETE /api/admin/master/rombel/{id}           - Delete rombel

GET    /api/admin/user                         - Get all users
POST   /api/admin/user                         - Create user
PUT    /api/admin/user/{id}                    - Update user
DELETE /api/admin/user/{id}                    - Delete user
GET    /api/admin/user/roles                   - Get all roles

GET    /api/admin/guru                         - Get all guru
POST   /api/admin/guru                         - Create guru
PUT    /api/admin/guru/{id}                    - Update guru
DELETE /api/admin/guru/{id}                    - Delete guru

GET    /api/admin/siswa                        - Get all siswa
POST   /api/admin/siswa                        - Create siswa
PUT    /api/admin/siswa/{id}                   - Update siswa
DELETE /api/admin/siswa/{id}                   - Delete siswa
```

## Instalasi & Setup

### Prasyarat
- PHP 8.2+
- MySQL/PostgreSQL
- Composer
- Node.js & npm

### Steps

1. **Clone repository**
```bash
git clone <repo-url>
cd PENGADUAN_BULLY_SEKOLAH
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi database** (di `.env`)
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan_bullying
DB_USERNAME=root
DB_PASSWORD=
```

5. **Jalankan migrations & seeder**
```bash
php artisan migrate
php artisan db:seed
```

6. **Build assets**
```bash
npm run build
```

7. **Run development server**
```bash
php artisan serve
```

Akses di: `http://localhost:8000/login`

## Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Siswa | ahmad_rijal | siswa123 |
| Wali Kelas | budi_santoso | guru123 |
| Kesiswaan | kesiswaan | kesiswaan123 |

## Fitur Keamanan

✅ RBAC middleware di backend (bukan hanya UI)
✅ File upload validation (tipe & ukuran)
✅ Siswa hanya akses pengaduan miliknya
✅ Wali kelas hanya akses siswa rombelnya
✅ Kesiswaan hanya akses yang sudah disetujui
✅ Audit logging untuk semua aktivitas penting
✅ Token-based authentication (Sanctum)

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── PengaduanController.php
│   │   ├── ChatController.php
│   │   ├── LaporanController.php
│   │   ├── UserController.php
│   │   ├── GuruController.php
│   │   ├── SiswaController.php
│   │   └── MasterDataController.php
│   └── Middleware/
│       ├── CheckRole.php
│       └── CheckPermission.php
├── Models/
│   ├── User.php
│   ├── Role.php
│   ├── Permission.php
│   ├── Jurusan.php
│   ├── Kelas.php
│   ├── Rombel.php
│   ├── Guru.php
│   ├── Siswa.php
│   ├── Pengaduan.php
│   ├── PengaduanBukti.php
│   ├── PengaduanChat.php
│   └── AuditLog.php
└── Services/
    ├── AuditLogService.php
    └── FileUploadService.php

database/
├── migrations/
│   ├── 2024_01_01_000001_create_roles_and_permissions_table.php
│   └── 2024_01_02_000000_create_school_structure_and_pengaduan_tables.php
└── seeders/
    ├── RoleAndPermissionSeeder.php
    └── SchoolDataSeeder.php

resources/views/
├── login.blade.php
└── dashboard.blade.php

routes/
├── api.php
└── web.php
```

## Pengembangan Lebih Lanjut

Fitur yang bisa ditambahkan:
- [ ] Notifikasi real-time via WebSocket
- [ ] Export laporan ke PDF/Excel
- [ ] Multi-file attachment di chat
- [ ] Email notifications
- [ ] QR code untuk pengaduan
- [ ] Mobile app (React Native)
- [ ] Advanced analytics & insights
- [ ] Integration dengan SIS sekolah

## Support & License

MIT License - Silakan modifikasi sesuai kebutuhan sekolah Anda.
