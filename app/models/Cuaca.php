<?php

require_once __DIR__ . '/../../config/database.php';

class Cuaca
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
        SELECT *
        FROM cuaca
        ORDER BY id DESC
        LIMIT 1
        ";

        return $this->conn->query($query)->fetch_assoc();
    }
}