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

// Delete PPDB and related records
$query_delete = "DELETE FROM ppdb WHERE id = $id";

if ($conn->query($query_delete)) {
    $_SESSION['success_message'] = 'Data pendaftar berhasil dihapus';
    header('Location: dashboard.php?page=ppdb');
    exit();
} else {
    $_SESSION['error_message'] = 'Gagal menghapus data pendaftar';
    header('Location: dashboard.php?page=ppdb');
    exit();
}
?>
