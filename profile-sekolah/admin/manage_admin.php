<?php
// File ini menunjukkan cara mengelola user admin
// Bisa dipanggil langsung atau dijadikan fitur di dashboard

session_start();
require_once '../koneksi/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit();
}

$success_message = '';
$error_message = '';

// Handle add new admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_admin'])) {
    $username = test_input($_POST['username'] ?? '');
    $password = test_input($_POST['password'] ?? '');
    $email = test_input($_POST['email'] ?? '');
    $nama_lengkap = test_input($_POST['nama_lengkap'] ?? '');
    
    // Validasi
    if (empty($username) || empty($password) || empty($nama_lengkap)) {
        $error_message = 'Username, password, dan nama lengkap harus diisi';
    } else if (strlen($password) < 6) {
        $error_message = 'Password minimal 6 karakter';
    } else {
        // Hash password dengan bcrypt
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Check if username already exists
        $query_check = "SELECT id FROM admin WHERE username = ?";
        $stmt_check = $conn->prepare($query_check);
        $stmt_check->bind_param('s', $username);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        
        if ($result_check->num_rows > 0) {
            $error_message = 'Username sudah terdaftar';
        } else {
            // Insert admin baru
            $query = "INSERT INTO admin (username, password, email, nama_lengkap) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('ssss', $username, $hashed_password, $email, $nama_lengkap);
            
            if ($stmt->execute()) {
                $success_message = 'Admin baru berhasil ditambahkan';
                $_POST = []; // Clear form
            } else {
                $error_message = 'Gagal menambahkan admin: ' . $conn->error;
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
}

// Get all admins
$query_admins = "SELECT * FROM admin ORDER BY created_at DESC";
$result_admins = $conn->query($query_admins);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin - Dashboard</title>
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
            max-width: 1000px;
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

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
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

        .form-group input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.2);
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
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

        .btn-danger {
            background: #dc3545;
            color: white;
            font-size: 12px;
            padding: 5px 10px;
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #f5f6fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #ddd;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        .back-btn {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background: #d4edda;
            color: #155724;
        }

        @media (max-width: 768px) {
            .form-grid {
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
            <h1><i class="fas fa-users-cog"></i> Kelola Admin</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Form Tambah Admin -->
        <div class="card">
            <h2>Tambah Admin Baru</h2>

            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" 
                               placeholder="Masukkan username" required 
                               value="<?php echo $_POST['username'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" 
                               placeholder="Minimum 6 karakter" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap *</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" 
                               placeholder="Masukkan nama lengkap" required
                               value="<?php echo $_POST['nama_lengkap'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               placeholder="Masukkan email (opsional)"
                               value="<?php echo $_POST['email'] ?? ''; ?>">
                    </div>
                </div>

                <button type="submit" name="add_admin" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Admin
                </button>
            </form>
        </div>

        <!-- Daftar Admin -->
        <div class="card">
            <h2>Daftar Admin</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Terdaftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($result_admins->num_rows > 0) {
                        while ($admin = $result_admins->fetch_assoc()) {
                            $is_current = ($admin['id'] == $_SESSION['admin_id']);
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $admin['username']; ?></td>
                                <td><?php echo $admin['nama_lengkap']; ?></td>
                                <td><?php echo $admin['email'] ?? '-'; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($admin['created_at'])); ?></td>
                                <td>
                                    <span class="status-badge badge-active">
                                        <i class="fas fa-check"></i> Aktif
                                    </span>
                                </td>
                                <td>
                                    <?php if (!$is_current): ?>
                                        <a href="delete_admin.php?id=<?php echo $admin['id']; ?>" 
                                           class="btn btn-danger"
                                           onclick="return confirm('Yakin ingin hapus admin ini?')">
                                            Hapus
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #999; font-size: 12px;">Admin Anda</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #999;">Tidak ada admin</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
