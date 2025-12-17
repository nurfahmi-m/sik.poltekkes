# 📋 REKAP PROJECT SIAK - Satu Halaman

## 🎯 Deskripsi Singkat
**SIAK** adalah aplikasi CodeIgniter 4 untuk manajemen data kepegawaian meliputi: Master Pegawai, Surat Tugas, Surat Cuti, Presensi, dan PPK dengan sistem authentication (web + API).

---

## 🏗️ Tech Stack
| Komponen | Teknologi |
|----------|-----------|
| Framework | CodeIgniter 4 |
| Database | SQL (MySQL/MariaDB) |
| Auth | Session (Web) + Token (API) |
| Password | Bcrypt Hash |
| Export | PHPSpreadsheet (Excel/CSV) |

---

## 📁 Struktur Utama

### Controllers (9 files)
- **Auth.php** - API login (generate token)
- **Users.php** - Web login/logout
- **Beranda.php** - Dashboard
- **AppsMasterPegawai.php** - CRUD pegawai
- **LogSuratTugas.php** - CRUD surat tugas
- **LogSuratCuti.php** - CRUD surat cuti
- **LogPpk.php** - CRUD PPK
- **PresensiPegawai.php** - List presensi
- **BaseController.php** - Parent class

### Models (9 files)
- UserModel, MasterPegawaiModel, MasterPegawaiDukModel
- SuratTugasModel, LogSuratTugasPegawaiModel, SuratCutiModel
- JenisCutiModel, PresensiPegawaiModel, PpkModel

### Views
Login, Dashboard, List Masters, Forms, Error pages

---

## 🔑 Fitur Utama (5 Modul)

### 1️⃣ Master Pegawai
- List semua pegawai dengan filter
- Aktif/Nonaktifkan pegawai
- Join dengan pangkat & golongan
- Export data

### 2️⃣ Surat Tugas
- CRUD surat tugas
- Search & filter
- Link dengan pegawai
- Export data

### 3️⃣ Surat Cuti
- CRUD surat cuti
- Hitung sisa cuti
- Track history cuti
- Search & filter
- Export data

### 4️⃣ PPK Management
- CRUD PPK (Pejabat Pembuat Komitmen)
- Search & filter
- Export data

### 5️⃣ Presensi Pegawai
- List presensi harian
- Search & filter
- View attendance records

---

## 🚀 Endpoints Utama

| Method | Endpoint | Fungsi |
|--------|----------|--------|
| GET | `/` | Dashboard |
| GET/POST | `/login` | Login web |
| GET | `/logout` | Logout |
| POST | `/api/login` | API login (token) |
| GET/POST/DELETE | `/apps-master-pegawai*` | Master pegawai CRUD |
| GET/POST/DELETE | `/log-surat-tugas*` | Surat tugas CRUD |
| GET/POST/DELETE | `/log-surat-cuti*` | Surat cuti CRUD |
| GET/POST/DELETE | `/log-ppk*` | PPK CRUD |
| GET | `/presensi-pegawai*` | Presensi list/search |

---

## 🔐 Authentication

**Web Login:**
- Username & Password
- Session-based
- Validasi status user (Aktif/Nonaktif)

**API Login:**
- POST `/api/login` dengan username & password
- Return: id_user, username, api_token (64 char random)
- Token-based authentication

**Security:**
- Bcrypt password hashing
- Auth filter pada semua route (kecuali login)
- User status validation

---

## 📊 Database Tables (11 tables)

**Core:**
- `users` - User accounts & authentication
- `master_pegawai` - Data pegawai utama
- `master_pegawai_duk` - Data detail pegawai

**Transactions:**
- `surat_tugas` - Surat tugas records
- `log_surat_tugas_pegawai` - History surat tugas
- `surat_cuti` - Surat cuti records
- `presensi_pegawai` - Attendance data

