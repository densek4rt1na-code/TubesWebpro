<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: ?page=login");
    exit;
}
require '../app/views/layouts/header.php';
require '../app/views/layouts/sidebar.php';
?>

<div class="main-content">

    <h1 class="mb-4">Dashboard Smart Maritim</h1>

    <!-- Statistik -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5>Total Kapal</h5>
                    <h2><?= $totalKapal ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5>Kapal Aktif</h5>
                    <h2><?= $kapalAktif ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5>Total Tangkapan</h5>
                    <h2><?= number_format($totalTangkapan,0,',','.') ?> Kg</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Monitoring & Cuaca -->
    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header">
                    Monitoring Kapal
                </div>

                <div class="card-body">
                    <?php while($m = $monitoringTerbaru->fetch_assoc()) : ?>
                        <div class="mb-3">
                            <strong><?= $m['nama_kapal']; ?></strong>
                            <br> Status:
                            <?php
                            if($m['status_monitoring']=='Aman'){
                                echo "🟢 Aman";
                            }
                            elseif($m['status_monitoring']=='Waspada'){
                                echo "🟡 Waspada";
                            }
                            else{
                                echo "🔴 Darurat";
                            }
                            ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header">
                    Cuaca Saat Ini
                </div>

                <div class="card-body">
                    <h3><?= $cuaca['kondisi']; ?></h3>
                    <h2><?= $cuaca['suhu']; ?>°C</h2>
                    <hr>
                    <p>
                        <strong>Angin:</strong>
                        <?= $cuaca['kecepatan_angin']; ?>
                    </p>
                    <p>
                        <strong>Kelembapan:</strong>
                        <?= $cuaca['kelembapan']; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Tangkapan -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0">Riwayat Tangkapan Terbaru</h5>
                </div>

                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kapal</th>
                                <th>Jenis Ikan</th>
                                <th>Berat</th>
                                <th>Tanggal Tangkap</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($tangkapan = $riwayatTangkapan->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $tangkapan['nama_kapal'] ?></td>
                                    <td><?= $tangkapan['jenis_ikan'] ?></td>
                                    <td><?= number_format($tangkapan['berat'], 2, ',', '.') ?> Kg</td>
                                    <td><?= $tangkapan['tanggal_tangkap'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php

require '../app/views/layouts/footer.php';

?>