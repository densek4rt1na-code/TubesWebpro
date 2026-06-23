<?php
require_once __DIR__ . '/../../config/database.php';

class FishPrice
{
    private $conn;
    public function __construct() { $this->conn = (new Database())->connect(); }
    public function getAll() { return $this->conn->query('SELECT * FROM fish_price ORDER BY tanggal_update DESC, id DESC'); }
    public function getById($id) { $stmt=$this->conn->prepare('SELECT * FROM fish_price WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); return $stmt->get_result()->fetch_assoc(); }
    public function create($data) { $stmt=$this->conn->prepare('INSERT INTO fish_price (jenis_ikan,harga_per_kg,lokasi_pasar,tanggal_update,foto) VALUES (?,?,?,?,?)'); $stmt->bind_param('sdsss',$data['jenis_ikan'],$data['harga_per_kg'],$data['lokasi_pasar'],$data['tanggal_update'],$data['foto']); return $stmt->execute(); }
    public function update($data) { $stmt=$this->conn->prepare('UPDATE fish_price SET jenis_ikan=?,harga_per_kg=?,lokasi_pasar=?,tanggal_update=?,foto=? WHERE id=?'); $stmt->bind_param('sdsssi',$data['jenis_ikan'],$data['harga_per_kg'],$data['lokasi_pasar'],$data['tanggal_update'],$data['foto'],$data['id']); return $stmt->execute(); }
    public function delete($id) { $stmt=$this->conn->prepare('DELETE FROM fish_price WHERE id=?'); $stmt->bind_param('i',$id); return $stmt->execute(); }
}
