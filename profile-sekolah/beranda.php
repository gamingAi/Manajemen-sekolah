<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMA Harapan Bangsa</title>
    <link rel="stylesheet" href="css/beranda.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="assets/pj.png" alt="Logo">
            <span>SMA Harapan Bangsa</span>
        </div>
        <ul>
            <li><a href="#">Beranda</a></li>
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
        </ul>
    </nav>

    <section class="hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1>Selamat Datang di SMA Harapan Bangsa</h1>
            <p>Sekolah unggulan dengan pendidikan modern, prestasi akademik dan non akademik.</p>
        </div>
    </section>

    <section class="statistik">
        <div class="card">
            <i class="fas fa-user-graduate"></i>
            <h2>1200+</h2>
            <p>Siswa</p>
        </div>
        <div class="card">
            <i class="fas fa-chalkboard-teacher"></i>
            <h2>75</h2>
            <p>Guru</p>
        </div>
        <div class="card">
            <i class="fas fa-school"></i>
            <h2>25</h2>
            <p>Kelas</p>
        </div>
        <div class="card">
            <i class="fas fa-trophy"></i>
            <h2>50+</h2>
            <p>Prestasi</p>
        </div>
    </section>

    <section class="tentang">
        <div class="tentang-img">
            <img src="assets/sekolah.webp" alt="Sekolah">
        </div>
        <div class="tentang-text">
            <h2>Tentang Sekolah</h2>
            <p>
                SMA Harapan Bangsa merupakan sekolah yang
                berkomitmen menghasilkan lulusan yang unggul,
                kreatif, inovatif dan berakhlak mulia.
            </p>
            <a href="profil-sekolah.php" class="btn">Selengkapnya</a>
        </div>
    </section>

    <section class="program">
        <h2>Program Unggulan</h2>
        
        <div class="program-grid">
            <div class="program-card">
                <i class="fas fa-laptop-code"></i>
                <h3>Digital Class</h3>
                <p>Pembelajaran berbasis teknologi modern</p>
            </div>
            <div class="program-card">
                <i class="fas fa-language"></i>
                <h3>Bahasa Asing</h3>
                <p>Penguatan bahasa Inggris dan Jepan</p>
            </div>
            <div class="program-card">
                <i class="fas fa-medal"></i>
                <h3>Olimpiade</h3>
                <p>Pembinaan siswa berprestasi nasional</p>
            </div>
        </div>
    </section>

    <footer>
        <h3>SMA Harapan Bangsa</h3>
        <p>Mendidik Generasi Unggul dan Berkarakter</p>
        <small> © 2026 All Rights Reserved</small>
    </footer>

    <script src="js/beranda.js"></script>
</body>
</html>