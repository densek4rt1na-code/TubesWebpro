<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kapal</title>
</head>
<body>

<h1>Tambah Kapal</h1>

<form method="POST">

    <p>Nama Kapal</p>
    <input type="text" name="nama_kapal" required>

    <p>Jenis Kapal</p>
    <input type="text" name="jenis_kapal" required>

    <p>Nama Kapten</p>
    <input type="text" name="nama_kapten" required>

    <p>Status</p>

    <select name="status">

        <option>Berlayar</option>
        <option>Bersandar</option>
        <option>Maintenance</option>

    </select>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>