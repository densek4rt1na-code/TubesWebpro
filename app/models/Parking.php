<?php
require_once __DIR__ . '/../../config/database.php';

class Parking
{
    private $conn;
    public function __construct() { $this->conn = (new Database())->connect(); }

    public function getAll()
    {
        return $this->conn->query("SELECT parking.*, kapal.nama_kapal FROM parking JOIN kapal ON kapal.id = parking.kapal_id ORDER BY parking.id DESC");
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM parking WHERE id = ?');
        $stmt->bind_param('i', $id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare('INSERT INTO parking (kapal_id,lokasi_parkir,waktu_masuk,waktu_keluar,status,biaya,foto_bukti) VALUES (?,?,?,?,?,?,?)');
        $stmt->bind_param('issssds', $data['kapal_id'], $data['lokasi_parkir'], $data['waktu_masuk'], $data['waktu_keluar'], $data['status'], $data['biaya'], $data['foto_bukti']);
        return $stmt->execute();
    }

    public function update($data)
    {
        $stmt = $this->conn->prepare('UPDATE parking SET kapal_id=?,lokasi_parkir=?,waktu_masuk=?,waktu_keluar=?,status=?,biaya=?,foto_bukti=? WHERE id=?');
        $stmt->bind_param('issssdsi', $data['kapal_id'], $data['lokasi_parkir'], $data['waktu_masuk'], $data['waktu_keluar'], $data['status'], $data['biaya'], $data['foto_bukti'], $data['id']);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM parking WHERE id=?');
        $stmt->bind_param('i', $id); return $stmt->execute();
    }
}
