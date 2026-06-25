<?php
session_start();
require_once '../koneksi/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit();
}

$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$search = isset($_GET['search']) ? test_input($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? test_input($_GET['status']) : '';

// Get statistics
$query_total = "SELECT COUNT(*) as total FROM ppdb";
$result_total = $conn->query($query_total);
$total_pendaftar = $result_total->fetch_assoc()['total'];

$query_diterima = "SELECT COUNT(*) as total FROM ppdb WHERE status = 'Diterima'";
$result_diterima = $conn->query($query_diterima);
$total_diterima = $result_diterima->fetch_assoc()['total'];

$query_lunas = "SELECT COUNT(*) as total FROM pembayaran WHERE status = 'Terverifikasi'";
$result_lunas = $conn->query($query_lunas);
$total_lunas = $result_lunas->fetch_assoc()['total'];

$query_pending = "SELECT COUNT(*) as total FROM ppdb WHERE status = 'Menunggu'";
$result_pending = $conn->query($query_pending);
$total_pending = $result_pending->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB</title>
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

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 12px;
            opacity: 0.8;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
            font-size: 14px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar-menu a i {
            margin-right: 10px;
            width: 20px;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
        }

        .logout-btn {
            width: 100%;
            padding: 10px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 24px;
            color: #333;
        }

        .user-info {
            text-align: right;
        }

        .user-info p {
            font-size: 14px;
            color: #666;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin-right: 20px;
        }

        .stat-card.diterima .stat-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-card.pembayaran .stat-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card.pending .stat-icon {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-info h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .stat-info .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #333;
        }

        /* Table Section */
        .content-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 20px;
        }

        .search-filter {
            display: flex;
            gap: 10px;
        }

        .search-filter input,
        .search-filter select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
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

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background-color: #f5f6fa;
        }

        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        table tr:hover {
            background-color: #f9f9f9;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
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

        .badge-gagal {
            background: #ffcccc;
            color: #c0392b;
        }

        .badge-terverifikasi {
            background: #a8e6cf;
            color: #27ae60;
        }

        .badge-pending {
            background: #ffeaa7;
            color: #d63031;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            table {
                font-size: 12px;
            }

            table th, table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Admin PPDB</h2>
                <p>SMA Harapan Bangsa</p>
            </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="?page=dashboard" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="?page=ppdb" class="<?php echo $current_page == 'ppdb' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Data Pendaftar
                    </a>
                </li>
                <li>
                    <a href="?page=pembayaran" class="<?php echo $current_page == 'pembayaran' ? 'active' : ''; ?>">
                        <i class="fas fa-money-bill"></i> Pembayaran
                    </a>
                </li>
                <li>
                    <a href="?page=verifikasi" class="<?php echo $current_page == 'verifikasi' ? 'active' : ''; ?>">
                        <i class="fas fa-check-circle"></i> Verifikasi
                    </a>
                </li>
                <li>
                    <a href="?page=laporan" class="<?php echo $current_page == 'laporan' ? 'active' : ''; ?>">
                        <i class="fas fa-file-pdf"></i> Laporan
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <p style="font-size: 12px; margin-bottom: 10px;">Masuk sebagai: <br><strong><?php echo $_SESSION['admin_nama']; ?></strong></p>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard Admin PPDB</h1>
                <div class="user-info">
                    <p>Selamat datang, <strong><?php echo $_SESSION['admin_nama']; ?></strong></p>
                    <p><?php echo date('d M Y'); ?></p>
                </div>
            </div>

            <?php if ($current_page == 'dashboard'): ?>

                <!-- Statistics -->
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Total Pendaftar</h3>
                            <div class="stat-number"><?php echo $total_pendaftar; ?></div>
                        </div>
                    </div>

                    <div class="stat-card diterima">
                        <div class="stat-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Diterima</h3>
                            <div class="stat-number"><?php echo $total_diterima; ?></div>
                        </div>
                    </div>

                    <div class="stat-card pembayaran">
                        <div class="stat-icon">
                            <i class="fas fa-money-bill"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Pembayaran Terverifikasi</h3>
                            <div class="stat-number"><?php echo $total_lunas; ?></div>
                        </div>
                    </div>

                    <div class="stat-card pending">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Menunggu Verifikasi</h3>
                            <div class="stat-number"><?php echo $total_pending; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Data -->
                <div class="content-section">
                    <div class="section-header">
                        <h2>Pendaftar Terbaru</h2>
                        <a href="?page=ppdb" class="btn btn-primary">Lihat Semua Data</a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pendaftaran</th>
                                <th>Nama</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM ppdb ORDER BY tanggal_pendaftaran DESC LIMIT 10";
                            $result = $conn->query($query);
                            $no = 1;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['kode_pendaftaran']; ?></td>
                                        <td><?php echo $row['nama_lengkap']; ?></td>
                                        <td><?php echo $row['nisn'] ?? '-'; ?></td>
                                        <td><?php echo $row['asal_sekolah'] ?? '-'; ?></td>
                                        <td><span class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                                        <td><span class="badge badge-<?php echo $row['status_pembayaran'] == 'Lunas' ? 'terverifikasi' : 'pending'; ?>"><?php echo $row['status_pembayaran']; ?></span></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pendaftaran'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="9" class="no-data">Belum ada data pendaftar</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($current_page == 'ppdb'): ?>

                <div class="content-section">
                    <div class="section-header">
                        <h2>Data Pendaftar PPDB</h2>
                        <div class="search-filter">
                            <form method="GET" action="" style="display: flex; gap: 10px;">
                                <input type="hidden" name="page" value="ppdb">
                                <input type="text" name="search" placeholder="Cari nama atau NISN..." value="<?php echo $search; ?>">
                                <select name="status">
                                    <option value="">Semua Status</option>
                                    <option value="Menunggu" <?php echo $status_filter == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                    <option value="Diterima" <?php echo $status_filter == 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                                    <option value="Ditolak" <?php echo $status_filter == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                <a href="export.php" class="btn btn-success btn-sm">Export Excel</a>
                            </form>
                        </div>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM ppdb WHERE 1=1";
                            if ($search) {
                                $query .= " AND (nama_lengkap LIKE '%$search%' OR nisn LIKE '%$search%')";
                            }
                            if ($status_filter) {
                                $query .= " AND status = '$status_filter'";
                            }
                            $query .= " ORDER BY tanggal_pendaftaran DESC";

                            $result = $conn->query($query);
                            $no = 1;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['kode_pendaftaran']; ?></td>
                                        <td><?php echo $row['nama_lengkap']; ?></td>
                                        <td><?php echo $row['nisn'] ?? '-'; ?></td>
                                        <td><?php echo $row['asal_sekolah'] ?? '-'; ?></td>
                                        <td><span class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                                        <td><span class="badge badge-<?php echo $row['status_pembayaran'] == 'Lunas' ? 'terverifikasi' : 'pending'; ?>"><?php echo $row['status_pembayaran']; ?></span></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pendaftaran'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="9" class="no-data">Tidak ada data ditemukan</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($current_page == 'pembayaran'): ?>

                <div class="content-section">
                    <div class="section-header">
                        <h2>Data Pembayaran</h2>
                        <div class="search-filter">
                            <form method="GET" action="" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                                <input type="hidden" name="page" value="pembayaran">
                                <select name="status">
                                    <option value="">Semua Status</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Terverifikasi">Terverifikasi</option>
                                    <option value="Gagal">Gagal</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                            </form>
                        </div>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pendaftar</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $status_pembayaran = isset($_GET['status']) ? test_input($_GET['status']) : '';
                            $query = "SELECT p.*, d.nama_lengkap FROM pembayaran p 
                                    LEFT JOIN ppdb d ON p.id_ppdb = d.id WHERE 1=1";
                            if ($status_pembayaran) {
                                $query .= " AND p.status = '$status_pembayaran'";
                            }
                            $query .= " ORDER BY p.created_at DESC";

                            $result = $conn->query($query);
                            $no = 1;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['nama_lengkap'] ?? 'N/A'; ?></td>
                                        <td>Rp <?php echo number_format($row['nominal_pembayaran'], 0, ',', '.'); ?></td>
                                        <td><?php echo $row['metode_pembayaran'] ?? '-'; ?></td>
                                        <td><span class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                                        <td><?php echo $row['tanggal_pembayaran'] ? date('d/m/Y', strtotime($row['tanggal_pembayaran'])) : '-'; ?></td>
                                        <td>
                                            <a href="verifikasi_pembayaran.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Verifikasi</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="7" class="no-data">Tidak ada data pembayaran</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($current_page == 'verifikasi'): ?>

                <div class="content-section">
                    <div class="section-header">
                        <h2>Verifikasi Pembayaran</h2>
                        <a href="?page=pembayaran" class="btn btn-warning">Kembali ke Pembayaran</a>
                    </div>
                    <div class="search-filter">
                        <form method="GET" action="" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                            <input type="hidden" name="page" value="verifikasi">
                            <input type="text" name="search" placeholder="Cari nama atau kode pendaftaran..." value="<?php echo $search; ?>">
                            <select name="status">
                                <option value="">Semua Status</option>
                                <option value="Pending" <?php echo $status_filter == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Gagal" <?php echo $status_filter == 'Gagal' ? 'selected' : ''; ?>>Gagal</option>
                                <option value="Terverifikasi" <?php echo $status_filter == 'Terverifikasi' ? 'selected' : ''; ?>>Terverifikasi</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        </form>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pendaftar</th>
                                <th>Kode Pendaftaran</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT p.*, d.nama_lengkap, d.kode_pendaftaran FROM pembayaran p 
                                    LEFT JOIN ppdb d ON p.id_ppdb = d.id WHERE 1=1";
                            if ($search) {
                                $query .= " AND (d.nama_lengkap LIKE '%$search%' OR d.kode_pendaftaran LIKE '%$search%')";
                            }
                            if ($status_filter) {
                                $query .= " AND p.status = '$status_filter'";
                            }
                            $query .= " ORDER BY p.created_at DESC";

                            $result = $conn->query($query);
                            $no = 1;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['nama_lengkap'] ?? 'N/A'; ?></td>
                                        <td><?php echo $row['kode_pendaftaran'] ?? '-'; ?></td>
                                        <td>Rp <?php echo number_format($row['nominal_pembayaran'], 0, ',', '.'); ?></td>
                                        <td><span class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                                        <td><?php echo $row['tanggal_pembayaran'] ? date('d/m/Y', strtotime($row['tanggal_pembayaran'])) : '-'; ?></td>
                                        <td>
                                            <a href="verifikasi_pembayaran.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Verifikasi</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="7" class="no-data">Tidak ada data untuk diverifikasi</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($current_page == 'laporan'): ?>

                <div class="content-section">
                    <div class="section-header">
                        <h2>Laporan PPDB</h2>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                            <a href="export.php" class="btn btn-success">Export Excel</a>
                            <a href="?page=dashboard" class="btn btn-info">Kembali ke Dashboard</a>
                        </div>
                    </div>

                    <?php
                    $laporan_ppdb = $conn->query("SELECT COUNT(*) AS total FROM ppdb")->fetch_assoc()['total'];
                    $laporan_diterima = $conn->query("SELECT COUNT(*) AS total FROM ppdb WHERE status = 'Diterima'")->fetch_assoc()['total'];
                    $laporan_ditolak = $conn->query("SELECT COUNT(*) AS total FROM ppdb WHERE status = 'Ditolak'")->fetch_assoc()['total'];
                    $laporan_menunggu = $conn->query("SELECT COUNT(*) AS total FROM ppdb WHERE status = 'Menunggu'")->fetch_assoc()['total'];
                    $laporan_lunas = $conn->query("SELECT COUNT(*) AS total FROM pembayaran WHERE status = 'Terverifikasi'")->fetch_assoc()['total'];
                    $laporan_pending = $conn->query("SELECT COUNT(*) AS total FROM pembayaran WHERE status = 'Pending'")->fetch_assoc()['total'];
                    $laporan_gagal = $conn->query("SELECT COUNT(*) AS total FROM pembayaran WHERE status = 'Gagal'")->fetch_assoc()['total'];
                    ?>

                    <div class="stats-container">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                            <div class="stat-info">
                                <h3>Total Pendaftar</h3>
                                <div class="stat-number"><?php echo $laporan_ppdb; ?></div>
                            </div>
                        </div>
                        <div class="stat-card diterima">
                            <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                            <div class="stat-info">
                                <h3>Diterima</h3>
                                <div class="stat-number"><?php echo $laporan_diterima; ?></div>
                            </div>
                        </div>
                        <div class="stat-card pending">
                            <div class="stat-icon"><i class="fas fa-user-clock"></i></div>
                            <div class="stat-info">
                                <h3>Menunggu</h3>
                                <div class="stat-number"><?php echo $laporan_menunggu; ?></div>
                            </div>
                        </div>
                        <div class="stat-card diterima">
                            <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                            <div class="stat-info">
                                <h3>Pembayaran Lunas</h3>
                                <div class="stat-number"><?php echo $laporan_lunas; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="content-section" style="margin-top: 20px;">
                        <h2>Ringkasan Pembayaran</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Status Pembayaran</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Terverifikasi</td>
                                    <td><?php echo $laporan_lunas; ?></td>
                                </tr>
                                <tr>
                                    <td>Pending</td>
                                    <td><?php echo $laporan_pending; ?></td>
                                </tr>
                                <tr>
                                    <td>Gagal</td>
                                    <td><?php echo $laporan_gagal; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="content-section" style="margin-top: 20px;">
                        <h2>10 Pendaftar Terbaru</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Kode</th>
                                    <th>Status</th>
                                    <th>Pembayaran</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $laporan_rows = $conn->query("SELECT * FROM ppdb ORDER BY tanggal_pendaftaran DESC LIMIT 10");
                                $no = 1;
                                if ($laporan_rows->num_rows > 0) {
                                    while ($row = $laporan_rows->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '<td>' . $no++ . '</td>';
                                        echo '<td>' . htmlspecialchars($row['nama_lengkap']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['kode_pendaftaran']) . '</td>';
                                        echo '<td><span class="badge badge-' . strtolower($row['status']) . '">' . $row['status'] . '</span></td>';
                                        echo '<td><span class="badge badge-' . ($row['status_pembayaran'] == 'Lunas' ? 'terverifikasi' : 'pending') . '">' . $row['status_pembayaran'] . '</span></td>';
                                        echo '<td>' . date('d/m/Y', strtotime($row['tanggal_pendaftaran'])) . '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="6" class="no-data">Belum ada data pendaftar</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php else: ?>
                <div class="content-section">
                    <div class="no-data">
                        <p>Fitur ini sedang dalam pengembangan</p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
