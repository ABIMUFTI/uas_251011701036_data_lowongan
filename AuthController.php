<?php
require_once __DIR__ . '/../model/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            if (empty($username) || empty($password)) {
                return ['status' => 'error', 'message' => 'Username dan password wajib diisi!'];
            }

            $user = $this->userModel->login($username, $password);

            if ($user) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['username'] = $user['username'];
                header('Location: http://localhost:8081/uas_251011701036_data_lowongan/view/dashboard.php');
                exit();
            } else {
                return ['status' => 'error', 'message' => 'Username atau password salah!'];
            }
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama_lengkap = trim($_POST['nama_lengkap']);
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            $konfirmasi = trim($_POST['konfirmasi_password']);

            if (empty($nama_lengkap) || empty($username) || empty($password)) {
                return ['status' => 'error', 'message' => 'Semua field wajib diisi!'];
            }

            if ($password !== $konfirmasi) {
                return ['status' => 'error', 'message' => 'Password tidak cocok!'];
            }

            if ($this->userModel->cekUsername($username)) {
                return ['status' => 'error', 'message' => 'Username sudah digunakan!'];
            }

            if ($this->userModel->register($nama_lengkap, $username, $password)) {
                return ['status' => 'success', 'message' => 'Registrasi berhasil! Silakan login.'];
            }
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: http://localhost:8081/uas_251011701036_data_lowongan/view/auth/login.php');
        exit();
    }
}
?>