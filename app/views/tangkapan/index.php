<?php
if (!isset($_SESSION['user_id'])) { header('Location: ?page=login'); exit; }
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$kapalOptions = [];
while ($item = $kapal->fetch_assoc()) $kapalOptions[] = $item;
require '../app/views/layouts/header.php';
require '../app/views/layouts/sidebar.php';
?>

<main class="main-content">
    <div class="page-heading">
        <div><div class="page-kicker"><i class="bi bi-water"></i> Hasil Laut</div><h1>Data Tangkapan</h1><p>Catat hasil tangkapan lengkap dengan kapal, lokasi, dan foto bukti.</p></div>
        <?php if ($isAdmin): ?><button class="btn btn-maritime" data-bs-toggle="modal" data-bs-target="#tambahTangkapan"><i class="bi bi-plus-lg"></i> Tambah Tangkapan</button><?php endif; ?>
    </div>

    <?php if (!empty($_GET['success'])): ?><div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= $e($_GET['success']) ?></div><?php endif; ?>
    <?php if (!empty($_GET['error'])): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= $e($_GET['error']) ?></div><?php endif; ?>

    <div class="data-card"><div class="table-responsive"><table class="table maritime-table align-middle mb-0">
        <thead><tr><th>Foto</th><th>Kapal</th><th>Jenis Ikan</th><th>Berat</th><th>Tanggal</th><th>Lokasi</th><?php if ($isAdmin): ?><th class="text-end">Aksi</th><?php endif; ?></tr></thead>
        <tbody>
        <?php if ($tangkapan->num_rows === 0): ?><tr><td colspan="7"><div class="empty-state"><i class="bi bi-water"></i><p>Belum ada data tangkapan.</p></div></td></tr><?php endif; ?>
        <?php while ($row = $tangkapan->fetch_assoc()): ?>
            <tr>
                <td><?php if ($row['foto_bukti']): ?><img class="data-thumbnail" src="uploads/<?= rawurlencode($row['foto_bukti']) ?>" alt="Foto tangkapan <?= $e($row['jenis_ikan']) ?>"><?php else: ?><div class="photo-placeholder"><i class="bi bi-image"></i></div><?php endif; ?></td>
                <td><strong><?= $e($row['nama_kapal']) ?></strong><small class="record-id">ID #<?= (int) $row['id'] ?></small></td>
                <td><?= $e($row['jenis_ikan']) ?></td>
                <td><strong><?= number_format((float) $row['berat'], 2, ',', '.') ?></strong> kg</td>
                <td><?= date('d M Y', strtotime($row['tanggal_tangkap'])) ?></td>
                <td><i class="bi bi-geo-alt text-maritime"></i> <?= $e($row['lokasi_tangkap']) ?></td>
                <?php if ($isAdmin): ?><td class="text-end action-buttons"><button class="btn btn-icon btn-edit" title="Edit" data-bs-toggle="modal" data-bs-target="#editTangkapan<?= (int) $row['id'] ?>"><i class="bi bi-pencil"></i></button><a class="btn btn-icon btn-delete" title="Hapus" href="?page=hapus-tangkapan&id=<?= (int) $row['id'] ?>" onclick="return confirm('Hapus data tangkapan ini?')"><i class="bi bi-trash"></i></a></td><?php endif; ?>
            </tr>

            <?php if ($isAdmin): ?>
            <div class="modal fade" id="editTangkapan<?= (int) $row['id'] ?>" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
                <form action="?page=update-tangkapan" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                    <div class="modal-header"><div><span class="modal-kicker">Perbarui catatan</span><h5 class="modal-title">Edit Tangkapan</h5></div><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body"><div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Kapal</label><select class="form-select" name="kapal_id" required><?php foreach ($kapalOptions as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int)$k['id'] === (int)$row['kapal_id'] ? 'selected' : '' ?>><?= $e($k['nama_kapal']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label">Jenis Ikan</label><input class="form-control" name="jenis_ikan" value="<?= $e($row['jenis_ikan']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Berat (kg)</label><input class="form-control" type="number" min="0.01" step="0.01" name="berat" value="<?= $e($row['berat']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Tanggal Tangkap</label><input class="form-control" type="date" name="tanggal_tangkap" value="<?= $e($row['tanggal_tangkap']) ?>" required></div>
                        <div class="col-12"><label class="form-label">Lokasi Tangkap</label><input class="form-control" name="lokasi_tangkap" value="<?= $e($row['lokasi_tangkap']) ?>" required></div>
                        <div class="col-12"><label class="form-label">Ganti Foto Bukti <span>(opsional)</span></label><input class="form-control" type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp"><div class="form-hint">JPG, PNG, atau WEBP · maksimal 2 MB</div></div>
                    </div></div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-maritime" type="submit"><i class="bi bi-check-lg"></i> Simpan Perubahan</button></div>
                </form>
            </div></div></div>
            <?php endif; ?>
        <?php endwhile; ?>
        </tbody>
    </table></div></div>
</main>

<?php if ($isAdmin): ?>
<div class="modal fade" id="tambahTangkapan" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
    <form action="?page=tambah-tangkapan" method="post" enctype="multipart/form-data">
        <div class="modal-header"><div><span class="modal-kicker">Catatan baru</span><h5 class="modal-title">Tambah Tangkapan</h5></div><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label">Kapal</label><select class="form-select" name="kapal_id" required><option value="" selected disabled>Pilih kapal</option><?php foreach ($kapalOptions as $k): ?><option value="<?= (int) $k['id'] ?>"><?= $e($k['nama_kapal']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label">Jenis Ikan</label><input class="form-control" name="jenis_ikan" placeholder="Contoh: Tuna" required></div>
            <div class="col-md-6"><label class="form-label">Berat (kg)</label><input class="form-control" type="number" min="0.01" step="0.01" name="berat" placeholder="0,00" required></div>
            <div class="col-md-6"><label class="form-label">Tanggal Tangkap</label><input class="form-control" type="date" name="tanggal_tangkap" value="<?= date('Y-m-d') ?>" required></div>
            <div class="col-12"><label class="form-label">Lokasi Tangkap</label><input class="form-control" name="lokasi_tangkap" placeholder="Contoh: Perairan Kupang" required></div>
            <div class="col-12"><label class="form-label">Foto Bukti <span>(opsional)</span></label><input class="form-control" type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp"><div class="form-hint">JPG, PNG, atau WEBP · maksimal 2 MB</div></div>
        </div></div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-maritime" type="submit"><i class="bi bi-plus-lg"></i> Tambah Tangkapan</button></div>
    </form>
</div></div></div>
<?php endif; ?>

<?php require '../app/views/layouts/footer.php'; ?>
