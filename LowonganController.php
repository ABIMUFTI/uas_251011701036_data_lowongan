<?php
require_once __DIR__ . '/../model/LowonganModel.php';

class LowonganController {
    private $lowonganModel;

    public function __construct() {
        $this->lowonganModel = new LowonganModel();
    }

    public function index() {
        if (isset($_GET['search']) && !empty($_GET['search'])) {
            $keyword = trim($_GET['search']);
            return $this->lowonganModel->searchLowongan($keyword);
        }
        return $this->lowonganModel->getAllLowongan();
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = trim($_POST['id']);
            $nama_perusahaan = trim($_POST['nama_perusahaan']);
            $posisi = trim($_POST['posisi']);
            $lokasi = trim($_POST['lokasi']);
            $gaji = trim($_POST['gaji']);
            $pendidikan = trim($_POST['pendidikan']);
            $deskripsi = trim($_POST['deskripsi']);
            $status = trim($_POST['status']);

            if (empty($id) || empty($nama_perusahaan) || empty($posisi)) {
                return ['status' => 'error', 'message' => 'Field wajib diisi!'];
            }

            $logo = null;
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png'];
                $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed)) {
                    return ['status' => 'error', 'message' => 'Format file harus JPG/PNG!'];
                }
                $logo = time() . '_' . $_FILES['logo']['name'];
                move_uploaded_file($_FILES['logo']['tmp_name'], __DIR__ . '/../uploads/logos/' . $logo);
            }

            if ($this->lowonganModel->tambahLowongan($id, $nama_perusahaan, $posisi, $lokasi, $gaji, $pendidikan, $deskripsi, $status, $logo)) {
                return ['status' => 'success', 'message' => 'Lowongan berhasil ditambahkan!'];
            }
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = trim($_POST['id']);
            $nama_perusahaan = trim($_POST['nama_perusahaan']);
            $posisi = trim($_POST['posisi']);
            $lokasi = trim($_POST['lokasi']);
            $gaji = trim($_POST['gaji']);
            $pendidikan = trim($_POST['pendidikan']);
            $deskripsi = trim($_POST['deskripsi']);
            $status = trim($_POST['status']);

            $logo = $_POST['logo_lama'];
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png'];
                $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed)) {
                    return ['status' => 'error', 'message' => 'Format file harus JPG/PNG!'];
                }
                $logo = time() . '_' . $_FILES['logo']['name'];
                move_uploaded_file($_FILES['logo']['tmp_name'], __DIR__ . '/../uploads/logos/' . $logo);
            }

            if ($this->lowonganModel->updateLowongan($id, $nama_perusahaan, $posisi, $lokasi, $gaji, $pendidikan, $deskripsi, $status, $logo)) {
                return ['status' => 'success', 'message' => 'Lowongan berhasil diupdate!'];
            }
        }
    }

    public function hapus($id) {
        if ($this->lowonganModel->deleteLowongan($id)) {
            return ['status' => 'success', 'message' => 'Lowongan berhasil dihapus!'];
        }
        return ['status' => 'error', 'message' => 'Gagal menghapus lowongan!'];
    }

    public function detail($id) {
        return $this->lowonganModel->getLowonganById($id);
    }
}
?>