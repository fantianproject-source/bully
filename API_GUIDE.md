# API Usage Guide - Pengaduan Bully Sekolah

## 📚 Complete API Documentation

### Base URL
```
http://127.0.0.1:8000/api
```

### Authentication
All endpoints (except /login) require Bearer token in header:
```
Authorization: Bearer {token}
```

---

## 🔐 Authentication Endpoints

### Login
**POST** `/api/login`

Request:
```json
{
  "username": "siswa1",
  "password": "password"
}
```

Response:
```json
{
  "user": {
    "id": 1,
    "name": "Budi Santoso",
    "email": "siswa1@sman1.local",
    "role": "siswa"
  },
  "token": "1|abcdefghijklmnopqrstuvwxyz..."
}
```

### Logout
**POST** `/api/logout`

Response:
```json
{
  "message": "Logged out successfully"
}
```

### Get Current User
**GET** `/api/me`

Response:
```json
{
  "id": 1,
  "name": "Budi Santoso",
  "email": "siswa1@sman1.local",
  "username": "siswa1",
  "role": {
    "id": 2,
    "name": "siswa",
    "display_name": "Siswa"
  },
  "status": "active"
}
```

---

## 📊 Dashboard Endpoint

### Get Dashboard Data (Role-Specific)
**GET** `/api/dashboard`

Response varies by role:

**Siswa Dashboard:**
```json
{
  "stats": {
    "total": 2,
    "pending": 1,
    "approved": 1,
    "completed": 0
  },
  "recentActivities": [
    {
      "id": 1,
      "title": "Bullying Verbal",
      "description": "Andi menghina saya...",
      "timestamp": "2 hours ago"
    }
  ]
}
```

**Guru Dashboard:**
```json
{
  "stats": {
    "total": 5,
    "pending": 3,
    "approved": 2,
    "completed": 0
  },
  "recentActivities": []
}
```

**Kesiswaan Dashboard:**
```json
{
  "stats": {
    "total": 10,
    "pending": 3,
    "approved": 4,
    "completed": 3
  }
}
```

**Admin Dashboard:**
```json
{
  "stats": {
    "total": 10,
    "pending": 3,
    "approved": 4,
    "completed": 3
  },
  "recentActivities": [
    {
      "id": 1,
      "title": "created Pengaduan",
      "description": "User: Budi Santoso",
      "timestamp": "1 hour ago"
    }
  ]
}
```

---

## 📝 Pengaduan Management

### Create Pengaduan (Siswa)
**POST** `/api/pengaduan`

Request:
```json
{
  "title": "Bullying Verbal oleh Teman",
  "type": "bullying",
  "description": "Andi sering menghina saya karena prestasi akademik...",
  "target_user_id": 2,
  "files": []
}
```

Response:
```json
{
  "id": 5,
  "user_id": 1,
  "title": "Bullying Verbal oleh Teman",
  "description": "Andi sering menghina saya...",
  "type": "bullying",
  "status": "menunggu",
  "created_at": "2026-01-22T10:30:00Z",
  "updated_at": "2026-01-22T10:30:00Z"
}
```

### Get Pengaduan List (Siswa)
**GET** `/api/pengaduan/siswa`

Response:
```json
{
  "data": [
    {
      "id": 1,
      "title": "Bullying Verbal",
      "description": "Andi sering menghina...",
      "type": "bullying",
      "type_label": "Bullying",
      "status": "menunggu",
      "status_label": "Menunggu Persetujuan",
      "created_at": "2026-01-21T08:00:00Z",
      "responses_count": 0
    }
  ]
}
```

### Get Pengaduan for Guru Approval
**GET** `/api/pengaduan/guru`

Response:
```json
{
  "data": [
    {
      "id": 1,
      "title": "Bullying Verbal",
      "user": {
        "id": 1,
        "name": "Budi Santoso"
      },
      "status": "menunggu",
      "description": "Andi sering menghina...",
      "created_at": "2026-01-21T08:00:00Z"
    }
  ]
}
```

### Get Pengaduan for Kesiswaan Handling
**GET** `/api/pengaduan/kesiswaan`

Response:
```json
{
  "data": [
    {
      "id": 2,
      "title": "Pengucilan dalam Kelompok",
      "status": "disetujui_walikelas",
      "approved_by": {
        "name": "Ibu Siti Nurhaliza"
      },
      "approved_at": "2026-01-21T10:00:00Z"
    }
  ]
}
```

### Get All Pengaduan (Admin)
**GET** `/api/pengaduan/admin`

