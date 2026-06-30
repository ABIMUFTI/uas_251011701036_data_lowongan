<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}
require_once __DIR__ . '/../../controller/LowonganController.php';

$lowonganController = new LowonganController();

$id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id)) {
    header('Location: index.php?err=ID tidak valid!');
    exit();
}

$result = $lowonganController->hapus($id);

if ($result['status'] == 'success') {
    header('Location: index.php?msg=' . urlencode($result['message']));
} else {
    header('Location: index.php?err=' . urlencode($result['message']));
}
exit();
?>