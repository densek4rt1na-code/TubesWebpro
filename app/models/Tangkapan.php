<?php

require_once __DIR__ . '/../../config/database.php';

class Tangkapan
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function countTangkapan()
    {
        $query = "
        SELECT SUM(berat) as total
        FROM tangkapan
        ";

        return $this->conn->query($query)->fetch_assoc()['total'];
    }

    public function create($data)
    {
        $query = "
        INSERT INTO tangkapan
        (
            kapal_id,
            jenis_ikan,
            berat,
            tanggal_tangkap,
            lokasi_tangkap,
            foto_bukti
        )
        VALUES
        (?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "isdsss",
            $data['kapal_id'],
            $data['jenis_ikan'],
            $data['berat'],
            $data['tanggal_tangkap'],
            $data['lokasi_tangkap'],
            $data['foto_bukti']
        );
        return $stmt->execute();
    }

    public function getById($id)
    {
        $query = "SELECT * FROM tangkapan WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($data)
    {
        $query = "
        UPDATE tangkapan
        SET
            kapal_id = ?,
            jenis_ikan = ?,
            berat = ?,
            tanggal_tangkap = ?,
            lokasi_tangkap = ?,
            foto_bukti = ?
        WHERE id = ?
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "isdsssi",
            $data['kapal_id'],
            $data['jenis_ikan'],
            $data['berat'],
            $data['tanggal_tangkap'],
            $data['lokasi_tangkap'],
            $data['foto_bukti'],
            $data['id']
        );
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM tangkapan WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAll()
    {
        $query = "
        SELECT tangkapan.*, kapal.nama_kapal
        FROM tangkapan
        JOIN kapal ON tangkapan.kapal_id = kapal.id
        ORDER BY tangkapan.id DESC
        ";

        return $this->conn->query($query);
    }

    public function latest($limit = 5)
    {
        $query = "
        SELECT tangkapan.*, kapal.nama_kapal
        FROM tangkapan
        JOIN kapal ON tangkapan.kapal_id = kapal.id
        ORDER BY tangkapan.id DESC
        LIMIT $limit
        ";

        return $this->conn->query($query);
    }

}
