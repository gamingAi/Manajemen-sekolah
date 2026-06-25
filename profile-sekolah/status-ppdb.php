<?php
session_start();
require_once 'koneksi/config.php';

$kode_pendaftaran = isset($_GET['code']) ? test_input($_GET['code']) : '';

if (!$kode_pendaftaran) {
    echo '<script>alert("Kode pendaftaran tidak valid"); window.location.href = "ppdb.php";</script>';
    exit();
}

$query = "SELECT * FROM ppdb WHERE kode_pendaftaran = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $kode_pendaftaran);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo '<script>alert("Kode pendaftaran tidak ditemukan"); window.location.href = "ppdb.php";</script>';
    exit();
}

$ppdb = $result->fetch_assoc();
$id_ppdb = $ppdb['id'];

$query_pembayaran = "SELECT * FROM pembayaran WHERE id_ppdb = ?";
$stmt_pembayaran = $conn->prepare($query_pembayaran);
$stmt_pembayaran->bind_param('i', $id_ppdb);
$stmt_pembayaran->execute();
$result_pembayaran = $stmt_pembayaran->get_result();
$pembayaran = $result_pembayaran->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran PPDB</title>
    <link rel="stylesheet" href="css/global.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f6fa;
            color: #333;
        }

        .navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .navbar a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #667eea;
        }

        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .status-info {
            flex: 1;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
        }

        .badge-menunggu {
            background: #ffeaa7;
            color: #d63031;
        }

        .badge-diterima {
            background: #a8e6cf;
            color: #27ae60;
        }

        .badge-ditolak {
            background: #ffcccc;
            color: #c0392b;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }

        .info-label {
            color: #666;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            color: #333;
            font-size: 16px;
            font-weight: 500;
        }

        .timeline {
            margin: 30px 0;
        }

        .timeline-item {
            display: flex;
            margin-bottom: 20px;
            position: relative;
            padding-left: 40px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            width: 20px;
            height: 20px;
            background: #667eea;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #667eea;
        }

        .timeline-item:last-child::after {
            content: '';
            position: absolute;
            left: 8px;
            top: 25px;
            width: 3px;
            height: calc(100% + 20px);
            background: #ddd;
        }

        .timeline-content h4 {
            color: #333;
            margin-bottom: 5px;
        }

        .timeline-content p {
            color: #666;
            font-size: 14px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .status-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="beranda.php">← Kembali ke Beranda</a>
        <a href="admin/login.php">Admin Login</a>
    </div>

    <div class="container">
        <div class="card">
            <h2><i class="fas fa-clipboard-check"></i> Status Pendaftaran</h2>

            <div class="status-header">
                <div class="status-info">
                    <p style="margin-bottom: 10px;"><strong>Nama:</strong> <?php echo $ppdb['nama_lengkap']; ?></p>
                    <p><strong>Kode Pendaftaran:</strong> <?php echo $ppdb['kode_pendaftaran']; ?></p>
                </div>
                <div>
                    <span class="status-badge badge-<?php echo strtolower($ppdb['status']); ?>">
                        <?php echo $ppdb['status']; ?>
                    </span>
                </div>
            </div>

            <h3 style="margin-top: 30px; margin-bottom: 20px;">Informasi Pendaftaran</h3>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">NISN</div>
                    <div class="info-value"><?php echo $ppdb['nisn'] ?? '-'; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo $ppdb['email']; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Asal Sekolah</div>
                    <div class="info-value"><?php echo $ppdb['asal_sekolah'] ?? '-'; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nomor HP</div>
                    <div class="info-value"><?php echo $ppdb['no_hp']; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Pendaftaran</div>
                    <div class="info-value"><?php echo date('d M Y H:i', strtotime($ppdb['tanggal_pendaftaran'])); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status Pembayaran</div>
                    <div class="info-value">
                        <span class="status-badge badge-<?php echo $ppdb['status_pembayaran'] == 'Lunas' ? 'diterima' : 'menunggu'; ?>">
                            <?php echo $ppdb['status_pembayaran']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <?php if ($ppdb['catatan']): ?>
                <div style="background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin: 20px 0;">
                    <h4 style="color: #856404; margin-bottom: 10px;">
                        <i class="fas fa-sticky-note"></i> Catatan dari Admin
                    </h4>
                    <p style="color: #856404;"><?php echo $ppdb['catatan']; ?></p>
                </div>
            <?php endif; ?>

            <h3 style="margin-top: 30px; margin-bottom: 20px;">Timeline Proses Seleksi</h3>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h4>Pendaftaran Diterima</h4>
                        <p><?php echo date('d M Y H:i', strtotime($ppdb['tanggal_pendaftaran'])); ?></p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-content">
                        <h4>Verifikasi Data</h4>
                        <p><?php echo $ppdb['status'] != 'Menunggu' ? 'Selesai' : 'Sedang diproses'; ?></p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-content">
                        <h4>Pengumuman Hasil</h4>
                        <p>05 Agustus 2026</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-content">
                        <h4>Daftar Ulang</h4>
                        <p><?php echo $ppdb['status'] == 'Diterima' ? 'Anda telah diterima' : 'Menunggu hasil seleksi'; ?></p>
                    </div>
                </div>
            </div>

            <?php if ($ppdb['status_pembayaran'] == 'Belum'): ?>
                <div style="background: #f0f8ff; padding: 20px; border-radius: 8px; border-left: 4px solid #17a2b8; margin: 20px 0;">
                    <h4 style="color: #17a2b8; margin-bottom: 10px;">
                        <i class="fas fa-info-circle"></i> Informasi Pembayaran
                    </h4>
                    <p style="color: #666; margin-bottom: 10px;">
                        Silakan lakukan pembayaran biaya pendaftaran sebesar 
                        <strong>Rp <?php echo number_format($pembayaran['nominal_pembayaran'], 0, ',', '.'); ?></strong>
                    </p>
                    <p style="color: #666;">
                        Gunakan kode referensi: <strong><?php echo $ppdb['kode_pendaftaran']; ?></strong>
                    </p>
                </div>
            <?php endif; ?>

            <div class="btn-group">
                <a href="ppdb.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</body>
</html>
