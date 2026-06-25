# 🚀 QUICK START GUIDE - Sistem Admin PPDB

## ⚡ Setup Dalam 5 Menit

### Step 1: Buat Database (1 menit)
```
1. Buka: http://localhost/phpmyadmin/
2. Login (default: root, no password)
3. Klik "Import"
4. Pilih file: database.sql (dari folder profile-sekolah)
5. Klik "Go"
6. ✅ Database siap!
```

### Step 2: Verifikasi Koneksi (1 menit)
- Buka file: `koneksi/config.php`
- Pastikan konfigurasi sesuai MySQL Anda:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'root');
  define('DB_PASS', '');
  define('DB_NAME', 'ppdb_sekolah');
  ```

### Step 3: Test User Form (1 menit)
- Buka: http://localhost/profile-sekolah/ppdb.php
- Isi form lengkap dan submit
- ✅ Seharusnya redirect ke konfirmasi dengan kode pendaftaran

### Step 4: Login Admin (1 menit)
- Buka: http://localhost/profile-sekolah/admin/login.php
- Username: **admin**
- Password: **admin123**
- Klik Login
- ✅ Masuk ke dashboard!

### Step 5: Explore Dashboard (1 menit)
- Lihat statistik
- Cek data pendaftar yang baru didaftar
- Klik detail untuk lihat info lengkap
- Verifikasi pembayaran
- Export Excel

---

## 📋 Checklist Setup

- [ ] Database sudah dibuat (import database.sql)
- [ ] config.php sudah sesuai dengan MySQL Anda
- [ ] Bisa akses ppdb.php
- [ ] Bisa submit form PPDB
- [ ] Bisa login admin dengan user: admin, pass: admin123
- [ ] Bisa lihat data pendaftar di dashboard
- [ ] Bisa edit dan verifikasi pembayaran

---

## 🔑 Akun Login

| Username | Password | Akses |
|----------|----------|-------|
| admin | admin123 | Full Access |

**⚠️ Ubah password segera setelah login pertama!**

---

## 📍 Akses URL Penting

| Halaman | URL |
|---------|-----|
| Form PPDB | http://localhost/profile-sekolah/ppdb.php |
| Login Admin | http://localhost/profile-sekolah/admin/login.php |
| Dashboard Admin | http://localhost/profile-sekolah/admin/dashboard.php |
| Status Tracking | http://localhost/profile-sekolah/status-ppdb.php?code=KODE |

---

## 🐛 Troubleshooting Cepat

### "Connection failed"
→ MySQL tidak jalan. Buka XAMPP Control Panel → Start MySQL

### "Database not found"
→ Import database.sql lagi di phpMyAdmin

### "Login gagal"
→ Pastikan database.sql sudah terimport (tabel admin harus ada)

### Lupa password admin
→ Reset di database dengan password: admin123
```sql
UPDATE admin SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username = 'admin';
```

---

## 🎯 Fitur Utama yang Sudah Tersedia

### Untuk Calon Siswa
- ✅ Form pendaftaran online
- ✅ Auto-generate kode pendaftaran
- ✅ Informasi pembayaran
- ✅ Tracking status pendaftaran

### Untuk Admin
- ✅ Dashboard dengan statistik
- ✅ View, edit, delete pendaftar
- ✅ Verifikasi pembayaran
- ✅ Search & filter data
- ✅ Export ke Excel
- ✅ Update status seleksi

---

## 📞 Next Steps

1. **Setup Database** ← Anda di sini
2. **Test User Flow** - Coba daftar sebagai user
3. **Test Admin Dashboard** - Verifikasi sebagai admin
4. **Customize** - Sesuaikan dengan kebutuhan:
   - Ubah nominal pembayaran
   - Update tanggal pembukaan/penutupan
   - Ubah password admin
5. **Production** - Upload ke server live

---

**Perlu bantuan? Baca:**
- 📖 README_PPDB.md - Panduan lengkap
- 📖 SETUP_DATABASE.md - Detail database
- 📖 STRUKTUR_FILE.md - Penjelasan semua file

**Selamat! Sistem PPDB Anda sudah siap digunakan! 🎉**
