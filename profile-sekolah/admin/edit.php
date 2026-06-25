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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
    
    $query_update = "UPDATE ppdb SET 
                    nama_lengkap = ?, nisn = ?, tempat_lahir = ?, tanggal_lahir = ?,
                    jenis_kelamin = ?, asal_sekolah = ?, alamat_lengkap = ?, no_hp = ?,
                    email = ?, nama_ayah = ?, nama_ibu_kandung = ?, pekerjaan_ayah = ?,
                    pekerjaan_ibu = ?, penghasilan_bulanan = ?
                    WHERE id = ?";
    
    $stmt = $conn->prepare($query_update);
    $stmt->bind_param('ssssssssssssssi',
        $nama_lengkap, $nisn, $tempat_lahir, $tanggal_lahir, $jenis_kelamin,
        $asal_sekolah, $alamat_lengkap, $no_hp, $email, $nama_ayah,
        $nama_ibu_kandung, $pekerjaan_ayah, $pekerjaan_ibu, $penghasilan_bulanan, $id
    );
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Data berhasil diperbarui';
        header('Location: detail.php?id=' . $id);
        exit();
    } else {
        $_SESSION['error_message'] = 'Gagal memperbarui data';
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pendaftar - Admin PPDB</title>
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
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .back-btn {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.2);
        }

        .form-group-full {
            grid-column: 1 / -1;
        }

        .form-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }

        .form-section h3 {
            margin-bottom: 20px;
            color: #333;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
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

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-edit"></i> Edit Data Pendaftar</h1>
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

        <div class="card">
            <h2>Informasi Pendaftar</h2>

            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap *</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" 
                               value="<?php echo $ppdb['nama_lengkap']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nisn">NISN *</label>
                        <input type="text" id="nisn" name="nisn" 
                               value="<?php echo $ppdb['nisn'] ?? ''; ?>" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" 
                               value="<?php echo $ppdb['tempat_lahir'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" 
                               value="<?php echo $ppdb['tanggal_lahir'] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" <?php echo $ppdb['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php echo $ppdb['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="asal_sekolah">Asal Sekolah</label>
                        <input type="text" id="asal_sekolah" name="asal_sekolah" 
                               value="<?php echo $ppdb['asal_sekolah'] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo $ppdb['email'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="no_hp">Nomor HP *</label>
                        <input type="text" id="no_hp" name="no_hp" 
                               value="<?php echo $ppdb['no_hp'] ?? ''; ?>" required>
                    </div>
                </div>

                <div class="form-grid form-group-full">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="alamat_lengkap">Alamat Lengkap</label>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="4"><?php echo $ppdb['alamat_lengkap'] ?? ''; ?></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Informasi Orang Tua</h3>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nama_ayah">Nama Ayah</label>
                            <input type="text" id="nama_ayah" name="nama_ayah" 
                                   value="<?php echo $ppdb['nama_ayah'] ?? ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="nama_ibu_kandung">Nama Ibu Kandung</label>
                            <input type="text" id="nama_ibu_kandung" name="nama_ibu_kandung" 
                                   value="<?php echo $ppdb['nama_ibu_kandung'] ?? ''; ?>">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                            <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" 
                                   value="<?php echo $ppdb['pekerjaan_ayah'] ?? ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                            <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" 
                                   value="<?php echo $ppdb['pekerjaan_ibu'] ?? ''; ?>">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="penghasilan_bulanan">Penghasilan Bulanan</label>
                            <select id="penghasilan_bulanan" name="penghasilan_bulanan">
                                <option value="">Pilih Penghasilan</option>
                                <option value="< 1 Juta" <?php echo $ppdb['penghasilan_bulanan'] == '< 1 Juta' ? 'selected' : ''; ?>>< 1 Juta</option>
                                <option value="1 - 3 Juta" <?php echo $ppdb['penghasilan_bulanan'] == '1 - 3 Juta' ? 'selected' : ''; ?>>1 - 3 Juta</option>
                                <option value="3 - 5 Juta" <?php echo $ppdb['penghasilan_bulanan'] == '3 - 5 Juta' ? 'selected' : ''; ?>>3 - 5 Juta</option>
                                <option value="> 5 Juta" <?php echo $ppdb['penghasilan_bulanan'] == '> 5 Juta' ? 'selected' : ''; ?>> 5 Juta</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="detail.php?id=<?php echo $id; ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
