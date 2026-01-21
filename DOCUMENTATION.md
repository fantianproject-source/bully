# Pengaduan Bully Sekolah - Complete Documentation

## 📋 Overview

**Pengaduan Bully Sekolah** adalah aplikasi web platform pelaporan kasus bullying di sekolah yang dirancang untuk memudahkan siswa, guru, dan pihak kesiswaan dalam mengelola pengaduan dengan sistem workflow yang jelas dan terintegrasi.

## 🎯 Fitur Utama

### 1. **Sistem Role-Based Access Control (RBAC)**
   - **Admin**: Akses penuh ke semua fitur dan data
   - **Siswa**: Dapat membuat pengaduan dan melihat status
   - **Guru/Wali Kelas**: Approve pengaduan dari siswa rombel mereka
   - **Kesiswaan/BK**: Menangani pengaduan yang sudah disetujui dan memberikan feedback

### 2. **Workflow Pengaduan**
```
Siswa Submit → Guru Approve → Kesiswaan Handle → Selesai
   menunggu   → disetujui_walikelas → ditindak_kesiswaan → selesai
```

### 3. **Tipe Pengaduan**
- Bullying (Perundungan)
- Kekerasan Fisik
- Pelecehan
- Pengucilan
- Lainnya

### 4. **Fitur Chat/Respons**
- Guru dapat memberikan catatan persetujuan/penolakan
- Kesiswaan dapat memberikan feedback kepada siswa pengadu
- Komunikasi terdokumentasi per pengaduan

### 5. **Upload Bukti**
- Siswa dapat upload foto, video, atau dokumen sebagai bukti
- Tipe file: JPEG, PNG, JPG, PDF, DOC, DOCX, XLS, XLSX (max 10MB)

### 6. **Laporan & Analytics**
- Laporan bulanan (bulan ini vs bulan lalu)
- Audit log untuk tracking semua aktivitas
- Statistik pengaduan per tipe

### 7. **Keamanan**
- Authentication dengan session-based login
- Authorization dengan permission-based system
- Audit logging untuk semua perubahan data

---

## 🗄️ Database Schema

### **Tables Overview**

#### 1. **users** (User System)
```sql
- id (PK)
- name, email, username (unique), password (hashed)
- role_id (FK → roles)
- status (active/inactive/suspended)
- timestamps
```

#### 2. **roles** (Role Management)
```sql
- id (PK)
- name (unique): admin, siswa, guru, kesiswaan
- display_name, description
- timestamps
```

#### 3. **permissions** (Permission Management)
```sql
- id (PK)
- name (unique)
- display_name, description
- timestamps
```

#### 4. **role_permission** (Junction Table)
```sql
- role_id (FK → roles)
- permission_id (FK → permissions)
- PRIMARY KEY (role_id, permission_id)
```

#### 5. **schools** (School Data)
```sql
- id (PK)
- name, npsn (unique), address, phone, email, principal
- timestamps
```

#### 6. **jurusans** (Study Programs)
```sql
- id (PK)
- school_id (FK → schools)
- name (e.g., IPA, IPS)
- timestamps
```

#### 7. **kelas** (Grade Level)
```sql
- id (PK)
- jurusan_id (FK → jurusans)
- name (e.g., 10, 11, 12)
- timestamps
```

#### 8. **rombels** (Class Section)
```sql
- id (PK)
- kelas_id (FK → kelas)
- guru_id (FK → users, Wali Kelas)
- name (e.g., 10-A, 10-B)
- timestamps
```

#### 9. **gurus** (Teacher Profile)
```sql
- id (PK)
- user_id (FK → users)
- nip (unique)
- bidang (subject)
- timestamps
```

#### 10. **siswas** (Student Profile)
```sql
- id (PK)
- user_id (FK → users)
- rombel_id (FK → rombels)
- nis (unique)
- full_name, birth_date
- timestamps
```

#### 11. **pengaduans** (Main Complaint Table)
```sql
- id (PK)
- user_id (FK → users, pengadu/siswa)
- target_user_id (FK → users, siswa yang diadukan, nullable)
- title, description (longText)
- type (enum: bullying, kekerasan, pelecehan, pengucilan, lainnya)
- status (enum: menunggu, disetujui_walikelas, ditindak_kesiswaan, selesai)
- approved_by (FK → users, guru/wali kelas)
- approved_at (datetime, nullable)
- approval_notes (text, nullable)
- handled_by (FK → users, kesiswaan)
- handled_at (datetime, nullable)
- timestamps
```

