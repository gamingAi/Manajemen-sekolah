# 🎓 Sistem Admin PPDB - Panduan Visual

## 📊 Alur Sistem Lengkap

### DARI PERSPEKTIF CALON SISWA
```
┌─────────────────────────────────────────────────────────────┐
│  1. BUKA FORM PPDB                                          │
│     http://localhost/profile-sekolah/ppdb.php               │
│     (Ada tombol "Admin Login" di navbar)                    │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│  2. ISI FORM (15+ FIELD)                                    │
│     • Data Diri: Nama, NISN, Tempat Lahir, Tanggal Lahir   │
│     • Kontak: Email, No HP                                  │
│     • Sekolah: Asal Sekolah, Alamat                        │
│     • Orang Tua: Nama, Pekerjaan, Penghasilan             │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│  3. SUBMIT FORM                                             │
│     Klik tombol "Daftar Sekarang"                          │
│     System melakukan:                                       │
│     - Validasi input                                        │
│     - Generate kode unik (PPDB-20260618-XXXX)              │
│     - Insert ke tabel ppdb                                  │
│     - Insert record pembayaran                              │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│  4. HALAMAN KONFIRMASI                                      │
│     konfirmasi-ppdb.php?code=PPDB-20260618-XXXX            │
│     Tampilan:                                               │
│     ✓ Kode pendaftaran (bisa dicopy)                       │
│     ✓ Data yang didaftar                                   │
│     ✓ Nominal pembayaran (Rp 1.500.000)                   │
│     ✓ 4 Cara membayar (Bank, E-Wallet, VA, Tunai)        │
│     ✓ Link ke status tracking                               │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│  5. LAKUKAN PEMBAYARAN                                      │
│     Transfer dengan referensi: KODE_PENDAFTARAN            │
│     Metode:                                                 │
│     • Bank Transfer                                         │
│     • E-Wallet (OVO, Dana, dll)                           │
│     • Virtual Account                                       │
│     • Tunai ke sekolah                                     │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│  6. TRACK STATUS                                            │
│     status-ppdb.php?code=PPDB-20260618-XXXX                │
│     Lihat:                                                  │
│     • Status Seleksi (Menunggu/Diterima/Ditolak)          │
│     • Status Pembayaran (Belum/Lunas)                      │
│     • Timeline Proses                                      │
│     • Catatan dari Admin                                   │
└─────────────────────────────┴───────────────────────────────┘
```

---

### DARI PERSPEKTIF ADMIN
```
┌─────────────────────────────────────────────────────────────┐
│  1. LOGIN ADMIN                                             │
│     http://localhost/profile-sekolah/admin/login.php       │
│     Username: admin                                         │
│     Password: admin123                                      │
└─────────────────────────────┬───────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│  2. DASHBOARD ADMIN                                         │
│     admin/dashboard.php                                     │
│                                                              │
│     STATISTIK:                                             │
│     • Total Pendaftar                                      │
│     • Diterima                                             │
│     • Pembayaran Terverifikasi                            │
│     • Menunggu Verifikasi                                 │
│                                                              │
│     MENU (Sidebar):                                        │
│     • Dashboard ← Anda di sini                            │
│     • Data Pendaftar                                       │
│     • Pembayaran                                           │
│     • Verifikasi                                           │
│     • Laporan                                              │
└─────────────────────────────┬───────────────────────────────┘
                              │
                    ┌─────────┼─────────┬──────────┐
                    │         │         │          │
                    ▼         ▼         ▼          ▼
        ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐
        │ Detail │ │ Edit   │ │ Hapus  │ │ Lainnya│
        └────────┘ └────────┘ └────────┘ └────────┘
```

---

## 🎯 Menu Admin Lengkap

