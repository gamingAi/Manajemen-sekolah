<?php
session_start();
require_once 'koneksi/config.php';

$kode_pendaftaran = isset($_GET['code']) ? test_input($_GET['code']) : '';

if ($kode_pendaftaran) {
    $query = "SELECT * FROM ppdb WHERE kode_pendaftaran = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $kode_pendaftaran);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $ppdb = $result->fetch_assoc();
        $id_ppdb = $ppdb['id'];
        
        $query_pembayaran = "SELECT * FROM pembayaran WHERE id_ppdb = ?";
        $stmt_pembayaran = $conn->prepare($query_pembayaran);
        $stmt_pembayaran->bind_param('i', $id_ppdb);
        $stmt_pembayaran->execute();
        $result_pembayaran = $stmt_pembayaran->get_result();
        $pembayaran = $result_pembayaran->fetch_assoc();
    } else {
        $ppdb = null;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pendaftaran PPDB</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .navbar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            padding: 40px;
            text-align: center;
            margin-top: 80px;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 40px;
            animation: bounce 0.6s ease-in-out;
        }

        @keyframes bounce {
            0% {
                transform: scale(0);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .info-box {
            background: #f5f6fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: left;
            border-left: 4px solid #667eea;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #666;
            font-weight: 600;
        }

        .info-value {
            color: #333;
            font-weight: 500;
        }

        .code-box {
            background: #fff3cd;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            border: 2px solid #ffc107;
        }

        .code-label {
            color: #666;
            font-size: 12px;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .code-value {
            color: #333;
            font-size: 24px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            word-break: break-all;
        }

        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 12px;
        }

        .copy-btn:hover {
            background: #764ba2;
        }

        .payment-section {
            background: #f0f8ff;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #17a2b8;
        }

        .payment-section h3 {
            color: #17a2b8;
            margin-bottom: 10px;
        }

        .payment-section p {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .nominal-pembayaran {
            font-size: 20px;
            font-weight: 700;
            color: #17a2b8;
            margin: 15px 0;
        }

        .steps {
            text-align: left;
            margin: 20px 0;
        }

        .step {
            padding: 10px 0;
            color: #666;
            font-size: 14px;
        }

        .step strong {
            color: #333;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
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

        .btn-secondary:hover {
            background: #d0d0d0;
        }

        .no-data {
            color: #999;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="beranda.php">← Kembali ke Beranda</a>
        <a href="admin/login.php">Admin Login</a>
    </div>

    <div class="container">
        <?php if (isset($ppdb) && $ppdb): ?>
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>

            <h1>Pendaftaran Berhasil!</h1>
            <p class="subtitle">Terima kasih telah mendaftar di SMA Harapan Bangsa</p>

            <div class="code-box">
                <div class="code-label">Kode Pendaftaran Anda</div>
                <div class="code-value"><?php echo $ppdb['kode_pendaftaran']; ?></div>
                <button class="copy-btn" onclick="copyToClipboard('<?php echo $ppdb['kode_pendaftaran']; ?>')">
                    <i class="fas fa-copy"></i> Salin Kode
                </button>
            </div>

            <div class="info-box">
                <div class="info-item">
                    <span class="info-label">Nama</span>
                    <span class="info-value"><?php echo $ppdb['nama_lengkap']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">NISN</span>
                    <span class="info-value"><?php echo $ppdb['nisn'] ?? '-'; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?php echo $ppdb['email']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">No. HP</span>
                    <span class="info-value"><?php echo $ppdb['no_hp']; ?></span>
                </div>
            </div>

            <div class="payment-section">
                <h3><i class="fas fa-money-bill"></i> Informasi Pembayaran</h3>
                <p>Mohon untuk melakukan pembayaran biaya pendaftaran sesuai dengan nominal berikut:</p>
                <div class="nominal-pembayaran">
                    Rp <?php echo number_format($pembayaran['nominal_pembayaran'], 0, ',', '.'); ?>
                </div>
                
                <p><strong>Cara Pembayaran:</strong></p>
                <div class="steps">
                    <div class="step">
                        <strong>1. Virtual Account:</strong> Hubungi sekolah untuk mendapatkan nomor rekening virtual
                    </div>
                    <div class="step">
                        <strong>2. Transfer Bank:</strong> Gunakan nomor akun yang diberikan
                    </div>
                    <div class="step">
                        <strong>3. E-Wallet:</strong> Kontak bagian administrasi untuk opsi pembayaran e-wallet
                    </div>
                    <div class="step">
                        <strong>4. Tunai:</strong> Datang langsung ke sekolah pada jam kerja
                    </div>
                </div>

                <p style="margin-top: 15px; font-size: 12px; color: #666;">
                    <i class="fas fa-info-circle"></i> 
                    Gunakan <strong><?php echo $ppdb['kode_pendaftaran']; ?></strong> sebagai kode referensi pembayaran Anda
                </p>
            </div>

            <div class="btn-group">
                <a href="status-ppdb.php?code=<?php echo $ppdb['kode_pendaftaran']; ?>" class="btn btn-primary">
                    <i class="fas fa-eye"></i> Lihat Status
                </a>
                <a href="ppdb.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Kembali ke PPDB
                </a>
            </div>

        <?php else: ?>
            <div class="no-data">
                <p><i class="fas fa-exclamation-triangle"></i></p>
                <p>Kode pendaftaran tidak ditemukan</p>
                <p style="margin-top: 20px;">
                    <a href="ppdb.php" class="btn btn-primary">Kembali ke PPDB</a>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Kode pendaftaran berhasil disalin!');
            }).catch(err => {
                console.error('Gagal menyalin:', err);
            });
        }
    </script>
</body>
</html>