#### 12. **pengaduan_bukties** (Evidence/Attachment)
```sql
- id (PK)
- pengaduan_id (FK → pengaduans)
- file_path, file_type, original_filename
- timestamps
```

#### 13. **pengaduan_responses** (Chat/Feedback)
```sql
- id (PK)
- pengaduan_id (FK → pengaduans)
- user_id (FK → users, responder)
- message (longText)
- timestamps
```

#### 14. **audit_logs** (Activity Tracking)
```sql
- id (PK)
- user_id (FK → users, nullable)
- action (created, updated, deleted, approved, handled, etc)
- model_type, model_id (polymorphic reference)
- old_values, new_values (JSON)
- ip_address, user_agent
- timestamps
```

---

## 🔐 Permission Structure

### **Pengaduan Permissions**
- `create_pengaduan` - Buat pengaduan baru
- `view_own_pengaduan` - Lihat pengaduan milik sendiri
- `view_all_pengaduan` - Lihat semua pengaduan
- `approve_pengaduan` - Setujui pengaduan (Guru)
- `reject_pengaduan` - Tolak pengaduan
- `handle_pengaduan` - Tangani pengaduan (Kesiswaan)

### **Chat Permissions**
- `view_chat` - Lihat chat pengaduan
- `send_chat` - Kirim chat/respons

### **Master Data Permissions**
- `manage_users` - Kelola user
- `manage_guru` - Kelola guru
- `manage_siswa` - Kelola siswa
- `manage_kelas` - Kelola kelas
- `manage_rombel` - Kelola rombel
- `manage_jurusan` - Kelola jurusan

### **Report Permissions**
- `view_laporan` - Lihat laporan bulanan
- `view_audit_log` - Lihat audit log

### **Role-Permission Mapping**

| Permission | Admin | Siswa | Guru | Kesiswaan |
|-----------|-------|-------|------|-----------|
| create_pengaduan | ✅ | ✅ | - | - |
| view_own_pengaduan | ✅ | ✅ | - | - |
| view_all_pengaduan | ✅ | - | ✅ | ✅ |
| approve_pengaduan | ✅ | - | ✅ | - |
| handle_pengaduan | ✅ | - | - | ✅ |
| view_chat | ✅ | ✅ | ✅ | ✅ |
| send_chat | ✅ | ✅ | ✅ | ✅ |
| manage_* | ✅ | - | - | - |
| view_laporan | ✅ | - | - | ✅ |
| view_audit_log | ✅ | - | - | - |

---

## 🔌 API Endpoints

### **Authentication**
```
POST   /api/login              - Login user
POST   /api/logout             - Logout user
GET    /api/me                 - Get current user
POST   /api/refresh            - Refresh token
```

### **Dashboard**
```
GET    /api/dashboard          - Get dashboard data (role-specific)
```

### **Pengaduan Management**
```
POST   /api/pengaduan                    - Create pengaduan (Siswa)
GET    /api/pengaduan/siswa              - List pengaduan siswa
GET    /api/pengaduan/guru               - List pengaduan untuk guru
GET    /api/pengaduan/kesiswaan          - List pengaduan untuk kesiswaan
GET    /api/pengaduan/admin              - List semua pengaduan (Admin)
GET    /api/pengaduan/{id}               - Get detail pengaduan
POST   /api/pengaduan/{id}/approve       - Approve pengaduan (Guru)
POST   /api/pengaduan/{id}/reject        - Reject pengaduan (Guru)
POST   /api/pengaduan/{id}/handle        - Handle pengaduan (Kesiswaan)
POST   /api/pengaduan/{id}/complete      - Mark as complete (Kesiswaan)
```

### **Chat/Responses**
```
GET    /api/pengaduan/{id}/responses     - Get responses/chat
POST   /api/pengaduan/{id}/responses     - Add response/chat
```

### **Reports**
```
GET    /api/laporan/bulanan              - Monthly report
GET    /api/laporan/audit-log            - Audit log
```

