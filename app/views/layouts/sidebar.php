<div class="sidebar">

    <div class="sidebar-title"> Menu Utama </div>

    <a href="?page=dashboard"> <i class="bi bi-grid"></i> Dashboard </a>
    <a href="?page=kapal"> <i class="bi bi-ship"></i> Data Kapal </a>
    <a href="?page=tangkapan"> <i class="bi bi-water"></i> Data Tangkapan </a>
    <a href="?page=parking"> <i class="bi bi-p-square"></i> Parking </a>
    <a href="?page=fish-price"> <i class="bi bi-cash-coin"></i> Fish Price </a>

    <hr>
        <div class="sidebar-title">
            <?= strtoupper($_SESSION['role']); ?>
        </div>

        <a href="?page=logout"> <i class="bi bi-box-arrow-right"></i> Logout </a>
</div>
