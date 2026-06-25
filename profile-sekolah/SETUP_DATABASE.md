# PANDUAN SETUP DATABASE PPDB

## 🗄️ Cara Membuat Database

### Metode 1: Menggunakan phpMyAdmin

1. **Buka phpMyAdmin**
   - Di browser, buka: `http://localhost/phpmyadmin/`
   - Login dengan username: `root` (tanpa password)

2. **Import File SQL**
   - Klik tab **"Import"** di bagian atas
   - Klik tombol **"Choose File"**
   - Pilih file `database.sql` dari folder proyek
   - Klik tombol **"Go"** atau **"Import"**

3. **Verifikasi Database**
   - Di sebelah kiri, cari nama database **`ppdb_sekolah`**
   - Klik untuk melihat tabel-tabel yang dibuat:
     - admin
     - ppdb
     - pembayaran
     - berkas
     - settings

✅ **Database siap digunakan!**

---

### Metode 2: Menggunakan Command Line (CMD)

1. **Buka Command Prompt / Terminal**

2. **Masuk ke folder MySQL**
   ```bash
   cd C:\xampp\mysql\bin
   ```

3. **Jalankan SQL file**
   ```bash
   mysql -u root -p < "C:\xampp\htdocs\profile-sekolah\database.sql"
   ```
   - Jika diminta password, tekan Enter (karena default root tidak ada password)

4. **Verifikasi**
   ```bash
   mysql -u root
   ```
   Kemudian ketik:
   ```sql
   SHOW DATABASES;
   USE ppdb_sekolah;
   SHOW TABLES;
   ```

✅ **Database siap digunakan!**

---

### Metode 3: Manual Query di phpMyAdmin

Jika file SQL tidak bisa diimport, ikuti langkah ini:

1. Di phpMyAdmin, buka tab **SQL**
2. Copy-paste seluruh isi file `database.sql`
3. Klik tombol **"Go"**

---

## 🔐 Tabel dan Field

### Tabel: `admin`
```sql
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,      -- Terenkripsi bcrypt
    email VARCHAR(100),
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Data Default:**
- Username: `admin`
- Password: `admin123` (terenkripsi)

---

### Tabel: `ppdb`
Menyimpan data pendaftar dengan field:
- Kode Pendaftaran (auto generate)
- Data Diri (nama, NISN, tempat lahir, dll)
- Data Kontak (email, no HP)
- Data Orang Tua (nama ayah, ibu, pekerjaan, penghasilan)
- Status (Menunggu, Diterima, Ditolak)
- Status Pembayaran (Belum, Lunas)
- Catatan dari admin

---

### Tabel: `pembayaran`
Menyimpan data pembayaran pendaftar:
- Nominal pembayaran (Rp 1.500.000 default)
- Metode pembayaran (Transfer, E-Wallet, VA, Tunai)
- Tanggal pembayaran
- Bukti pembayaran
- Status verifikasi (Pending, Terverifikasi, Gagal)

---

### Tabel: `berkas`
Untuk upload dokumen/berkas (future feature):
- Nama berkas
- Tipe berkas
- Path file
- Tanggal upload

---

### Tabel: `settings`
Menyimpan konfigurasi sistem:
- Biaya pendaftaran: `1500000`
- Pembukaan pendaftaran: `2026-06-01`
- Penutupan pendaftaran: `2026-07-30`
- Info sekolah (nama, telepon, email, alamat)

---

## ✅ Verifikasi Database Berhasil

Setelah setup, periksa:

1. **Di phpMyAdmin, database harus ada:**
   ```
   ppdb_sekolah
   ```

2. **Tabel-tabel harus lengkap:**
   ```
   ✓ admin
   ✓ ppdb
   ✓ pembayaran
   ✓ berkas
   ✓ settings
   ```

3. **Data default harus ada:**
   - 1 user admin dengan username: `admin`
   - Settings default untuk biaya pendaftaran dan tanggal

---

## 🔧 Konfigurasi Koneksi

Edit file `koneksi/config.php`:

```php
<?php
define('DB_HOST', 'localhost');     // Host MySQL
define('DB_USER', 'root');          // Username MySQL
define('DB_PASS', '');              // Password MySQL (kosong jika default)
define('DB_NAME', 'ppdb_sekolah');  // Nama database
?>
```

**Pastikan sesuai dengan konfigurasi MySQL Anda!**

---

## ⚠️ Troubleshooting

### Error: "Connection refused"
- Pastikan MySQL/Apache running di XAMPP
- Start XAMPP Control Panel → Start MySQL

### Error: "Unknown database"
- Database belum dibuat, jalankan SQL file lagi

### Error: "Access denied for user"
- Cek username dan password di `config.php`
- Default: username=`root`, password=`(kosong)`

### Password tidak bisa login
- Password default: `admin123`
- Jika lupa, reset via database:
  ```sql
  UPDATE admin SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
  WHERE username = 'admin';
  ```
  (Password akan di-reset menjadi `admin123`)

---

## 📊 Testing Database

Setelah setup, test dengan login ke admin:

1. Buka: `http://localhost/profile-sekolah/admin/login.php`
2. Username: `admin`
3. Password: `admin123`
4. Klik Login

Jika berhasil, berarti database sudah berfungsi dengan baik! ✅

---

**Catatan:** Setelah setup pertama, sebaiknya ubah password admin untuk keamanan lebih baik.