### Get Pengaduan Detail
**GET** `/api/pengaduan/{id}`

Response:
```json
{
  "id": 1,
  "title": "Bullying Verbal",
  "description": "Full description...",
  "type": "bullying",
  "status": "menunggu",
  "user": {
    "id": 1,
    "name": "Budi Santoso"
  },
  "targetUser": {
    "id": 2,
    "name": "Andi Pratama"
  },
  "bukties": [
    {
      "id": 1,
      "file_path": "/uploads/bukti_1.jpg",
      "original_filename": "bukti_1.jpg"
    }
  ],
  "responses": [
    {
      "id": 1,
      "user": {
        "name": "Ibu Siti Nurhaliza"
      },
      "message": "Pengaduan sudah dikonfirmasi...",
      "created_at": "2026-01-21T10:30:00Z"
    }
  ]
}
```

### Approve Pengaduan (Guru)
**POST** `/api/pengaduan/{id}/approve`

Request:
```json
{
  "approval_notes": "Pengaduan sudah dikonfirmasi dengan siswa yang bersangkutan"
}
```

Response:
```json
{
  "message": "Pengaduan berhasil disetujui",
  "status": "disetujui_walikelas"
}
```

### Reject Pengaduan (Guru)
**POST** `/api/pengaduan/{id}/reject`

Request:
```json
{
  "rejection_reason": "Bukti tidak cukup jelas"
}
```

### Handle Pengaduan (Kesiswaan)
**POST** `/api/pengaduan/{id}/handle`

Request:
```json
{
  "action_description": "Sudah dipanggil dan dinasehati"
}
```

Response:
```json
{
  "message": "Pengaduan berhasil ditandai sebagai ditindak",
  "status": "ditindak_kesiswaan"
}
```

### Mark Pengaduan as Complete (Kesiswaan)
**POST** `/api/pengaduan/{id}/complete`

Response:
```json
{
  "message": "Pengaduan berhasil ditandai sebagai selesai",
  "status": "selesai"
}
```

---

## 💬 Chat/Response Endpoints

### Get Responses/Chat
**GET** `/api/pengaduan/{id}/responses`

Response:
```json
{
  "data": [
    {
      "id": 1,
      "pengaduan_id": 1,
      "user": {
        "id": 3,
        "name": "Ibu Siti Nurhaliza",
        "role": "guru"
      },
      "message": "Terima kasih melaporkan. Sudah saya investigasi.",
      "created_at": "2026-01-21T10:30:00Z"
    }
  ]
}
```

### Send Response/Chat
**POST** `/api/pengaduan/{id}/responses`

Request:
```json
{
  "message": "Kami sudah mengambil tindakan tegas kepada siswa yang bersalah"
}
```

Response:
```json
{
  "id": 2,
  "pengaduan_id": 1,
  "user_id": 5,
  "message": "Kami sudah mengambil tindakan...",
  "created_at": "2026-01-22T10:30:00Z"
}
```

---

## 📊 Report Endpoints

### Get Monthly Report
**GET** `/api/laporan/bulanan`

Response:
```json
{
  "current": {
    "total": 5,
    "bullying": 2,
    "kekerasan": 1,
    "pelecehan": 1,
    "pengucilan": 1,
    "lainnya": 0
  },
  "previous": {
    "total": 3,
    "bullying": 1,
    "kekerasan": 1,
    "pelecehan": 1,
    "pengucilan": 0,
    "lainnya": 0
  },
  "difference": 2,
  "percentage_increase": 66.67
}
```

### Get Audit Log
**GET** `/api/laporan/audit-log`

Query params:
- `page`: 1
- `per_page`: 50
- `action`: (optional) created, updated, approved, handled

Response:
```json
{
  "data": [
    {
      "id": 1,
      "user": {
        "id": 1,
        "name": "Budi Santoso"
      },
      "action": "created",
      "model_type": "Pengaduan",
      "model_id": 1,
      "old_values": null,
      "new_values": {
        "title": "Bullying Verbal",
        "status": "menunggu"
      },
      "ip_address": "127.0.0.1",
      "created_at": "2026-01-21T08:00:00Z"
    }
  ],
  "pagination": {
    "total": 100,
    "per_page": 50,
    "current_page": 1,
    "last_page": 2
  }
}
```

---

## 👥 User Management (Admin)

### Get All Users
**GET** `/api/admin/user`

Query params:
- `role`: (optional) siswa, guru, kesiswaan, admin
- `status`: (optional) active, inactive, suspended

