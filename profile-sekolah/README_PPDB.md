# Sistem Admin PPDB - Panduan Setup dan Penggunaan

## 📋 Daftar Isi
1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Instalasi](#instalasi)
3. [Konfigurasi Database](#konfigurasi-database)
4. [Cara Menggunakan](#cara-menggunakan)
5. [Fitur Utama](#fitur-utama)
6. [Akun Default](#akun-default)

---

## 🔧 Persyaratan Sistem

- PHP 7.4+
- MySQL 5.7+
- XAMPP / Web Server dengan PHP support
- Browser Modern (Chrome, Firefox, Safari, Edge)

---

## 📥 Instalasi

### 1. Download dan Ekstrak File
Letakkan semua file di folder:
```
C:\xampp\htdocs\profile-sekolah\
```

### 2. Buat Database
Buka **phpMyAdmin** di browser:
```
http://localhost/phpmyadmin/
```

- Klik menu **"SQL"** atau tab **"Import"**
- Buka file `database.sql` yang ada di folder root proyek
- Klik tombol **"Go"** untuk menjalankan query

Atau gunakan command line:
```bash
mysql -u root -p < database.sql
```

### 3. Konfigurasi File
Edit file `koneksi/config.php` sesuai dengan konfigurasi database Anda:

```php
define('DB_HOST', 'localhost');  // Host database
define('DB_USER', 'root');       // Username database
define('DB_PASS', '');           // Password database
define('DB_NAME', 'ppdb_sekolah'); // Nama database
```

---

## 🗄️ Konfigurasi Database

Database akan otomatis dibuat dengan tabel-tabel berikut:

### Tabel `admin`
Menyimpan data admin/pengguna sistem
- id (Primary Key)
- username
- password (terenkripsi bcrypt)
- email
- nama_lengkap
- created_at, updated_at

### Tabel `ppdb`
Menyimpan data pendaftar
- id (Primary Key)
- kode_pendaftaran (Unique)
- nama_lengkap
- nisn
- tempat_lahir
- tanggal_lahir
- jenis_kelamin
- asal_sekolah
- alamat_lengkap
- no_hp
- email
- nama_ayah
- nama_ibu_kandung
- pekerjaan_ayah
- pekerjaan_ibu
- penghasilan_bulanan
- status (Menunggu, Diterima, Ditolak)
- status_pembayaran (Belum, Lunas)
- catatan
- created_at, updated_at

### Tabel `pembayaran`
Menyimpan data pembayaran
- id (Primary Key)
- id_ppdb (Foreign Key)
- nominal_pembayaran
- metode_pembayaran
- tanggal_pembayaran
- bukti_pembayaran
- status (Pending, Terverifikasi, Gagal)
- keterangan
- created_at, updated_at

### Tabel `berkas`
Menyimpan data upload berkas/dokumen
- id (Primary Key)
- id_ppdb (Foreign Key)
- nama_berkas
- tipe_berkas
- file_path
- tanggal_upload

---

## 🚀 Cara Menggunakan

### A. Untuk User / Calon Siswa

#### 1. **Mengakses Form PPDB**
- Buka: `http://localhost/profile-sekolah/ppdb.php`
- Isi semua field yang wajib diisi (bertanda *)
- Klik tombol "Daftar Sekarang"

#### 2. **Menerima Kode Pendaftaran**
- Setelah submit, Anda akan mendapat kode pendaftaran otomatis
- Catat kode ini, digunakan untuk tracking status
- Halaman akan menampilkan nominal pembayaran yang harus dibayarkan

#### 3. **Melakukan Pembayaran**
- Lakukan pembayaran sesuai nominal yang ditentukan
- Pilih metode: Transfer Bank, E-Wallet, Virtual Account, atau Tunai
- Gunakan kode pendaftaran sebagai referensi pembayaran

#### 4. **Tracking Status**
- Buka: `http://localhost/profile-sekolah/status-ppdb.php?code=KODE_PENDAFTARAN`
- Lihat status pendaftaran dan pembayaran

---

### B. Untuk Admin

#### 1. **Login Admin**
- Buka: `http://localhost/profile-sekolah/admin/login.php`
- Username: `admin`
- Password: `admin123`

#### 2. **Dashboard Admin**
Setelah login, Anda akan ke dashboard dengan fitur:

**a) Dashboard (Overview)**
- Statistik total pendaftar
- Pendaftar diterima
- Pembayaran terverifikasi
- Pendaftar menunggu verifikasi
- Daftar 10 pendaftar terbaru

**b) Data Pendaftar**
- Lihat semua data pendaftar dengan filter
- Search berdasarkan nama atau NISN
- Filter berdasarkan status (Menunggu, Diterima, Ditolak)
- Aksi: Detail, Edit, Hapus
- Export ke Excel (CSV)

**c) Data Pembayaran**
- Lihat semua data pembayaran
- Filter berdasarkan status (Pending, Terverifikasi, Gagal)
- Verifikasi pembayaran
- Update metode pembayaran

**d) Verifikasi**
- Verifikasi data pendaftar
- Update status pendaftar
- Lihat pembayaran
- Tambah catatan/keterangan

**e) Laporan**
- Export data dalam berbagai format
- Generate laporan

