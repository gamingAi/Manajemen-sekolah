<?php
session_start();
require_once 'koneksi/config.php';

// Handle PPDB form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_ppdb'])) {
    // Generate kode pendaftaran (maksimal 20 karakter agar sesuai dengan kolom database)
    $kode_pendaftaran = 'PPDB-' . date('ymdHis') . '-' . rand(100, 999);
    
    // Get form data
    $nama_lengkap = test_input($_POST['nama_lengkap'] ?? '');
    $nisn = test_input($_POST['nisn'] ?? '');
    $tempat_lahir = test_input($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = test_input($_POST['tanggal_lahir'] ?? '');
    $jenis_kelamin = test_input($_POST['jenis_kelamin'] ?? '');
    $asal_sekolah = test_input($_POST['asal_sekolah'] ?? '');
    $alamat_lengkap = test_input($_POST['alamat_lengkap'] ?? '');
    $no_hp = test_input($_POST['no_hp'] ?? '');
    $email = test_input($_POST['email'] ?? '');
    $nama_ayah = test_input($_POST['nama_ayah'] ?? '');
    $nama_ibu_kandung = test_input($_POST['nama_ibu_kandung'] ?? '');
    $pekerjaan_ayah = test_input($_POST['pekerjaan_ayah'] ?? '');
    $pekerjaan_ibu = test_input($_POST['pekerjaan_ibu'] ?? '');
    $penghasilan_bulanan = test_input($_POST['penghasilan_bulanan'] ?? '');
    
    // Validate required fields
    $errors = [];
    if (empty($nama_lengkap)) $errors[] = 'Nama lengkap harus diisi';
    if (empty($nisn)) $errors[] = 'NISN harus diisi';
    if (empty($email)) $errors[] = 'Email harus diisi';
    if (empty($no_hp)) $errors[] = 'Nomor HP harus diisi';
    
    if (empty($errors)) {
        // Insert to database
        $query = "INSERT INTO ppdb (kode_pendaftaran, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, 
                  jenis_kelamin, asal_sekolah, alamat_lengkap, no_hp, email, nama_ayah, nama_ibu_kandung, 
                  pekerjaan_ayah, pekerjaan_ibu, penghasilan_bulanan) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param('sssssssssssssss', 
                $kode_pendaftaran, $nama_lengkap, $nisn, $tempat_lahir, $tanggal_lahir,
                $jenis_kelamin, $asal_sekolah, $alamat_lengkap, $no_hp, $email,
                $nama_ayah, $nama_ibu_kandung, $pekerjaan_ayah, $pekerjaan_ibu, $penghasilan_bulanan
            );
            
            if ($stmt->execute()) {
                $id_ppdb = $stmt->insert_id;
                
                // Insert pembayaran record
                $nominal = 1500000; // Nominal pendaftaran
                $query_pembayaran = "INSERT INTO pembayaran (id_ppdb, nominal_pembayaran) VALUES (?, ?)";
                $stmt_pembayaran = $conn->prepare($query_pembayaran);
                $stmt_pembayaran->bind_param('id', $id_ppdb, $nominal);
                $stmt_pembayaran->execute();
                $stmt_pembayaran->close();
                
                $_SESSION['success_message'] = 'Pendaftaran berhasil! Kode pendaftaran Anda: ' . $kode_pendaftaran;
                $_SESSION['registration_code'] = $kode_pendaftaran;
                
                // Redirect ke halaman konfirmasi
                header('Location: konfirmasi-ppdb.php?code=' . $kode_pendaftaran);
                exit();
            } else {
                $_SESSION['error_message'] = 'Gagal menyimpan data pendaftaran';
            }
            $stmt->close();
        } else {
            $_SESSION['error_message'] = 'Kesalahan database: ' . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = implode('<br>', $errors);
    }
}
?>
