# RANGKUMAN STRUKTUR PROJECT SIAK2

## 📋 Overview

Project ini adalah aplikasi **CodeIgniter 4** untuk manajemen SIAK (Sistem Informasi Administrasi Kepegawaian). Aplikasi ini menangani data pegawai, surat tugas, surat cuti, dan presensi dengan fitur autentikasi berbasis API dan web.

---

## 🏗️ ARSITEKTUR PROJECT

### Framework & Tools

- **Framework**: CodeIgniter 4
- **Database**: SQL (dengan model yang sudah ada)
- **API Format**: JSON (RESTful)
- **Authentication**: Token-based API + Session-based Web

---

## 📁 STRUKTUR FOLDER & PENJELASAN

### `/app/Controllers` - Semua Controller Aplikasi

Fungsi: Menangani logika bisnis dan routing request

#### 1. **Auth.php** (API Controller)

- Endpoint API login (`POST /api/login`)
- Generate token untuk mobile/external app
- Validasi username, password, IMEI
- Return: id_user, username, api_token

#### 2. **Users.php** (Web Controller)

- Login form untuk web (`GET /login`)
- Proses login web (`POST /login`)
- Logout (`GET /logout`)

#### 3. **Beranda.php** (Home/Dashboard)

- Halaman utama aplikasi (`GET /`)
- Perlu filter auth

#### 4. **AppsMasterPegawai.php** (Master Data Pegawai)

- `GET /apps-master-pegawai` - List pegawai
- `POST /apps-master-pegawai/nonaktifkan` - Nonaktifkan pegawai
- `POST /apps-master-pegawai/aktifkan` - Aktifkan pegawai
- `GET /apps-master-pegawai/export` - Export data

#### 5. **LogSuratTugas.php** (Surat Tugas)

- `GET /log-surat-tugas` - List surat tugas
- `POST /log-surat-tugas/store` - Tambah surat tugas
- `POST /log-surat-tugas/update/:id` - Update surat tugas
- `DELETE /log-surat-tugas/delete/:id` - Hapus surat tugas
- `GET /log-surat-tugas/search` - Search surat tugas
- `GET /log-surat-tugas/export` - Export data

#### 6. **LogSuratCuti.php** (Surat Cuti)

- `GET /log-surat-cuti` - List surat cuti
- `POST /log-surat-cuti/store` - Tambah surat cuti
- `POST /log-surat-cuti/update` - Update surat cuti
- `DELETE /log-surat-cuti/delete/:id` - Hapus surat cuti
- `GET /log-surat-cuti/search` - Search surat cuti
- `GET /log-surat-cuti/get-sisa-cuti` - Ambil sisa cuti
- `GET /log-surat-cuti/export` - Export data

#### 7. **LogPpk.php** (Pejabat Pembuat Komitmen)

- `GET /log-ppk` - List PPK
- `POST /log-ppk/store` - Tambah PPK
- `POST /log-ppk/update` - Update PPK
- `DELETE /log-ppk/delete/:id` - Hapus PPK
- `GET /log-ppk/search` - Search PPK
- `GET /log-ppk/export` - Export data

#### 8. **PresensiPegawai.php** (Attendance)

- `GET /presensi-pegawai` - List presensi
- `GET /presensi-pegawai/search` - Search presensi

#### 9. **BaseController.php** (Parent Controller)

- Class dasar untuk semua controller
- Tempat share helper dan utility
- Belum ada property khusus yang diinisialisasi

---

## 🗄️ `/app/Models` - Database Models

| Model                         | Tabel                     | Fungsi                                               |
| ----------------------------- | ------------------------- | ---------------------------------------------------- |
| **UserModel**                 | `users`                   | Manajemen user, autentikasi, join dengan roles       |
| **MasterPegawaiModel**        | `master_pegawai`          | Data pegawai utama                                   |
| **MasterPegawaiDukModel**     | `master_pegawai_duk`      | Data tambahan pegawai (duk = data unik kepegawaian?) |
| **SuratTugasModel**           | `surat_tugas`             | Data surat tugas                                     |
| **LogSuratTugasPegawaiModel** | `log_surat_tugas_pegawai` | Log/history surat tugas per pegawai                  |
| **SuratCutiModel**            | `surat_cuti`              | Data surat cuti                                      |
| **JenisCutiModel**            | `jenis_cuti`              | Tipe-tipe cuti (tahunan, khusus, dll)                |
| **PpkModel**                  | `ppk`                     | Pejabat Pembuat Komitmen                             |
| **PresensiPegawaiModel**      | `presensi_pegawai`        | Data presensi/attendance                             |

### Fitur Umum UserModel:

```php
- getUsersWithRole()         // Ambil user + nama role (JOIN)
- getUserById($id_user)      // Ambil user by ID
- getUserByUsername($username)  // Ambil user by username (untuk login)
- getUserByToken($token)     // Ambil user by API token (untuk validasi API)
```

---

## 🎨 `/app/Views` - Template Frontend