### 1. DASHBOARD (Overview)
```
┌─ SIDEBAR ───────────────────┐
│ Admin PPDB                  │
│ SMA Harapan Bangsa          │
├─────────────────────────────┤
│ 📊 Dashboard      (ACTIVE)  │
│ 👥 Data Pendaftar           │
│ 💰 Pembayaran               │
│ ✓  Verifikasi               │
│ 📄 Laporan                  │
├─────────────────────────────┤
│ User: Administrator         │
│ 🚪 Logout                   │
└─────────────────────────────┘

KONTEN UTAMA:
┌─────────────────────────────────────────────────────┐
│ Dashboard Admin PPDB                    d/m/Y       │
├─────────────────────────────────────────────────────┤
│                                                     │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐         │
│  │ Total    │  │ Diterima │  │ Pembayan │         │
│  │ Pendaftar│  │    25    │  │  Terverif│         │
│  │   120    │  │          │  │    32    │         │
│  └──────────┘  └──────────┘  └──────────┘         │
│                                                     │
│  ┌──────────┐                                      │
│  │ Menunggu │                                      │
│  │   85     │                                      │
│  └──────────┘                                      │
│                                                     │
│ PENDAFTAR TERBARU                                  │
│ ┌─────┬────────┬──────────┬──────┬────────────────┐│
│ │ No  │ Kode   │ Nama     │ NISN │ Status  │ Aksi ││
│ ├─────┼────────┼──────────┼──────┼────────────────┤│
│ │ 1   │ PPDB..│ Andi Dwi │ 1234 │ Menunggu│[Det] ││
│ │ 2   │ PPDB..│ Budi Sah │ 5678 │ Diterima│[Det] ││
│ │ ... │  ...  │   ...    │ ...  │  ...    │ ...  ││
│ └─────┴────────┴──────────┴──────┴────────────────┘│
└─────────────────────────────────────────────────────┘
```

### 2. DATA PENDAFTAR
```
PENCARIAN & FILTER:
┌─────────────────────────────────────┐
│ [Cari nama/NISN...] [Status ▼]     │
│ [Filter] [Export Excel]             │
└─────────────────────────────────────┘

TABEL DATA:
┌──────┬────────┬──────────┬────┬──────────┬────────┐
│ No   │ Kode   │ Nama     │NISN│ Status   │ Aksi   │
├──────┼────────┼──────────┼────┼──────────┼────────┤
│ 1    │ PPDB-  │ Andi Dwi │123 │ Menunggu │ [Detail│
│      │ ...    │          │    │          │ [Edit] │
│      │        │          │    │          │ [Hapus]│
├──────┼────────┼──────────┼────┼──────────┼────────┤
│ 2    │ PPDB-  │ Budi S.  │456 │ Diterima │ [Detail│
│      │ ...    │          │    │          │ [Edit] │
│      │        │          │    │          │ [Hapus]│
└──────┴────────┴──────────┴────┴──────────┴────────┘
```

### 3. LIHAT DETAIL PENDAFTAR
```
HALAMAN: detail.php?id=1

┌─────────────────────────────────────┐
│ DETAIL PENDAFTAR                    │
├─────────────────────────────────────┤
│                                     │
│ Kode Pendaftaran: PPDB-123456-ABC   │
│ Nama Lengkap: Andi Dwi Saputra      │
│ NISN: 1234567890                    │
│ Email: andi@mail.com                │
│ No HP: 0812345678                   │
│                                     │
│ INFORMASI ORANG TUA:                │
│ Nama Ayah: Dwi Santoso              │
│ Nama Ibu: Siti Nurhaliza            │
│ Pekerjaan Ayah: PNS                 │
│ Pekerjaan Ibu: Ibu Rumah Tangga     │
│ Penghasilan: 3-5 Juta               │
│                                     │
│ UPDATE STATUS:                      │
│ Status: [Menunggu ▼]                │
│ Catatan: [________________]         │
│ [Simpan Perubahan]                  │
│                                     │
│ PEMBAYARAN:                         │
│ Status: Pending                     │
│ Nominal: Rp 1.500.000               │
│ [Verifikasi Pembayaran]             │
└─────────────────────────────────────┘
```

