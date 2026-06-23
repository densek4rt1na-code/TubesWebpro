<!DOCTYPE html>
<html>
<head>
    <title>Edit Kapal</title>
</head>
<body>

<h1>Edit Kapal</h1>

<form method="POST" action="?page=update-kapal">
    <input
        type="hidden"
        name="id"
        value="<?= $kapal['id']; ?>">
    <p>Nama Kapal</p>

    <input
        type="text"
        name="nama_kapal"
        value="<?= $kapal['nama_kapal']; ?>">
    <p>Jenis Kapal</p>

    <input
        type="text"
        name="jenis_kapal"
        value="<?= $kapal['jenis_kapal']; ?>">
    <p>Nama Kapten</p>

    <input
        type="text"
        name="nama_kapten"
        value="<?= $kapal['nama_kapten']; ?>">
    <p>Status</p>

    <select name="status">
        <option <?= $kapal['status']=='Berlayar'?'selected':'' ?>>
            Berlayar
        </option>

        <option <?= $kapal['status']=='Bersandar'?'selected':'' ?>>
            Bersandar
        </option>

        <option <?= $kapal['status']=='Maintenance'?'selected':'' ?>>
            Maintenance
        </option>
    </select>

    <div class="mb-3">
        <label>Foto Baru</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>