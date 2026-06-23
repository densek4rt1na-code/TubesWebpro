<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $username = $_POST['username'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->login($username);

            if ($user && $password == $user['password']) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];

                header("Location: ?page=dashboard");
                exit;
            }

            echo "Username atau Password salah";
        }
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($_POST['password'] != $_POST['confirm_password']) {
                echo "Konfirmasi password tidak cocok";
                return;
            }

            $userModel = new User();
            $data = [
                'nama_lengkap'   => $_POST['nama_lengkap'],
                'username'       => $_POST['username'],
                'email'          => $_POST['email'],
                'password'       => $_POST['password'],
                'jenis_kelamin'  => $_POST['jenis_kelamin'],
                'tanggal_lahir'  => $_POST['tanggal_lahir'],
                'no_hp'          => $_POST['no_hp']
            ];
            $userModel->register($data);
            header("Location: ?page=login");
            exit;
        }
    }

    public function logout()
    {
        session_destroy();

        header("Location: ?page=login");
        exit;
    }
}