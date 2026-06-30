<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}
require_once __DIR__ . '/../../controller/LowonganController.php';

$lowonganController = new LowonganController();
$result = $lowonganController->tambah();

if ($result) {
    if ($result['status'] == 'success') {
        header('Location: index.php?msg=' . urlencode($result['message']));
        exit();
    }
}

$error = isset($result['message']) ? $result['message'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lowongan - Lowongan Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            background: linear-gradient(180deg, #2c3e50, #4ca1af);
            min-height: 100vh;
            color: white;
            padding: 20px;
        }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); }
        .sidebar a.active { background: rgba(255,255,255,0.3); }
        .navbar-top { background: white; padding: 15px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar" style="width: 220px; min-width: 220px;">
        <div class="text-center mb-4">
            <h5>💼 Lowongan Kerja</h5>
            <small>👋 <?= $_SESSION['nama_lengkap'] ?></small>
        </div>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="index.php">📋 Data Lowongan</a>
        <a href="tambah.php" class="active">➕ Tambah Lowongan</a>
        <a href="../../laporan/export_pdf.php" target="_blank">📄 Laporan PDF</a>
        <a href="../../laporan/export_excel.php">📊 Laporan Excel</a>
        <hr style="border-color: rgba(255,255,255,0.3)">
        <a href="../../controller/logout.php">🚪 Logout</a>
    </div>

    <div class="flex-grow-1">
        <div class="navbar-top d-flex justify-content-between align-items-center">
            <h5 class="mb-0">➕ Tambah Lowongan Baru</h5>
            <span>👤 <?= $_SESSION['nama_lengkap'] ?></span>
        </div>

        <div class="p-4">
            <div class="card p-4" style="border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">

                <?php if ($error): ?>
                    <div class="alert alert-danger">❌ <?= $error ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>🔑 ID Lowongan</label>
                            <input type="text" name="id" class="form-control" placeholder="Contoh: LW009" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🏢 Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" class="form-control" placeholder="Masukkan nama perusahaan" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>💼 Posisi</label>
                            <input type="text" name="posisi" class="form-control" placeholder="Posisi yang dibutuhkan" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>📍 Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Lokasi kerja" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>💰 Gaji</label>
                            <input type="text" name="gaji" class="form-control" placeholder="Contoh: Rp 5.000.000 - Rp 8.000.000" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🎓 Pendidikan</label>
                            <select name="pendidikan" class="form-control" required>
                                <option value="">-- Pilih Pendidikan --</option>
                                <option value="SMA/SMK">SMA/SMK</option>
                                <option value="D3">D3</option>
                                <option value="D3/S1">D3/S1</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🟢 Status</label>
                            <select name="status" class="form-control" required>
                                <option value="Buka">Buka</option>
                                <option value="Tutup">Tutup</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🖼️ Logo Perusahaan (JPG/PNG)</label>
                            <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png">
                        </div>
                        <div class="col-12 mb-3">
                            <label>📝 Deskripsi Pekerjaan</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan deskripsi pekerjaan" required></textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">💾 Simpan Lowongan</button>
                        <a href="index.php" class="btn btn-secondary">❌ Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>