### **Master Data (Admin)**
```
GET    /api/admin/user                   - List users
POST   /api/admin/user                   - Create user
PUT    /api/admin/user/{id}              - Update user
DELETE /api/admin/user/{id}              - Delete user

GET    /api/admin/guru                   - List guru
POST   /api/admin/guru                   - Create guru
PUT    /api/admin/guru/{id}              - Update guru
DELETE /api/admin/guru/{id}              - Delete guru

GET    /api/admin/siswa                  - List siswa
POST   /api/admin/siswa                  - Create siswa
PUT    /api/admin/siswa/{id}             - Update siswa
DELETE /api/admin/siswa/{id}             - Delete siswa

GET    /api/admin/master/jurusan         - List jurusan
POST   /api/admin/master/jurusan         - Create jurusan
PUT    /api/admin/master/jurusan/{id}    - Update jurusan
DELETE /api/admin/master/jurusan/{id}    - Delete jurusan

GET    /api/admin/master/kelas           - List kelas
GET    /api/admin/master/rombel          - List rombel
```

---

## 👥 Demo Accounts

Setelah menjalankan seeder, berikut akun demo yang tersedia:

### **Admin**
```
Email: admin@sman1.local
Username: admin
Password: password
Role: Administrator
```

### **Guru/Wali Kelas**
```
Email: siti@sman1.local
Username: guru1
Password: password
Role: Guru (Wali Kelas 10-A)

Email: bambang@sman1.local
Username: guru2
Password: password
Role: Guru (Wali Kelas 10-B)

Email: ratna@sman1.local
Username: guru3
Password: password
Role: Guru (Wali Kelas 11-A)
```

### **Kesiswaan/BK**
```
Email: kesiswaan@sman1.local
Username: kesiswaan
Password: password
Role: Kesiswaan/BK
```

### **Siswa (10 akun tersedia)**
```
Email: siswa1@sman1.local to siswa10@sman1.local
Username: siswa1 to siswa10
Password: password
Role: Siswa
```

---

## 🚀 Getting Started

### **Installation**

1. **Clone repository & install dependencies**
   ```bash
   cd c:\Users\OMEN\PENGADUAN_BULLY_SEKOLAH
   composer install
   ```

2. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database setup**
   ```bash
   php reset_db.php        # Reset MySQL database
   php artisan migrate     # Run migrations
   php artisan db:seed     # Seed demo data
   ```

4. **Start development server**
   ```bash
   php artisan serve
   ```

5. **Access application**
   - Navigate to: `http://127.0.0.1:8000`
   - Login with any demo account above

### **Key Files Structure**

```
app/
├── Models/
│   ├── User.php              - User model dengan RBAC
│   ├── Role.php              - Role model
│   ├── Permission.php        - Permission model
│   ├── Pengaduan.php         - Main complaint model
│   ├── PengaduanResponse.php - Chat/feedback model
│   ├── School.php, Jurusan.php, Kelas.php, Rombel.php
│   ├── Guru.php, Siswa.php
│   └── AuditLog.php          - Audit logging model
│
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── Api/
│   │   │   ├── DashboardController.php
│   │   │   ├── PengaduanController.php
│   │   │   ├── PengaduanResponseController.php
│   │   │   ├── LaporanController.php
│   │   │   ├── UserController.php
│   │   │   ├── GuruController.php
│   │   │   ├── SiswaController.php
│   │   │   └── MasterDataController.php
│   │
│   └── Middleware/
│       └── Custom RBAC middleware
│
├── Services/
│   ├── AuditLogService.php   - Audit logging service
│   └── FileUploadService.php  - File handling
│
database/
├── migrations/
│   ├── *_create_schools_table.php
│   ├── *_create_jurusans_table.php
│   ├── *_create_kelas_table.php
│   ├── *_create_rombels_table.php
│   ├── *_create_gurus_table.php
│   ├── *_create_siswas_table.php
│   ├── *_create_pengaduans_table.php
│   ├── *_create_pengaduan_bukties_table.php
│   ├── *_create_pengaduan_responses_table.php
│   ├── *_create_audit_logs_table.php
│   ├── *_create_permissions_table.php
│   └── *_create_role_permission_table.php
│
├── seeders/
│   ├── RoleAndPermissionSeeder.php - Setup roles & permissions
│   └── DemoDataSeeder.php          - Demo data
│
routes/
├── web.php     - Web routes (login, dashboard)
└── api.php     - API routes (REST endpoints)

resources/
└── views/
    ├── login.blade.php              - Login page
    ├── register.blade.php           - Registration page
    └── dashboard-new.blade.php      - Main dashboard (all roles)
```

---

## 🔒 Security Features

1. **Password Hashing**: Bcrypt hashing untuk password
2. **Session Management**: Laravel session-based authentication
3. **RBAC (Role-Based Access Control)**: Setiap role memiliki permissions spesifik
4. **Audit Logging**: Semua perubahan data dicatat dengan user, action, timestamp
5. **Authorization**: Check permission sebelum akses resource
6. **IP Logging**: Catat IP address di audit log untuk tracking
7. **Polymorphic Audit**: Fleksibel tracking untuk berbagai model

---

## 📊 Business Logic

### **Pengaduan Creation (Siswa)**
1. Siswa membuat pengaduan baru dengan deskripsi detail
2. Dapat upload bukti (foto, video, dokumen)
3. Status otomatis: `menunggu`
4. Tercatat di audit log

### **Pengaduan Approval (Guru/Wali Kelas)**
1. Guru melihat pengaduan dari siswa rombel mereka
2. Guru dapat:
   - **Approve**: Ubah status ke `disetujui_walikelas`, kesiswaan bisa lihat
   - **Reject**: Pengaduan ditolak (opsional: ubah status ke `rejected`)
3. Dapat memberikan approval_notes
4. Tercatat di audit log siapa yang approve

### **Pengaduan Handling (Kesiswaan/BK)**
1. Kesiswaan melihat pengaduan yang sudah disetujui guru
2. Memberikan feedback via chat/responses
3. Ubah status ke `ditindak_kesiswaan`
4. Dapat menandai selesai → status `selesai`
5. Semua interaksi tercatat

### **Monthly Report**
1. Kesiswaan & Admin dapat lihat laporan bulanan
2. Perbandingan: bulan ini vs bulan lalu
3. Breakdown per tipe pengaduan
4. Statistik status

### **Audit Logging**
- Setiap CREATE, UPDATE, DELETE tercatat
- Capture old values dan new values
- User who made change
- Timestamp dan IP address
- Admin bisa lihat semua activity

---

## 🛡️ Access Control Rules

### **Siswa**
- ✅ Buat pengaduan baru
- ✅ Lihat pengaduan milik sendiri (sebagai pengadu atau target)
- ✅ Lihat chat/respons pada pengaduan mereka
- ❌ Lihat pengaduan siswa lain (privacy)
- ❌ Approve atau handle pengaduan

### **Guru/Wali Kelas**
- ✅ Lihat pengaduan siswa di rombel mereka
- ✅ Approve/reject pengaduan
- ✅ Lihat chat dengan siswa tentang pengaduan
- ✅ Berikan feedback via chat
- ❌ Lihat siswa di rombel lain
- ❌ Handle pengaduan (itu tugas kesiswaan)

### **Kesiswaan/BK**
- ✅ Lihat semua pengaduan yang sudah disetujui guru
- ✅ Handle pengaduan (memberikan tindakan)
- ✅ Lihat laporan bulanan
- ✅ Chat/feedback kepada pengadu
- ❌ Lihat pengaduan yang belum disetujui guru
- ❌ Approve pengaduan (itu tugas guru)

### **Admin**
- ✅ Akses penuh ke semua fitur
- ✅ Lihat semua pengaduan dalam status apapun
- ✅ Lihat audit log
- ✅ Kelola user, guru, siswa, master data
- ✅ Reset atau modify data apapun

---

## 📈 Future Enhancements

1. **Email Notifications**: Notifikasi email saat pengaduan baru
2. **SMS Alerts**: Alert via SMS untuk kesiswaan
3. **Mobile App**: Aplikasi mobile untuk kemudahan akses
4. **Advanced Analytics**: Dashboard dengan grafik lebih kompleks
5. **Export Reports**: Export laporan ke Excel/PDF
6. **Bulk Import**: Import data guru/siswa dari file
7. **Parent Portal**: Portal untuk orang tua monitor progress
8. **Anonymous Reporting**: Opsi laporan anonim untuk siswa
9. **Escalation System**: Eskalasi otomatis jika pengaduan tidak ditangani
10. **Integration**: Integrasi dengan sistem akademik sekolah

---

## 📞 Support & Contact

Untuk pertanyaan atau laporan bug, silakan hubungi tim development.

---

## 📄 License

Pengaduan Bully Sekolah © 2026. All rights reserved.

---

**Last Updated**: 22 Januari 2026
**Version**: 1.0.0
**Status**: Production Ready
