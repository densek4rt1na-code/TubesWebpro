<?php

require_once '../app/models/Kapal.php';
require_once '../app/models/Tangkapan.php';

class ApiController
{
    public function kapal()
    {
        $kapal = new Kapal();
        $data = $kapal->getAll();

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function tangkapan()
    {
        $tangkapan = new Tangkapan();
        $data = $tangkapan->getAll();

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}