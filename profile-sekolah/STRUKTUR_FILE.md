# 📋 Daftar File dan Struktur Sistem Admin PPDB

## 📁 Struktur File Lengkap

```
profile-sekolah/
├── admin/                          # Folder Admin Dashboard
│   ├── login.php                   # Halaman Login Admin
│   ├── dashboard.php               # Dashboard Admin (Main)
│   ├── detail.php                  # Lihat Detail Pendaftar
│   ├── edit.php                    # Edit Data Pendaftar
│   ├── delete.php                  # Hapus Data Pendaftar
│   ├── verifikasi_pembayaran.php   # Verifikasi Pembayaran
│   ├── export.php                  # Export Data ke Excel
│   └── logout.php                  # Logout Admin
│
├── koneksi/                        # Folder Koneksi Database
│   ├── config.php                  # Konfigurasi Database
│   ├── simpan.php                  # (File lama - bisa dihapus)
│   └── proses_ppdb.php             # Proses Submit Form PPDB
│
├── ppdb.php                        # Form PPDB untuk User ✨ UPDATED
├── konfirmasi-ppdb.php             # Halaman Konfirmasi Setelah Daftar ✨ NEW
├── status-ppdb.php                 # Halaman Status PPDB User ✨ NEW
├── database.sql                    # SQL Database Setup ✨ NEW
├── README_PPDB.md                  # Panduan Penggunaan ✨ NEW
├── SETUP_DATABASE.md               # Panduan Setup Database ✨ NEW
├── STRUKTUR_FILE.md                # File ini
│
├── beranda.php
├── profil-sekolah.php
├── sambutan-kepsek.php
├── struktur-organisasi.php
├── visi-misi.php
│
├── assets/
│   └── (images & assets)
│
└── css/
    ├── global.css
    ├── ppdb.css
    └── (other css files)
```

---

## 🆕 File-File Baru yang Dibuat

### A. FILE ADMIN (dalam folder `admin/`)

#### 1. **login.php**
- **Fungsi:** Halaman login untuk admin
- **Fitur:**
  - Form login dengan username & password
  - Session management
  - Error handling
  - Demo login info
- **Akses:** `/admin/login.php`

#### 2. **dashboard.php** ⭐
- **Fungsi:** Dashboard utama admin
- **Fitur:**
  - Sidebar navigasi
  - Statistik overview (total pendaftar, diterima, pembayaran, pending)
  - Tab: Dashboard, Data Pendaftar, Pembayaran, Verifikasi, Laporan
  - Search & filter data
  - Aksi: View, Edit, Delete
  - Export Excel
- **Akses:** `/admin/dashboard.php` (after login)

#### 3. **detail.php**
- **Fungsi:** Lihat detail lengkap satu pendaftar
- **Fitur:**
  - Informasi lengkap pendaftar
  - Data orang tua
  - Update status pendaftaran
  - Informasi pembayaran
  - Catatan admin
  - Link ke verifikasi pembayaran
- **Akses:** `/admin/detail.php?id=[id]`

#### 4. **edit.php**
- **Fungsi:** Edit data pendaftar
- **Fitur:**
  - Form edit semua field
  - Validasi input
  - Update ke database
- **Akses:** `/admin/edit.php?id=[id]`

#### 5. **delete.php**
- **Fungsi:** Hapus data pendaftar
- **Fitur:**
  - Delete cascade (hapus semua relasi)
  - Redirect ke list
- **Akses:** `/admin/delete.php?id=[id]` (with confirmation)

#### 6. **verifikasi_pembayaran.php**
- **Fungsi:** Verifikasi pembayaran pendaftar
- **Fitur:**
  - Update status pembayaran
  - Catat tanggal pembayaran
  - Pilih metode pembayaran
  - Keterangan pembayaran
  - Auto-update status PPDB menjadi "Lunas"
- **Akses:** `/admin/verifikasi_pembayaran.php?id=[id]`

#### 7. **export.php**
- **Fungsi:** Export data PPDB ke file CSV/Excel
- **Fitur:**
  - Download semua data atau sesuai filter
  - Format CSV dengan UTF-8 BOM
  - Include semua field
- **Akses:** Tombol "Export Excel" di dashboard

#### 8. **logout.php**
- **Fungsi:** Logout admin
- **Fitur:**
  - Destroy session
  - Redirect ke login
- **Akses:** Tombol logout di sidebar

---

### B. FILE KONEKSI DATABASE

#### 1. **config.php** (dalam `koneksi/`)
- **Fungsi:** Konfigurasi koneksi database
- **Isi:**
  - Database credentials (host, user, password, dbname)
  - Fungsi helper (test_input, generate_kode_verifikasi)
  - Charset UTF-8

#### 2. **proses_ppdb.php** (dalam `koneksi/`)
- **Fungsi:** Process form submission dari ppdb.php
- **Fitur:**
  - Validasi input
  - Generate kode pendaftaran otomatis
  - Insert ke tabel ppdb
  - Insert record pembayaran
  - Redirect ke konfirmasi

---

### C. FILE UNTUK USER / CALON SISWA

#### 1. **ppdb.php** ✨ UPDATED
- **Perubahan:**
  - Add tombol "Admin Login" di navbar
  - Update form dengan semua field dari database
  - Change form action ke proses_ppdb.php
  - Add validasi field
  - Add info pembayaran
  - Styling improvements

#### 2. **konfirmasi-ppdb.php** ✨ NEW
- **Fungsi:** Halaman konfirmasi setelah pendaftaran sukses
- **Fitur:**
  - Tampilkan kode pendaftaran
  - Informasi pembayaran
  - Cara pembayaran (4 metode)
  - Copy to clipboard kode
  - Link ke status tracking

