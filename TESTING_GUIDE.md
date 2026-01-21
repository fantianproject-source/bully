# Panduan Setup & Testing Aplikasi Pengaduan Bullying Sekolah

## Quick Start

### 1. Setup Database

```bash
# Copy .env.example ke .env
cp .env.example .env

# Set database credentials di .env
# DB_CONNECTION=mysql
# DB_DATABASE=pengaduan_bullying
# DB_USERNAME=root
# DB_PASSWORD=

# Generate app key
php artisan key:generate

# Jalankan migrations dan seeder
php artisan migrate:fresh --seed
```

### 2. Install Dependencies

```bash
composer install
npm install
npm run build
```

### 3. Start Server

```bash
php artisan serve
```

Akses: `http://localhost:8000`

---

## Testing Dengan Akun Demo

### Login & Navigation Test

#### 1. **Admin Account**
- **Username/Email:** `admin`
- **Password:** `admin123`
- **Akses:** 
  - Dashboard dengan statistik
  - Kelola semua user
  - Kelola guru & siswa
  - Master data (jurusan, kelas, rombel)
  - Laporan statistik
  - Audit log

#### 2. **Siswa Account**
- **Username/Email:** `ahmad_rijal`
- **Password:** `siswa123`
- **Akses:**
  - Buat pengaduan baru
  - Lihat daftar pengaduannya
  - Chat dengan kesiswaan (setelah disetujui)

#### 3. **Wali Kelas (Guru)**
- **Username/Email:** `budi_santoso`
- **Password:** `guru123`
- **Akses:**
  - Lihat pengaduan dari siswa di kelasnya (X TKJ A)
  - Approve/Reject pengaduan
  - Chat untuk klarifikasi

#### 4. **Kesiswaan/BK**
- **Username/Email:** `kesiswaan`
- **Password:** `kesiswaan123`
- **Akses:**
  - Lihat pengaduan yang sudah disetujui
  - Kirim tanggapan/chat
  - Update status (ditindak → selesai)
  - Lihat laporan statistik

---

## Test Scenario

### Scenario 1: Membuat & Approve Pengaduan

1. **Login sebagai Siswa** (ahmad_rijal)
   - Klik "Buat Pengaduan"
   - Isi form:
     - Judul: "Bullying verbal di kantin"
     - Kategori: "Verbal"
     - Kronologi: "Penjelasan detail kejadian"
     - Tanggal: Hari ini
     - Terlapor: "Nama teman"
   - Upload bukti (opsional)
   - Submit

2. **Login sebagai Wali Kelas** (budi_santoso)
   - Klik "Persetujuan Pengaduan"
   - Lihat pengaduan dari siswa kelasnya
   - Klik "Lihat Detail"
   - Klik "Setujui" atau "Tolak"

3. **Login sebagai Kesiswaan**
   - Klik "Pengaduan Masuk"
   - Lihat pengaduan yang sudah disetujui
   - Klik "Lihat Detail"
   - Kirim tanggapan via chat
   - Update status menjadi "Ditindak" → "Selesai"

4. **Login kembali sebagai Siswa**
   - Lihat pengaduan sudah ada tanggapan
   - Chat dengan kesiswaan

### Scenario 2: Laporan & Audit

1. **Login sebagai Admin**
   - Klik "Statistik"
   - Lihat breakdown pengaduan per status & kategori
   - Filter per bulan/tahun

2. **Admin → Audit Log**
   - Lihat semua aktivitas yang tercatat
   - Filter per role/action

---

## API Testing dengan cURL

### 1. Login

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

**Response:**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Administrator",
    "role": "admin"
  },
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### 2. Get Current User

```bash
TOKEN="<token dari login response>"

curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

### 3. Buat Pengaduan

```bash
TOKEN="<token siswa>"

curl -X POST http://localhost:8000/api/pengaduan \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "judul": "Bullying di kantin",
    "kategori": "verbal",
    "kronologi": "Saya dipukul di kantin...",
    "lokasi": "Kantin sekolah",
    "tanggal_kejadian": "2024-01-15",
    "terlapor": "Budi Santoso",
    "is_anonim": false
  }'
```

### 4. Lihat Pengaduan Siswa

```bash
TOKEN="<token siswa>"

curl -X GET http://localhost:8000/api/pengaduan/siswa \
  -H "Authorization: Bearer $TOKEN"
```

### 5. Approve Pengaduan (Wali Kelas)

```bash
TOKEN="<token guru>"
PENGADUAN_ID=1

