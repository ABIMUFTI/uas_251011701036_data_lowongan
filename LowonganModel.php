<?php
require_once __DIR__ . '/../config/database.php';

class LowonganModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Ambil semua data lowongan
    public function getAllLowongan() {
        $sql = "SELECT * FROM lowongan ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cari lowongan berdasarkan keyword
    public function searchLowongan($keyword) {
        $sql = "SELECT * FROM lowongan WHERE nama_perusahaan LIKE :keyword 
                OR posisi LIKE :keyword 
                OR lokasi LIKE :keyword";
        $stmt = $this->conn->prepare($sql);
        $keyword = "%$keyword%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil lowongan by id
    public function getLowonganById($id) {
        $sql = "SELECT * FROM lowongan WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tambah lowongan
    public function tambahLowongan($id, $nama_perusahaan, $posisi, $lokasi, $gaji, $pendidikan, $deskripsi, $status, $logo) {
        $sql = "INSERT INTO lowongan (id, nama_perusahaan, posisi, lokasi, gaji, pendidikan, deskripsi, status, logo) 
                VALUES (:id, :nama_perusahaan, :posisi, :lokasi, :gaji, :pendidikan, :deskripsi, :status, :logo)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nama_perusahaan', $nama_perusahaan);
        $stmt->bindParam(':posisi', $posisi);
        $stmt->bindParam(':lokasi', $lokasi);
        $stmt->bindParam(':gaji', $gaji);
        $stmt->bindParam(':pendidikan', $pendidikan);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':logo', $logo);
        return $stmt->execute();
    }

    // Update lowongan
    public function updateLowongan($id, $nama_perusahaan, $posisi, $lokasi, $gaji, $pendidikan, $deskripsi, $status, $logo) {
        $sql = "UPDATE lowongan SET nama_perusahaan=:nama_perusahaan, posisi=:posisi, lokasi=:lokasi, 
                gaji=:gaji, pendidikan=:pendidikan, deskripsi=:deskripsi, status=:status, logo=:logo 
                WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nama_perusahaan', $nama_perusahaan);
        $stmt->bindParam(':posisi', $posisi);
        $stmt->bindParam(':lokasi', $lokasi);
        $stmt->bindParam(':gaji', $gaji);
        $stmt->bindParam(':pendidikan', $pendidikan);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':logo', $logo);
        return $stmt->execute();
    }

    // Hapus lowongan
    public function deleteLowongan($id) {
        $sql = "DELETE FROM lowongan WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>