<?php

require_once __DIR__ . '/../../config/database.php';

class Monitoring
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function latest()
    {
        $query = "
        SELECT monitoring.*, kapal.nama_kapal
        FROM monitoring
        JOIN kapal ON monitoring.kapal_id = kapal.id
        ORDER BY monitoring.id DESC
        LIMIT 5
        ";

        return $this->conn->query($query);
    }
}