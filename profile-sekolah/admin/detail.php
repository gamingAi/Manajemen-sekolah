<?php
session_start();
require_once '../koneksi/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id == 0) {
    header('Location: dashboard.php?page=ppdb');
    exit();
}

// Get PPDB data
$query = "SELECT * FROM ppdb WHERE id = $id";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    header('Location: dashboard.php?page=ppdb');
    exit();
}

$ppdb = $result->fetch_assoc();

// Get pembayaran data
$query_pembayaran = "SELECT * FROM pembayaran WHERE id_ppdb = $id";
$result_pembayaran = $conn->query($query_pembayaran);
$pembayaran = $result_pembayaran->fetch_assoc();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = test_input($_POST['status']);
    $catatan = test_input($_POST['catatan']);
    
    $query_update = "UPDATE ppdb SET status = '$status', catatan = '$catatan' WHERE id = $id";
    if ($conn->query($query_update)) {
        $_SESSION['success_message'] = 'Data berhasil diperbarui';
        header('Location: detail.php?id=' . $id);
        exit();
    } else {
        $_SESSION['error_message'] = 'Gagal memperbarui data';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar - Admin PPDB</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-btn {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }

        .content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .info-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            color: #666;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .info-value {
            color: #333;
            font-size: 14px;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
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

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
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

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .sidebar-card {
            margin-bottom: 20px;
        }

        .payment-info {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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

        @media (max-width: 768px) {
            .content {
                grid-template-columns: 1fr;
            }

            .info-group {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-file-alt"></i> Detail Pendaftar</h1>
            <a href="dashboard.php?page=ppdb" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <div class="content">
            <!-- Main Info -->
            <div class="card">
                <h2>Informasi Pendaftar</h2>

                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Kode Pendaftaran</span>
                        <span class="info-value"><?php echo $ppdb['kode_pendaftaran']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">NISN</span>
                        <span class="info-value"><?php echo $ppdb['nisn'] ?? '-'; ?></span>
                    </div>
                </div>

                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value"><?php echo $ppdb['nama_lengkap']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Jenis Kelamin</span>
                        <span class="info-value"><?php echo $ppdb['jenis_kelamin'] ?? '-'; ?></span>
                    </div>
                </div>

                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Tempat Lahir</span>
                        <span class="info-value"><?php echo $ppdb['tempat_lahir'] ?? '-'; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal Lahir</span>
                        <span class="info-value"><?php echo $ppdb['tanggal_lahir'] ? date('d/m/Y', strtotime($ppdb['tanggal_lahir'])) : '-'; ?></span>
                    </div>
                </div>

                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Asal Sekolah</span>
                        <span class="info-value"><?php echo $ppdb['asal_sekolah'] ?? '-'; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nomor HP</span>
                        <span class="info-value"><?php echo $ppdb['no_hp'] ?? '-'; ?></span>
                    </div>
                </div>

                <div class="info-group" style="grid-template-columns: 1fr;">
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value"><?php echo $ppdb['email'] ?? '-'; ?></span>
                    </div>
                </div>

                <div class="info-group" style="grid-template-columns: 1fr;">
                    <div class="info-item">
                        <span class="info-label">Alamat Lengkap</span>
                        <span class="info-value"><?php echo $ppdb['alamat_lengkap'] ?? '-'; ?></span>
                    </div>
                </div>

                <hr style="margin: 20px 0; border: none; border-top: 1px solid #ddd;">

                <h3 style="margin-bottom: 15px;">Informasi Orang Tua</h3>

                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Nama Ayah</span>
                        <span class="info-value"><?php echo $ppdb['nama_ayah'] ?? '-'; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nama Ibu Kandung</span>
                        <span class="info-value"><?php echo $ppdb['nama_ibu_kandung'] ?? '-'; ?></span>
                    </div>
                </div>

                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Pekerjaan Ayah</span>
                        <span class="info-value"><?php echo $ppdb['pekerjaan_ayah'] ?? '-'; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Pekerjaan Ibu</span>
                        <span class="info-value"><?php echo $ppdb['pekerjaan_ibu'] ?? '-'; ?></span>
                    </div>
                </div>

                <div class="info-group" style="grid-template-columns: 1fr;">
                    <div class="info-item">
                        <span class="info-label">Penghasilan Bulanan</span>
                        <span class="info-value"><?php echo $ppdb['penghasilan_bulanan'] ?? '-'; ?></span>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Status Update -->
                <div class="card sidebar-card">
                    <h2>Update Status</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="Menunggu" <?php echo $ppdb['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="Diterima" <?php echo $ppdb['status'] == 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                                <option value="Ditolak" <?php echo $ppdb['status'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" rows="4"><?php echo $ppdb['catatan'] ?? ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>

                <!-- Current Status -->
                <div class="card sidebar-card">
                    <h2>Status Saat Ini</h2>
                    <p style="margin-bottom: 10px;">
                        <span class="status-badge badge-<?php echo strtolower($ppdb['status']); ?>">
                            <?php echo $ppdb['status']; ?>
                        </span>
                    </p>
                    <p style="font-size: 12px; color: #999;">
                        Terdaftar: <?php echo date('d M Y H:i', strtotime($ppdb['tanggal_pendaftaran'])); ?>
                    </p>
                </div>

                <!-- Payment Info -->
                <div class="card sidebar-card">
                    <h2>Informasi Pembayaran</h2>
                    <div class="payment-info">
                        <?php if ($pembayaran): ?>
                            <p style="margin-bottom: 10px;">
                                <strong>Status:</strong> 
                                <span class="status-badge badge-<?php echo strtolower($pembayaran['status']); ?>">
                                    <?php echo $pembayaran['status']; ?>
                                </span>
                            </p>
                            <p style="margin-bottom: 10px;">
                                <strong>Nominal:</strong> Rp <?php echo number_format($pembayaran['nominal_pembayaran'], 0, ',', '.'); ?>
                            </p>
                            <p style="margin-bottom: 10px;">
                                <strong>Metode:</strong> <?php echo $pembayaran['metode_pembayaran'] ?? '-'; ?>
                            </p>
                            <p style="margin-bottom: 0;">
                                <strong>Tanggal:</strong> <?php echo $pembayaran['tanggal_pembayaran'] ? date('d/m/Y', strtotime($pembayaran['tanggal_pembayaran'])) : '-'; ?>
                            </p>
                            <a href="verifikasi_pembayaran.php?id=<?php echo $pembayaran['id']; ?>" class="btn btn-primary" style="margin-top: 10px; width: 100%; text-align: center;">Verifikasi Pembayaran</a>
                        <?php else: ?>
                            <p>Belum ada data pembayaran</p>
                            <a href="dashboard.php?page=pembayaran" class="btn btn-primary" style="margin-top: 10px; width: 100%; text-align: center;">Lihat Pembayaran</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
