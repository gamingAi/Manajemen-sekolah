<?php
session_start();
require_once '../koneksi/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_login'])) {
    header('Location: login.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id == 0 || $id == $_SESSION['admin_id']) {
    $_SESSION['error_message'] = 'Tidak bisa menghapus admin ini';
    header('Location: manage_admin.php');
    exit();
}

// Delete admin
$query = "DELETE FROM admin WHERE id = $id";

if ($conn->query($query)) {
    $_SESSION['success_message'] = 'Admin berhasil dihapus';
} else {
    $_SESSION['error_message'] = 'Gagal menghapus admin';
}

header('Location: manage_admin.php');
exit();
?>