| File                        | Fungsi                                  |
| --------------------------- | --------------------------------------- |
| **beranda.php**             | Dashboard utama                         |
| **apps-master-pegawai.php** | View master pegawai                     |
| **apps-log-surattugas.php** | View surat tugas                        |
| **log-surat-cuti.php**      | View surat cuti                         |
| **log-ppk.php**             | View PPK                                |
| **presensi-pegawai.php**    | View presensi                           |
| **auth/**                   | Folder untuk halaman login/register     |
| **errors/**                 | Halaman error                           |
| **partials/**               | Komponen reusable (navbar, footer, dll) |
| **welcome_message.php**     | Welcome page default                    |

---

## 🔐 `/app/Filters` - Middleware/Filter

### **Auth.php**

- Filter untuk validasi autentikasi
- Melindungi route dengan `['filter' => 'auth']`
- Redirect ke login jika tidak terautentikasi

---

## ⚙️ `/app/Config` - Konfigurasi Aplikasi

| File               | Fungsi                        |
| ------------------ | ----------------------------- |
| **Routes.php**     | Definisi semua route aplikasi |
| **Database.php**   | Konfigurasi database          |
| **App.php**        | Base URL, timezone, dll       |
| **Services.php**   | Dependency injection          |
| **Validation.php** | Rule validasi                 |
| **Session.php**    | Konfigurasi session           |
| **Security.php**   | CSRF, dll                     |
| **Cache.php**      | Konfigurasi cache             |

---

## 🔗 ALUR APLIKASI (User Flow)

### 1. **Login (API)**

```
POST /api/login
Input: username, password, imei
↓
UserModel::getUserByUsername()
↓
Validasi password (bcrypt)
↓
Generate random token 64 karakter
↓
Return: id_user, username, api_token
```

### 2. **Login (Web)**

```
GET /login → Users::index (tampil form)
POST /login → Users::loginProcess (proses login)
↓
Validasi & create session
↓
Redirect ke beranda
```

### 3. **Akses Resource (Protected)**

```
GET /apps-master-pegawai
↓
[Filter Auth] Check session
↓
AppsMasterPegawai::index()
↓
MasterPegawaiModel::findAll()
↓
Render apps-master-pegawai.php
```

---

## 📊 DATABASE SCHEMA OVERVIEW

### Tabel Utama:

- **users** - Akun login (id_user, username, password, api_token, id_role, imei)
- **roles** - Role/permission (id_role, nama_role)
- **master_pegawai** - Data pegawai utama
- **surat_tugas** - Dokumen surat tugas
- **surat_cuti** - Dokumen surat cuti
- **jenis_cuti** - Master jenis cuti
- **ppk** - Pejabat pembuat komitmen
- **presensi_pegawai** - Log presensi harian
- **log_surat_tugas_pegawai** - History surat tugas per pegawai

---

## 🚀 FITUR UTAMA APLIKASI

1. **Manajemen User & Autentikasi**

   - Login web (session-based)
   - API login (token-based)
   - Role-based access control

2. **Master Data Pegawai**

   - View, aktifkan/nonaktifkan pegawai
   - Export data

3. **Manajemen Surat**

   - Surat Tugas: CRUD + search + export
   - Surat Cuti: CRUD + search + export + tracking sisa cuti
   - PPK: CRUD + search + export

4. **Presensi**

   - View presensi pegawai
   - Search presensi

5. **Data Export**
   - Export ke format yang didukung (kemungkinan Excel/CSV)

---

## 📱 API ENDPOINTS SUMMARY

```
POST   /api/login                           - Login API
GET    /                                    - Dashboard (auth)
GET    /apps-master-pegawai                 - List pegawai (auth)
POST   /apps-master-pegawai/nonaktifkan     - Nonaktifkan pegawai (auth)
POST   /apps-master-pegawai/aktifkan        - Aktifkan pegawai (auth)
GET    /log-surat-tugas                     - List surat tugas (auth)
POST   /log-surat-tugas/store               - Tambah surat tugas (auth)
GET    /log-surat-cuti                      - List surat cuti (auth)
POST   /log-surat-cuti/store                - Tambah surat cuti (auth)
GET    /log-ppk                             - List PPK (auth)
POST   /log-ppk/store                       - Tambah PPK (auth)
GET    /presensi-pegawai                    - List presensi (auth)
GET    /login                               - Login form
POST   /login                               - Login process
GET    /logout                              - Logout
```

---

## 📝 CATATAN PENTING

1. **Security**

   - Password menggunakan bcrypt hashing
   - API token random 64 karakter
   - IMEI validation untuk API
   - Auth filter untuk protect routes

2. **Data Relationship**

   - Users → Roles (left join untuk ambil nama_role)
   - Users → Master Pegawai (via id_peg)
   - Surat Tugas → Pegawai
   - Surat Cuti → Pegawai + Jenis Cuti
   - Presensi → Pegawai

3. **Export Feature**

   - Tersedia untuk pegawai, surat tugas, surat cuti, PPK, presensi
   - Format belum jelas (bisa Excel, CSV, PDF)

4. **Search Feature**
   - Ada di surat tugas, surat cuti, PPK, presensi
   - Implementasi belum terlihat di summary

---

## 🔄 WORKFLOW MIGRASI DATA (Prediksi)

```
Login → Dashboard →
  ├─ Master Pegawai (view, manage)
  ├─ Surat Tugas (create, track, export)
  ├─ Surat Cuti (create, track sisa, export)
  ├─ PPK (manage)
  └─ Presensi (view/report)
```

---

**Last Updated**: 01 December 2025
**Project Type**: CodeIgniter 4 (SIAK2 - Employee Management System)
