<h1>Tambah Tangkapan</h1>

<form method="POST">

    <p>Kapal</p>

    <select name="kapal_id">

        <?php while($k = $kapal->fetch_assoc()) : ?>

            <option value="<?= $k['id']; ?>">
                <?= $k['nama_kapal']; ?>
            </option>

        <?php endwhile; ?>

    </select>

    <p>Jenis Ikan</p>
    <input type="text" name="jenis_ikan">

    <p>Berat (Kg)</p>
    <input type="number" name="berat">

    <p>Tanggal Tangkap</p>
    <input type="date" name="tanggal_tangkap">

    <p>Lokasi Tangkap</p>
    <input type="text" name="lokasi_tangkap">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>