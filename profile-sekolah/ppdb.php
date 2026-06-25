<?php
session_start();
require_once 'koneksi/config.php';
require_once 'koneksi/proses_ppdb.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Online - PPDB</title>
    <link rel="stylesheet" href="css/ppdb.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .navbar {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }
        .navbar ul {
            display: flex;
            list-style: none;
            gap: 20px;
            align-items: center;
        }
        .btn-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="assets/pj.png" alt="Logo">
            <span>SMA Harapan Bangsa</span>
        </div>
        <ul>
            <li><a href="beranda.php">Beranda</a></li>
            <li class="dropdown">
                <a href="#">Profil <i class="fa-solid fa-chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="profil-sekolah.php">Profil Sekolah</a></li>
                    <li><a href="sambutan-kepsek.php">Sambutan Kepala Sekolah</a></li>
                    <li><a href="visi-misi.php">Visi & Misi</a></li>
                    <li><a href="struktur-organisasi.php">Struktur Organisasi</a></li>
                </ul>
            </li>
            <li><a href="#">Galeri Kegiatan</a></li>
            <li><a href="ppdb.php">PPDB</a></li>
            <li><a href="kontak.php">Kontak</a></li>
            <li><a href="admin/login.php" class="btn-admin"><i class="fas fa-lock"></i> Admin Login</a></li>
        </ul>
    </nav>

    <section class="hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1>Penerimaan Peserta Didik Baru</h1>
            <p>Tahun Ajaran 2026 / 2027</p>
        </div>
    </section>

    <section class="info-ppdb">
        <div class="info-card">
            <i class="fas fa-calendar"></i>
            <h3>Pendaftaran</h3>
            <p>01 Juni - 30 Juli 2026</p>
        </div>
        <div class="info-card">
            <i class="fas fa-file-alt"></i>
            <h3>Seleksi</h3>
            <p>01 Agustus 2026</p>
        </div>
        <div class="info-card">
            <i class="fas fa-bullhorn"></i>
            <h3>Pengumuman</h3>
            <p>05 Agustus 2026</p>
        </div>
    </section>

    <section class="form-section">
        <div class="form-header">
            <h2>Formulir Pendaftaran Online</h2>
            <p>Silakan isi data diri dengan lengkap dan benar. Setelah pendaftaran, silakan lakukan pembayaran.</p>
        </div>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="ppdb-form">
            <h3 style="margin-bottom: 20px; color: #333; font-size: 16px;">Data Diri Calon Siswa</h3>

            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <span style="color: red;">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
            </div>
            
            <div class="form-group">
                <label for="nisn">NISN <span style="color: red;">*</span></label>
                <input type="text" id="nisn" name="nisn" placeholder="Masukkan NISN" required>
            </div>
            
            <div class="form-group">
                <label for="tempat_lahir">Tempat Lahir</label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" placeholder="Masukkan tempat lahir">
            </div>
            
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir">
            </div>
            
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="asal_sekolah">Asal Sekolah</label>
                <input type="text" id="asal_sekolah" name="asal_sekolah" placeholder="Masukkan nama sekolah asal">
            </div>
            
            <div class="form-group full">
                <label for="alamat_lengkap">Alamat Lengkap</label>
                <textarea id="alamat_lengkap" name="alamat_lengkap" rows="4" placeholder="Masukkan alamat lengkap"></textarea>
            </div>
            
            <div class="form-group">
                <label for="no_hp">Nomor HP <span style="color: red;">*</span></label>
                <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 08123456789" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email <span style="color: red;">*</span></label>
                <input type="email" id="email" name="email" placeholder="Masukkan email yang aktif" required>
            </div>

            <h3 style="margin: 30px 0 20px 0; color: #333; font-size: 16px;">Data Orang Tua / Wali</h3>

            <div class="form-group">
                <label for="nama_ayah">Nama Ayah</label>
                <input type="text" id="nama_ayah" name="nama_ayah" placeholder="Masukkan nama ayah">
            </div>

            <div class="form-group">
                <label for="nama_ibu_kandung">Nama Ibu Kandung</label>
                <input type="text" id="nama_ibu_kandung" name="nama_ibu_kandung" placeholder="Masukkan nama ibu kandung">
            </div>

            <div class="form-group">
                <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" placeholder="Masukkan pekerjaan ayah">
            </div>

            <div class="form-group">
                <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" placeholder="Masukkan pekerjaan ibu">
            </div>

            <div class="form-group">
                <label for="penghasilan_bulanan">Penghasilan Bulanan Orang Tua</label>
                <select id="penghasilan_bulanan" name="penghasilan_bulanan">
                    <option value="">Pilih Penghasilan</option>
                    <option value="< 1 Juta">< 1 Juta</option>
                    <option value="1 - 3 Juta">1 - 3 Juta</option>
                    <option value="3 - 5 Juta">3 - 5 Juta</option>
                    <option value="> 5 Juta">> 5 Juta</option>
                </select>
            </div>

            <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #2196f3;">
                <p style="font-size: 13px; color: #1565c0; margin-bottom: 8px;">
                    <i class="fas fa-info-circle"></i> <strong>Informasi Penting</strong>
                </p>
                <p style="font-size: 12px; color: #1565c0;">
                    Setelah mengklik tombol "Daftar Sekarang", Anda akan menerima kode pendaftaran dan informasi pembayaran biaya pendaftaran sebesar Rp 1.500.000,-
                </p>
            </div>

            <button type="submit" name="submit_ppdb" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Daftar Sekarang
            </button>
        </form>
    </section>
</body>
</html>