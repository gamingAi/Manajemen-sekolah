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
    header('Location: dashboard.php?page=pembayaran');
    exit();
}

// Get pembayaran data
$query = "SELECT p.*, d.nama_lengkap FROM pembayaran p 
          LEFT JOIN ppdb d ON p.id_ppdb = d.id WHERE p.id = $id";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    header('Location: dashboard.php?page=pembayaran');
    exit();
}

$pembayaran = $result->fetch_assoc();

// Handle verification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = test_input($_POST['status'] ?? 'Terverifikasi');
    $tanggal_pembayaran = test_input($_POST['tanggal_pembayaran'] ?? date('Y-m-d'));
    $metode_pembayaran = test_input($_POST['metode_pembayaran'] ?? '');
    $keterangan = test_input($_POST['keterangan'] ?? '');
    
    $query_update = "UPDATE pembayaran SET status = ?, tanggal_pembayaran = ?, metode_pembayaran = ?, keterangan = ? WHERE id = ?";
    $stmt = $conn->prepare($query_update);
    $stmt->bind_param('ssssi', $status, $tanggal_pembayaran, $metode_pembayaran, $keterangan, $id);
    
    if ($stmt->execute()) {
        // Update status pembayaran di ppdb
        if ($status == 'Terverifikasi') {
            $query_ppdb = "UPDATE ppdb SET status_pembayaran = 'Lunas' WHERE id = ?";
            $stmt_ppdb = $conn->prepare($query_ppdb);
            $stmt_ppdb->bind_param('i', $pembayaran['id_ppdb']);
            $stmt_ppdb->execute();
            $stmt_ppdb->close();
        }
        
        $_SESSION['success_message'] = 'Pembayaran berhasil diverifikasi';
        header('Location: dashboard.php?page=pembayaran');
        exit();
    } else {
        $_SESSION['error_message'] = 'Gagal memverifikasi pembayaran';
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Admin PPDB</title>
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
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card h1 {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .info-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #333;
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

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.2);
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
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

        .btn-secondary:hover {
            background: #d0d0d0;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1><i class="fas fa-check-circle"></i> Verifikasi Pembayaran</h1>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <div class="info-section">
                <div class="info-item">
                    <span class="info-label">Nama Pendaftar:</span>
                    <span class="info-value"><?php echo $pembayaran['nama_lengkap'] ?? 'N/A'; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nominal:</span>
                    <span class="info-value">Rp <?php echo number_format($pembayaran['nominal_pembayaran'], 0, ',', '.'); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status Saat Ini:</span>
                    <span class="info-value">
                        <strong><?php echo $pembayaran['status']; ?></strong>
                    </span>
                </div>
            </div>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="status">Status Pembayaran</label>
                    <select id="status" name="status" required>
                        <option value="Pending" <?php echo $pembayaran['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Terverifikasi" <?php echo $pembayaran['status'] == 'Terverifikasi' ? 'selected' : ''; ?>>Terverifikasi</option>
                        <option value="Gagal" <?php echo $pembayaran['status'] == 'Gagal' ? 'selected' : ''; ?>>Gagal</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_pembayaran">Tanggal Pembayaran</label>
                    <input type="date" id="tanggal_pembayaran" name="tanggal_pembayaran" 
                           value="<?php echo $pembayaran['tanggal_pembayaran'] ?? date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label for="metode_pembayaran">Metode Pembayaran</label>
                    <select id="metode_pembayaran" name="metode_pembayaran">
                        <option value="">Pilih Metode</option>
                        <option value="Transfer Bank" <?php echo $pembayaran['metode_pembayaran'] == 'Transfer Bank' ? 'selected' : ''; ?>>Transfer Bank</option>
                        <option value="E-Wallet" <?php echo $pembayaran['metode_pembayaran'] == 'E-Wallet' ? 'selected' : ''; ?>>E-Wallet</option>
                        <option value="Virtual Account" <?php echo $pembayaran['metode_pembayaran'] == 'Virtual Account' ? 'selected' : ''; ?>>Virtual Account</option>
                        <option value="Tunai" <?php echo $pembayaran['metode_pembayaran'] == 'Tunai' ? 'selected' : ''; ?>>Tunai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan"><?php echo $pembayaran['keterangan'] ?? ''; ?></textarea>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Verifikasi
                    </button>
                    <a href="dashboard.php?page=pembayaran" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