Response:
```json
{
  "data": [
    {
      "id": 1,
      "name": "Budi Santoso",
      "email": "siswa1@sman1.local",
      "username": "siswa1",
      "role": {
        "name": "siswa",
        "display_name": "Siswa"
      },
      "status": "active",
      "created_at": "2026-01-20T00:00:00Z"
    }
  ]
}
```

### Create User
**POST** `/api/admin/user`

Request:
```json
{
  "name": "Siswa Baru",
  "email": "siswabaru@sman1.local",
  "username": "siswa_baru",
  "password": "password123",
  "role_id": 2,
  "status": "active"
}
```

### Update User
**PUT** `/api/admin/user/{id}`

Request:
```json
{
  "name": "Nama Baru",
  "status": "inactive"
}
```

### Delete User
**DELETE** `/api/admin/user/{id}`

---

## 👨‍🏫 Guru Management (Admin)

### Get All Guru
**GET** `/api/admin/guru`

Response:
```json
{
  "data": [
    {
      "id": 1,
      "user": {
        "id": 3,
        "name": "Ibu Siti Nurhaliza"
      },
      "nip": "1960512199101001",
      "bidang": "Biologi",
      "rombel": {
        "name": "10-A"
      }
    }
  ]
}
```

### Create Guru
**POST** `/api/admin/guru`

Request:
```json
{
  "user_id": 50,
  "nip": "1975041200101010",
  "bidang": "Kimia"
}
```

---

## 👨‍🎓 Siswa Management (Admin)

### Get All Siswa
**GET** `/api/admin/siswa`

Query params:
- `rombel_id`: (optional)
- `search`: (optional) search by name/nis

Response:
```json
{
  "data": [
    {
      "id": 1,
      "user": {
        "id": 11,
        "name": "Andi Pratama"
      },
      "nis": "2024001",
      "full_name": "Andi Pratama",
      "birth_date": "2008-05-15",
      "rombel": {
        "name": "10-A"
      }
    }
  ]
}
```

---

## 📚 Master Data (Admin)

### Get Jurusans
**GET** `/api/admin/master/jurusan`

### Create Jurusan
**POST** `/api/admin/master/jurusan`

Request:
```json
{
  "school_id": 1,
  "name": "IPA"
}
```

### Update Jurusan
**PUT** `/api/admin/master/jurusan/{id}`

### Delete Jurusan
**DELETE** `/api/admin/master/jurusan/{id}`

### Get Kelas
**GET** `/api/admin/master/kelas`

### Get Rombel
**GET** `/api/admin/master/rombel`

---

## ⚠️ Error Responses

### Unauthorized (401)
```json
{
  "message": "Unauthenticated"
}
```

### Forbidden (403)
```json
{
  "message": "You don't have permission to perform this action"
}
```

### Not Found (404)
```json
{
  "message": "Resource not found"
}
```

### Validation Error (422)
```json
{
  "message": "The given data was invalid",
  "errors": {
    "title": ["The title field is required"],
    "description": ["The description must be at least 10 characters"]
  }
}
```

### Server Error (500)
```json
{
  "message": "Internal server error"
}
```

---

## 🔄 Common Request/Response Patterns

### List Endpoint Pattern
```
GET /api/resource
Query: ?page=1&per_page=20&sort=-created_at&search=keyword

Response:
{
  "data": [...],
  "pagination": {
    "total": 100,
    "per_page": 20,
    "current_page": 1,
    "last_page": 5
  }
}
```

### Create/Update Pattern
```
POST/PUT /api/resource
Request: {...data...}
Response: {
  "message": "Resource created/updated successfully",
  "data": {...created/updated resource...}
}
```

### Delete Pattern
```
DELETE /api/resource/{id}
Response: {
  "message": "Resource deleted successfully"
}
```

---

## 📌 Rate Limiting
Currently no rate limiting. Future implementation recommended.

---

## 🔐 CORS & Headers

### Required Headers
```
Content-Type: application/json
Authorization: Bearer {token}
Accept: application/json
```

### CORS
Configured for localhost development. Update in `config/cors.php` for production.

---

## 📝 Pagination

All list endpoints support:
- `page`: Page number (default: 1)
- `per_page`: Results per page (default: 20, max: 100)
- `sort`: Sort field with +/- prefix (e.g., `-created_at`)

---

## ✨ Tips for Testing

1. **Use Postman or similar tool**
2. **Login first** to get token
3. **Use token in Authorization header**
4. **Check different roles** for different access levels
5. **Review audit logs** to see changes tracked

---

**API Version**: 1.0.0
**Last Updated**: 22 Januari 2026