curl -X POST http://localhost:8000/api/pengaduan/$PENGADUAN_ID/approve \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"catatan":"Disetujui untuk ditindak lanjuti"}'
```

### 6. Kirim Chat

```bash
TOKEN="<token>"
PENGADUAN_ID=1

curl -X POST http://localhost:8000/api/pengaduan/$PENGADUAN_ID/chat \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"message":"Kami akan melakukan investigasi lebih lanjut"}'
```

### 7. Get Laporan Bulanan

```bash
TOKEN="<token admin/kesiswaan>"

curl -X GET 'http://localhost:8000/api/laporan/bulanan?bulan=1&tahun=2024' \
  -H "Authorization: Bearer $TOKEN"
```

### 8. Get Audit Log

```bash
TOKEN="<token admin>"

curl -X GET http://localhost:8000/api/laporan/audit-log \
  -H "Authorization: Bearer $TOKEN"
```

---

## File Upload Test

### Upload dengan cURL

```bash
TOKEN="<token siswa>"

curl -X POST http://localhost:8000/api/pengaduan \
  -H "Authorization: Bearer $TOKEN" \
  -F "judul=Test Pengaduan" \
  -F "kategori=fisik" \
  -F "kronologi=Test kronologi" \
  -F "tanggal_kejadian=2024-01-15" \
  -F "bukti[]=@/path/to/image.jpg"
```

---

## Database Queries untuk Debugging

### Cek Pengaduan Terakhir

```sql
SELECT p.*, s.nama_lengkap, r.nama AS rombel
FROM pengaduans p
JOIN siswas s ON p.siswa_id = s.id
JOIN rombels r ON s.rombel_id = r.id
ORDER BY p.created_at DESC LIMIT 5;
```

### Cek Chat per Pengaduan

```sql
SELECT pc.*, u.name, u.role_id
FROM pengaduan_chats pc
JOIN users u ON pc.sender_id = u.id
WHERE pc.pengaduan_id = 1
ORDER BY pc.created_at;
```

### Cek Audit Log

```sql
SELECT * FROM audit_logs
ORDER BY created_at DESC LIMIT 20;
```

### Cek Permissions per Role

```sql
SELECT r.name, GROUP_CONCAT(p.name) as permissions
FROM roles r
LEFT JOIN role_permission rp ON r.id = rp.role_id
LEFT JOIN permissions p ON rp.permission_id = p.id
GROUP BY r.id;
```

---

## Troubleshooting

### 1. "Unauthorized" saat akses API

**Solusi:**
- Pastikan token sudah dikirim di header: `Authorization: Bearer <token>`
- Token mungkin sudah expired, lakukan login ulang

### 2. "Forbidden" pada endpoint tertentu

**Solusi:**
- Periksa role user apakah sudah sesuai
- Admin harus akses endpoint `/api/admin/*`
- Guru hanya bisa access `/api/pengaduan/guru`

### 3. File upload gagal

**Solusi:**
- Cek ukuran file (max 10MB)
- Cek tipe file (jpg, png, pdf, doc, docx, xls, xlsx)
- Pastikan folder `storage/app/public` writable
- Jalankan: `php artisan storage:link`

### 4. Database error saat migrate

**Solusi:**
- Pastikan database sudah dibuat
- Cek credentials di `.env`
- Jalankan: `php artisan migrate:rollback` lalu `migrate` ulang

### 5. "CSRF token mismatch"

**Solusi:**
- Ini untuk form Blade biasa, API endpoints tidak perlu CSRF
- Pastikan headers `Accept: application/json` ada

---

## Performance Tips

1. **Cache master data:**
```php
Cache::remember('roles', 3600, function () {
    return Role::all();
});
```

2. **Eager load relations:**
```php
$pengaduans = Pengaduan::with('siswa', 'bukties', 'chats')->get();
```

3. **Paginate large queries:**
```php
$pengaduans = Pengaduan::paginate(20);
```

4. **Index database columns:**
```sql
ALTER TABLE pengaduans ADD INDEX (status);
ALTER TABLE pengaduans ADD INDEX (siswa_id);
ALTER TABLE siswas ADD INDEX (rombel_id);
```

---

## Next Steps

1. Kustomisasi tampilan sesuai branding sekolah
2. Tambahkan notifikasi email
3. Setup cronjob untuk laporan otomatis
4. Integrasi dengan sistem akademik sekolah
5. Training untuk guru & siswa
6. Monitoring & backup database rutin

Selamat menggunakan aplikasi Pengaduan Bullying Sekolah! 🎓
