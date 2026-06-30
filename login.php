<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard.php');
    exit();
}
require_once __DIR__ . '/../../controller/AuthController.php';

$error = '';
$success = '';

$auth = new AuthController();
$result = $auth->login();

if ($result) {
    if ($result['status'] == 'error') $error = $result['message'];
    if ($result['status'] == 'success') $success = $result['message'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lowongan Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #2c3e50, #4ca1af); min-height: 100vh; display: flex; align-items: center; }
        .card { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .btn-login { background: #2c3e50; border: none; color: white; }
        .btn-login:hover { background: #4ca1af; color: white; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h2>💼</h2>
                    <h4>🏢 Portal Lowongan Kerja</h4>
                    <p class="text-muted">🔐 Silakan login untuk melanjutkan</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">❌ <?= $error ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success">✅ <?= $success ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>👤 Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-3">
                        <label>🔒 Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-login w-100">🚀 Login Sekarang</button>
                </form>
                <hr>
                <p class="text-center mb-0">📝 Belum punya akun? <a href="register.php">Registrasi di sini</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>