### 4. VERIFIKASI PEMBAYARAN
```
HALAMAN: verifikasi_pembayaran.php?id=1

┌─────────────────────────────────────┐
│ VERIFIKASI PEMBAYARAN               │
├─────────────────────────────────────┤
│                                     │
│ Nama: Andi Dwi Saputra              │
│ Nominal: Rp 1.500.000               │
│ Status Saat Ini: Pending            │
│                                     │
│ Status Pembayaran:                  │
│ [Pending ▼]                         │
│ → Terverifikasi / Gagal             │
│                                     │
│ Tanggal Pembayaran:                 │
│ [18/06/2024]                        │
│                                     │
│ Metode Pembayaran:                  │
│ [Pilih Metode ▼]                    │
│ → Transfer Bank / E-Wallet / VA     │
│ → Tunai                             │
│                                     │
│ Keterangan:                         │
│ [____________________]              │
│                                     │
│ [Simpan Verifikasi] [Batal]         │
└─────────────────────────────────────┘

HASIL: Status PPDB auto-update jadi "Lunas"
```

### 5. EXPORT EXCEL
```
KLIK TOMBOL "Export Excel"
    ↓
FILE DOWNLOAD: Data_PPDB_2024-06-18_100000.csv
    ↓
BUKA DI EXCEL:
┌──────┬────────┬──────────┬────────┬──────────┐
│ No   │ Kode   │ Nama     │ Status │ Pembayar │
├──────┼────────┼──────────┼────────┼──────────┤
│ 1    │ PPDB-..│ Andi Dwi │ Mengu..│ Belum    │
│ 2    │ PPDB-..│ Budi     │ Diter..│ Lunas    │
│ ...  │  ...   │   ...    │  ...   │   ...    │
└──────┴────────┴──────────┴────────┴──────────┘
```

---

## 💾 Database Tables

### TABLE: ppdb
```
id (PK) | kode_pendaftaran | nama_lengkap | nisn | ... | status | status_pembayaran
────────┼──────────────────┼──────────────┼──────┼─────┼────────┼─────────────────
1       │ PPDB-123456-ABC  │ Andi Dwi     │ 1234 │ ... │ Menunggu  │ Belum
2       │ PPDB-123456-DEF  │ Budi Santoso │ 5678 │ ... │ Diterima  │ Lunas
3       │ PPDB-123456-GHI  │ Citra Dewi   │ 9012 │ ... │ Menunggu  │ Belum
```

### TABLE: pembayaran
```
id (PK) | id_ppdb (FK) | nominal | metode | status | tanggal
────────┼──────────────┼─────────┼────────┼────────┼──────────
1       │ 1            │ 1500000 │ NULL   │ Pending│ NULL
2       │ 2            │ 1500000 │ Bank   │ Terv.. │ 18/06/24
3       │ 3            │ 1500000 │ NULL   │ Pending│ NULL
```

---

## 🔐 Fitur Keamanan

✅ **Password Encryption** - bcrypt hashing
✅ **Session Management** - Login & logout
✅ **Input Sanitization** - XSS prevention  
✅ **SQL Injection Prevention** - Prepared statements
✅ **Unique Kode** - Auto-generated codes
✅ **Data Validation** - Required fields checking
✅ **Access Control** - Admin pages protected

---

## 📱 Responsive Design

```
DESKTOP (1920px)
┌────────────────────────────────────────────────┐
│ SIDEBAR                   MAIN CONTENT          │
│ Menu    ┌────────────────────────────────────┐ │
│         │                                    │ │
│         │  Dashboard Statistics in 4 columns │ │
│         │                                    │ │
│         │  Table with all data               │ │
│         │                                    │ │
└────────────────────────────────────────────────┘

TABLET (768px)
┌──────────────────────────────┐
│ ☰ MENU                       │
├──────────────────────────────┤
│ Dashboard Statistics          │
│ (2 columns instead of 4)     │
│                              │
│ Table (scrollable)           │
└──────────────────────────────┘

MOBILE (375px)
┌─────────────────────┐
│ ☰                   │
├─────────────────────┤
│ Stat 1              │
│ Stat 2              │
│ Stat 3              │
│ Stat 4              │
│                     │
│ Data 1 (scrollable) │
│ Data 2              │
│ [Detail] [Edit]     │
└─────────────────────┘
```

---

## 📞 Support & Help

Jika ada pertanyaan atau error, baca file:
- **QUICK_START.md** - Setup cepat
- **README_PPDB.md** - Panduan lengkap
- **SETUP_DATABASE.md** - Database troubleshooting

---

**Sistem siap pakai! Mulai dari QUICK_START.md 🚀**