---

## 📱 Fitur Utama

### 1. **Manajemen Pendaftar**
- ✅ Melihat semua pendaftar
- ✅ Edit data pendaftar
- ✅ Menghapus data pendaftar
- ✅ Lihat detail lengkap pendaftar
- ✅ Update status (Menunggu, Diterima, Ditolak)
- ✅ Tambah catatan/keterangan

### 2. **Manajemen Pembayaran**
- ✅ Lihat daftar pembayaran
- ✅ Verifikasi pembayaran
- ✅ Update status pembayaran
- ✅ Catat metode pembayaran
- ✅ Simpan bukti pembayaran

### 3. **Search & Filter**
- ✅ Cari berdasarkan nama
- ✅ Cari berdasarkan NISN
- ✅ Filter berdasarkan status pendaftaran
- ✅ Filter berdasarkan status pembayaran

### 4. **Export Data**
- ✅ Export ke Excel (CSV)
- ✅ Semua data atau data filter

### 5. **Reporting**
- ✅ Statistik pendaftar
- ✅ Statistik pembayaran
- ✅ Timeline proses seleksi

---

## 👤 Akun Default

### Admin
- **Username:** admin
- **Password:** admin123
- **Akses:** Semua fitur admin

⚠️ **PENTING:** Ubah password admin setelah login pertama!

Untuk mengubah password, bisa langsung update di database dengan enkripsi bcrypt:

```sql
-- Generate password bcrypt terlebih dahulu di https://bcrypt-generator.com/
-- Misal: password baru "admin@2026" dienkripsi jadi "$2y$10$..."

UPDATE admin SET password = '$2y$10$[password_terenkripsi]' 
WHERE username = 'admin';
```

---

## 🔒 Keamanan

### Best Practices
1. **Ubah password default** setelah instalasi
2. **Backup database** secara berkala
3. **Update PHP** ke versi terbaru
4. **Gunakan HTTPS** di production
5. **Batasi akses file** konfigurasi database

### File Penting (Jaga Keamanan)
- `koneksi/config.php` - Jangan share/expose
- `admin/` - Jangan public access tanpa autentikasi
- `database.sql` - Backup file database

---

## 📞 Kontak & Support

Jika ada pertanyaan atau issue, hubungi:
- Admin Sekolah
- Tim IT Sekolah

---

## 📝 Changelog

### Version 1.0.0
- ✅ Form PPDB online
- ✅ Sistem login admin
- ✅ Dashboard admin
- ✅ Manajemen pendaftar
- ✅ Manajemen pembayaran
- ✅ Search & Filter
- ✅ Export data Excel
- ✅ Status tracking untuk user

---

**Terakhir diupdate:** <?php echo date('d M Y'); ?>

**Dibuat untuk:** SMA Harapan Bangsa