**References:**
- `jenis_cuti` - Master jenis cuti
- `roles` - User roles
- `ref_pangkat_gol` - Pangkat & golongan
- `ref_status_peg` - Status pegawai

---

## ✨ Fitur Implementasi

✅ Complete CRUD untuk 5 modul utama  
✅ Dual authentication (Web + API)  
✅ Role-based access control  
✅ Search & filtering functionality  
✅ Export data ke Excel  
✅ Database models dengan query optimization  
✅ Error handling & validation  
✅ Responsive views  
✅ Timestamps (created_at, updated_at)  
✅ Join queries untuk data relasional  

---

## 📦 Dependencies

```
codeigniter4/framework: ^4.0
phpoffice/phpspreadsheet: ^1.30
phpunit/phpunit: ^9.1 (dev)
fakerphp/faker: ^1.9 (dev)
```

---

## 🎯 Status: READY TO USE

Aplikasi sudah **production-ready** dengan:
- Semua CRUD functionality lengkap
- Authentication system robust
- Data export capability
- Database structure optimal

**Next Step:** Deploy atau customize sesuai kebutuhan bisnis 🚀


DB : Kepegawaian
+------------------------+
| Tables_in_kepegawaian  |
+------------------------+
| jenis_cuti             |
| log_ppk                |
| log_surattugas_pegawai |
| master_pegawai_duk     |
| presensi_pegawai       |
| ref_jurusan            |
| ref_pangkat_gol        |
| ref_status_peg         |
| roles                  |
| surat_cuti             |
| surat_tugas            |
| users                  |
+------------------------+

| master_pegawai_duk | CREATE TABLE `master_pegawai_duk` (
  `id_peg` int(11) NOT NULL AUTO_INCREMENT,
  `nama_peg` varchar(100) NOT NULL,
  `nip` varchar(20) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `id_pangkat_gol` int(11) DEFAULT NULL,
  `tmt_pangkat` date DEFAULT NULL,
  `jabatan` varchar(100) NOT NULL,
  `kelas_jabatan` varchar(20) DEFAULT NULL,
  `tmt_jabatan` date DEFAULT NULL,
  `eselon` varchar(10) DEFAULT NULL,
  `tmt_cpns` date DEFAULT NULL,
  `id_jurusan` int(11) DEFAULT NULL,
  `id_status_peg` int(11) DEFAULT NULL,
  `status_aktif` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `no_handphone` varchar(20) DEFAULT NULL,
  `email_pribadi` varchar(100) DEFAULT NULL,
  `email_satker` varchar(100) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_peg`),
  UNIQUE KEY `nip_unique` (`nip`),
  KEY `fk_pegawai_duk_pangkat_gol` (`id_pangkat_gol`),
  KEY `fk_pegawai_duk_jurusan` (`id_jurusan`),
  KEY `fk_pegawai_duk_status` (`id_status_peg`),
  CONSTRAINT `fk_pegawai_duk_jurusan` FOREIGN KEY (`id_jurusan`) REFERENCES `ref_jurusan` (`id_jurusan`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pegawai_duk_pangkat_gol` FOREIGN KEY (`id_pangkat_gol`) REFERENCES `ref_pangkat_gol` (`id_pangkat_gol`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pegawai_duk_status` FOREIGN KEY (`id_status_peg`) REFERENCES `ref_status_peg` (`id_status_peg`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=255 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci

| users | CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `imei` varchar(50) DEFAULT NULL,
  `api_token` varchar(255) DEFAULT NULL,
  `id_role` int(11) DEFAULT NULL,
  `id_peg` int(11) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_users_pegawai` (`id_peg`),
  KEY `fk_users_roles` (`id_role`),
  CONSTRAINT `fk_users_pegawai` FOREIGN KEY (`id_peg`) REFERENCES `master_pegawai` (`id_peg`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_users_roles` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci

| roles | CREATE TABLE `roles` (
  `id_role` int(11) NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  PRIMARY KEY (`id_role`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci



