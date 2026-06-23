<?php

require_once __DIR__ . '/../models/Kapal.php';
require_once __DIR__ . '/../models/Tangkapan.php';
require_once __DIR__ . '/../models/Monitoring.php';
require_once __DIR__ . '/../models/Cuaca.php';
class DashboardController
{
    public function index()
    {
        $kapalModel = new Kapal();
        $tangkapanModel = new Tangkapan();

        $totalKapal = $kapalModel->countKapal();
        $kapalAktif = $kapalModel->countAktif();
        $totalTangkapan = $tangkapanModel->countTangkapan();

        $riwayatTangkapan = $tangkapanModel->latest();

        $monitoringModel = new Monitoring();
        $monitoringTerbaru = $monitoringModel->latest();

        $cuacaModel = new Cuaca();
        $cuaca = $cuacaModel->latest();

        require '../app/views/dashboard/index.php';
    }
}