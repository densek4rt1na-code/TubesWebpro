<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: ?page=login");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tangkapan</title>
</head>
<body>

<h1>Edit Tangkapan</h1>

<form method="POST" action="?page=update-tangkapan">

    <input
        type="hidden"
        name="id"
        value="<?= $tangkapan['id']; ?>">

    <p>Kapal</p>

    <select name="kapal_id">

        <?php while($k = $kapal->fetch_assoc()) : ?>

            <option
                value="<?= $k['id']; ?>"
                <?= $k['id'] == $tangkapan['kapal_id'] ? 'selected' : ''; ?>>

                <?= $k['nama_kapal']; ?>

            </option>

        <?php endwhile; ?>

    </select>

    <p>Jenis Ikan</p>

    <input
        type="text"
        name="jenis_ikan"
        value="<?= $tangkapan['jenis_ikan']; ?>"
        required>

    <p>Berat (Kg)</p>

    <input
        type="number"
        step="0.01"
        name="berat"
        value="<?= $tangkapan['berat']; ?>"
        required>

    <p>Tanggal Tangkap</p>

    <input
        type="date"
        name="tanggal_tangkap"
        value="<?= $tangkapan['tanggal_tangkap']; ?>"
        required>

    <p>Lokasi Tangkap</p>

    <input
        type="text"
        name="lokasi_tangkap"
        value="<?= $tangkapan['lokasi_tangkap']; ?>"
        required>

    <br><br>

    <button type="submit">
        Update
    </button>

    <a href="?page=tangkapan">
        Kembali
    </a>

</form>

</body>
</html>