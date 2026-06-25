-- Database PPDB Sekolah

CREATE DATABASE IF NOT EXISTS ppdb_sekolah;
USE ppdb_sekolah;

-- Table Admin Users
CREATE TABLE IF NOT EXISTS admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table PPDB (Pendaftaran)
CREATE TABLE IF NOT EXISTS ppdb (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_pendaftaran VARCHAR(30) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    nisn VARCHAR(20),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    asal_sekolah VARCHAR(100),
    alamat_lengkap TEXT,
    no_hp VARCHAR(15),
    email VARCHAR(100),
    nama_ibu_kandung VARCHAR(100),
    nama_ayah VARCHAR(100),
    pekerjaan_ibu VARCHAR(100),
    pekerjaan_ayah VARCHAR(100),
    penghasilan_bulanan VARCHAR(50),
    status_pembayaran ENUM('Belum', 'Lunas') DEFAULT 'Belum',
    tanggal_pendaftaran TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Menunggu', 'Diterima', 'Ditolak') DEFAULT 'Menunggu',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_pendaftaran)
);

-- Table Pembayaran
CREATE TABLE IF NOT EXISTS pembayaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_ppdb INT NOT NULL,
    no_virtual_account VARCHAR(20),
    nominal_pembayaran DECIMAL(12, 2) NOT NULL DEFAULT 1500000,
    metode_pembayaran VARCHAR(50),
    tanggal_pembayaran DATE,
    bukti_pembayaran VARCHAR(255),
    status ENUM('Pending', 'Terverifikasi', 'Gagal') DEFAULT 'Pending',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_ppdb) REFERENCES ppdb(id) ON DELETE CASCADE,
    INDEX idx_status (status)
);

-- Table Berkas (Document Uploads)
CREATE TABLE IF NOT EXISTS berkas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_ppdb INT NOT NULL,
    nama_berkas VARCHAR(100),
    tipe_berkas VARCHAR(50),
    file_path VARCHAR(255),
    tanggal_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_ppdb) REFERENCES ppdb(id) ON DELETE CASCADE
);

-- Table Settings
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO admin (username, password, email, nama_lengkap) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@sekolah.com', 'Administrator')
ON DUPLICATE KEY UPDATE id=id;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) 
VALUES 
('biaya_pendaftaran', '1500000'),
('pembukaan_pendaftaran', '2026-06-01'),
('penutupan_pendaftaran', '2026-07-30'),
('sekolah_nama', 'SMA Harapan Bangsa'),
('sekolah_telepon', '0812345678'),
('sekolah_email', 'info@sekolah.com'),
('sekolah_alamat', 'Jl. Pendidikan No. 123')
ON DUPLICATE KEY UPDATE setting_key=setting_key;

-- Compatibility layer for legacy database and table names
CREATE DATABASE IF NOT EXISTS profile_sekolah;
USE profile_sekolah;

CREATE TABLE IF NOT EXISTS admin LIKE ppdb_sekolah.admin;
CREATE TABLE IF NOT EXISTS admins LIKE ppdb_sekolah.admin;
CREATE TABLE IF NOT EXISTS ppdb LIKE ppdb_sekolah.ppdb;
CREATE TABLE IF NOT EXISTS pembayaran LIKE ppdb_sekolah.pembayaran;
CREATE TABLE IF NOT EXISTS berkas LIKE ppdb_sekolah.berkas;
CREATE TABLE IF NOT EXISTS settings LIKE ppdb_sekolah.settings;

INSERT IGNORE INTO admin SELECT * FROM ppdb_sekolah.admin;
INSERT IGNORE INTO admins SELECT * FROM ppdb_sekolah.admin;
INSERT IGNORE INTO ppdb SELECT * FROM ppdb_sekolah.ppdb;
INSERT IGNORE INTO pembayaran SELECT * FROM ppdb_sekolah.pembayaran;
INSERT IGNORE INTO berkas SELECT * FROM ppdb_sekolah.berkas;
INSERT IGNORE INTO settings SELECT * FROM ppdb_sekolah.settings;
