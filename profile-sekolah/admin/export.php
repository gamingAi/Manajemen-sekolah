<?php
session_start();
require_once '../koneksi/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit();
}

// Get PPDB data
$query = "SELECT * FROM ppdb ORDER BY tanggal_pendaftaran DESC";
$result = $conn->query($query);

// Create filename
$filename = 'Data_PPDB_' . date('Y-m-d_H-i-s') . '.csv';

// Header untuk download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// Open output stream
$output = fopen('php://output', 'w');

// Add BOM for UTF-8 (agar Excel bisa baca karakter Indonesia)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Write headers
$headers = array(
    'No',
    'Kode Pendaftaran',
    'Nama Lengkap',
    'NISN',
    'Tempat Lahir',
    'Tanggal Lahir',
    'Jenis Kelamin',
    'Asal Sekolah',
    'Alamat Lengkap',
    'No. HP',
    'Email',
    'Nama Ayah',
    'Nama Ibu Kandung',
    'Pekerjaan Ayah',
    'Pekerjaan Ibu',
    'Penghasilan Bulanan',
    'Status',
    'Status Pembayaran',
    'Tanggal Pendaftaran'
);
fputcsv($output, $headers, ';');

// Write data
$no = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data = array(
            $no++,
            $row['kode_pendaftaran'],
            $row['nama_lengkap'],
            $row['nisn'] ?? '',
            $row['tempat_lahir'] ?? '',
            $row['tanggal_lahir'] ?? '',
            $row['jenis_kelamin'] ?? '',
            $row['asal_sekolah'] ?? '',
            $row['alamat_lengkap'] ?? '',
            $row['no_hp'] ?? '',
            $row['email'] ?? '',
            $row['nama_ayah'] ?? '',
            $row['nama_ibu_kandung'] ?? '',
            $row['pekerjaan_ayah'] ?? '',
            $row['pekerjaan_ibu'] ?? '',
            $row['penghasilan_bulanan'] ?? '',
            $row['status'],
            $row['status_pembayaran'],
            $row['tanggal_pendaftaran']
        );
        fputcsv($output, $data, ';');
    }
}

fclose($output);
exit();
?>