#### 3. **status-ppdb.php** ✨ NEW
- **Fungsi:** Halaman tracking status untuk user
- **Fitur:**
  - Input kode pendaftaran
  - Tampilkan status seleksi
  - Timeline proses
  - Informasi pembayaran
  - Catatan dari admin
- **Akses:** `/status-ppdb.php?code=[kode_pendaftaran]`

---

### D. FILE DATABASE

#### 1. **database.sql** ✨ NEW
- **Fungsi:** SQL script untuk membuat database lengkap
- **Isi:**
  - Create database `ppdb_sekolah`
  - Buat 5 tabel (admin, ppdb, pembayaran, berkas, settings)
  - Insert default data:
    - Admin user (username: admin, password: admin123)
    - Settings default
  - Foreign keys untuk referential integrity

---

### E. FILE DOKUMENTASI

#### 1. **README_PPDB.md** ✨ NEW
- **Konten:**
  - Persyaratan sistem
  - Panduan instalasi
  - Cara menggunakan (user & admin)
  - Fitur utama
  - Akun default
  - Best practices keamanan

#### 2. **SETUP_DATABASE.md** ✨ NEW
- **Konten:**
  - Cara membuat database (3 metode)
  - Penjelasan tabel dan field
  - Konfigurasi koneksi
  - Troubleshooting
  - Testing database

#### 3. **STRUKTUR_FILE.md** ✨ NEW
- **Konten:**
  - Daftar file lengkap
  - Penjelasan tiap file
  - Hubungan antar file

---

## 🔄 Alur Sistem

### 🚀 Alur User (Calon Siswa)

```
1. ppdb.php
   ↓
2. Form diisi dan submit
   ↓
3. proses_ppdb.php (validasi & insert ke DB)
   ↓
4. konfirmasi-ppdb.php (tampil kode & info pembayaran)
   ↓
5. User melakukan pembayaran
   ↓
6. status-ppdb.php (tracking status)
```

### 👨‍💼 Alur Admin

```
1. admin/login.php
   ↓
2. dashboard.php (main dashboard)
   ↓
3. Pilih menu:
   - Data Pendaftar → List semua pendaftar
   - Detail → Lihat detail pendaftar
   - Edit → Edit data
   - Pembayaran → Verifikasi pembayaran
   - Export → Download Excel
   ↓
4. logout.php
```

---

## 📊 Database Schema

### Relationships
```
admin
  └─ id (Primary Key)

ppdb
  ├─ id (Primary Key)
  ├─ kode_pendaftaran (Unique)
  └─ status, status_pembayaran
     ├─ pembayaran (Foreign Key: id_ppdb)
     └─ berkas (Foreign Key: id_ppdb)

pembayaran
  ├─ id (Primary Key)
  └─ id_ppdb (Foreign Key → ppdb.id)
     └─ status (Pending, Terverifikasi, Gagal)

berkas
  ├─ id (Primary Key)
  └─ id_ppdb (Foreign Key → ppdb.id)
```

---

## 🔐 File Penting (Jangan Expose)

⚠️ **Jangan upload ke public repo atau share:**
```
koneksi/config.php        ← Berisi database credentials
database.sql              ← Berisi struktur & data default
.env (jika ada)           ← Konfigurasi sensitif
```

---

## 📝 File yang Bisa Dihapus

Jika ada konfliks dengan sistem lama:
```
koneksi/simpan.php        ← File lama, bisa dihapus
```

---

## ✨ Fitur Lengkap Sistem

| Fitur | File | Status |
|-------|------|--------|
| Form PPDB | ppdb.php | ✅ Sudah |
| Konfirmasi Pendaftaran | konfirmasi-ppdb.php | ✅ Sudah |
| Status Tracking User | status-ppdb.php | ✅ Sudah |
| Login Admin | admin/login.php | ✅ Sudah |
| Dashboard Admin | admin/dashboard.php | ✅ Sudah |
| Lihat Detail Pendaftar | admin/detail.php | ✅ Sudah |
| Edit Pendaftar | admin/edit.php | ✅ Sudah |
| Hapus Pendaftar | admin/delete.php | ✅ Sudah |
| Verifikasi Pembayaran | admin/verifikasi_pembayaran.php | ✅ Sudah |
| Export Excel | admin/export.php | ✅ Sudah |
| Manajemen Admin | admin/manage_admin.php | ⏳ Future |
| Upload Berkas | admin/upload_berkas.php | ⏳ Future |
| Notifikasi Email | - | ⏳ Future |
| SMS Gateway | - | ⏳ Future |

---

## 🚀 Langkah Selanjutnya

1. **Setup Database**
   - Jalankan file `database.sql`
   - Lihat `SETUP_DATABASE.md` untuk detail

2. **Test Sistem**
   - Buka `ppdb.php` dan coba daftar
   - Login ke admin dashboard
   - Verifikasi data dan pembayaran

3. **Customize**
   - Ubah logo sekolah
   - Update nama sekolah di navbar
   - Sesuaikan nominal pembayaran
   - Update tanggal pembukaan/penutupan

4. **Keamanan**
   - Ubah password admin default
   - Backup database berkala
   - Implementasi HTTPS
   - Update PHP ke versi terbaru

---

**Dibuat untuk:** SMA Harapan Bangsa  
**Versi:** 1.0.0  
**Last Updated:** <?php echo date('Y-m-d'); ?>
