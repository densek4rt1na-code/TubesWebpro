<?php

require_once __DIR__ . '/../../config/database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function login($usernameOrEmail)
    {
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function register($data)
    {
        $query = "
        INSERT INTO users
        (
            nama_lengkap,
            username,
            email,
            password,
            role,
            jenis_kelamin,
            tanggal_lahir,
            no_hp
        )
        VALUES
        (
            ?, ?, ?, ?, 'user', ?, ?, ?
        )
        ";

        $tanggal_lahir = !empty($data['tanggal_lahir']) ? $data['tanggal_lahir'] : null;

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "sssssss",
            $data['nama_lengkap'],
            $data['username'],
            $data['email'],
            $data['password'],
            $data['jenis_kelamin'],
            $tanggal_lahir,
            $data['no_hp']
        );
        return $stmt->execute();
    }
}