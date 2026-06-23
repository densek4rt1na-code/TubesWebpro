<?php

require_once __DIR__ . '/../../config/database.php';

class Kapal
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function countKapal()
    {
        $query = "SELECT COUNT(*) as total FROM kapal";
        return $this->conn->query($query)->fetch_assoc()['total'];
    }

    public function countAktif()
    {
        $query = "
        SELECT COUNT(*) as total
        FROM kapal
        WHERE status='Berlayar'
        ";

        return $this->conn->query($query)->fetch_assoc()['total'];
    }

    public function create($data)
    {
        $query = "
        INSERT INTO kapal
        (nama_kapal, jenis_kapal, nama_kapten, foto, status)
        VALUES
        (?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "sssss",
            $data['nama_kapal'],
            $data['jenis_kapal'],
            $data['nama_kapten'],
            $data['foto'],
            $data['status']
        );
        return $stmt->execute();
    }

    public function getById($id)
    {
        $query = "SELECT * FROM kapal WHERE id = ?";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function update($data)
    {
        $query = "
        UPDATE kapal
        SET
            nama_kapal = ?,
            jenis_kapal = ?,
            nama_kapten = ?,
            status = ?,
            foto = ?
        WHERE id = ?
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "sssssi",
            $data['nama_kapal'],
            $data['jenis_kapal'],
            $data['nama_kapten'],
            $data['status'],
            $data['foto'],
            $data['id']
        );
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM kapal WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAll()
    {
        $query = "SELECT * FROM kapal ORDER BY id DESC";
        return $this->conn->query($query);
    }

    public function dropdown()
    {
        $query = "SELECT * FROM kapal";
        return $this->conn->query($query);
    }
}
