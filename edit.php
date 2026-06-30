<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}
require_once __DIR__ . '/../../controller/LowonganController.php';

$lowonganController = new LowonganController();

$id = isset($_GET['id']) ? $_GET['id'] : '';
$lowongan = $lowonganController->detail($id);

if (!$lowongan) {
    header('Location: index.php?err=Data lowongan tidak ditemukan!');
    exit();
}

$result = $lowonganController->update();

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
    <title>Edit Lowongan - Lowongan Kerja</title>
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
        <a href="index.php" class="active">📋 Data Lowongan</a>
        <a href="tambah.php">➕ Tambah Lowongan</a>
        <a href="../../laporan/export_pdf.php" target="_blank">📄 Laporan PDF</a>
        <a href="../../laporan/export_excel.php">📊 Laporan Excel</a>
        <hr style="border-color: rgba(255,255,255,0.3)">
        <a href="../../controller/logout.php">🚪 Logout</a>
    </div>

    <div class="flex-grow-1">
        <div class="navbar-top d-flex justify-content-between align-items-center">
            <h5 class="mb-0">✏️ Edit Lowongan</h5>
            <span>👤 <?= $_SESSION['nama_lengkap'] ?></span>
        </div>

        <div class="p-4">
            <div class="card p-4" style="border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">

                <?php if ($error): ?>
                    <div class="alert alert-danger">❌ <?= $error ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $lowongan['id'] ?>">
                    <input type="hidden" name="logo_lama" value="<?= $lowongan['logo'] ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>🔑 ID Lowongan</label>
                            <input type="text" class="form-control" value="<?= $lowongan['id'] ?>" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🏢 Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" class="form-control" value="<?= $lowongan['nama_perusahaan'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>💼 Posisi</label>
                            <input type="text" name="posisi" class="form-control" value="<?= $lowongan['posisi'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>📍 Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?= $lowongan['lokasi'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>💰 Gaji</label>
                            <input type="text" name="gaji" class="form-control" value="<?= $lowongan['gaji'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🎓 Pendidikan</label>
                            <select name="pendidikan" class="form-control" required>
                                <option value="SMA/SMK" <?= $lowongan['pendidikan'] == 'SMA/SMK' ? 'selected' : '' ?>>SMA/SMK</option>
                                <option value="D3" <?= $lowongan['pendidikan'] == 'D3' ? 'selected' : '' ?>>D3</option>
                                <option value="D3/S1" <?= $lowongan['pendidikan'] == 'D3/S1' ? 'selected' : '' ?>>D3/S1</option>
                                <option value="S1" <?= $lowongan['pendidikan'] == 'S1' ? 'selected' : '' ?>>S1</option>
                                <option value="S2" <?= $lowongan['pendidikan'] == 'S2' ? 'selected' : '' ?>>S2</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🟢 Status</label>
                            <select name="status" class="form-control" required>
                                <option value="Buka" <?= $lowongan['status'] == 'Buka' ? 'selected' : '' ?>>Buka</option>
                                <option value="Tutup" <?= $lowongan['status'] == 'Tutup' ? 'selected' : '' ?>>Tutup</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>🖼️ Logo Perusahaan (JPG/PNG)</label>
                            <?php if ($lowongan['logo']): ?>
                                <div class="mb-2">
                                    <img src="../../uploads/logos/<?= $lowongan['logo'] ?>" width="80" style="border-radius:5px;">
                                    <small class="text-muted d-block">Logo saat ini</small>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah logo</small>
                        </div>
                        <div class="col-12 mb-3">
                            <label>📝 Deskripsi Pekerjaan</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required><?= $lowongan['deskripsi'] ?></textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">💾 Update Lowongan</button>
                        <a href="index.php" class="btn btn-secondary">❌ Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>