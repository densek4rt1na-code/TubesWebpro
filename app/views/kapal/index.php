<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
require '../app/views/layouts/header.php';
require '../app/views/layouts/sidebar.php';
?>

<main class="main-content">
    <div class="page-heading">
        <div>
            <div class="page-kicker"><i class="bi bi-ship"></i> Armada</div>
            <h1>Data Kapal</h1>
            <p>Kelola identitas, status, dan foto kapal dalam satu tempat.</p>
        </div>
        <?php if ($isAdmin): ?>
            <button class="btn btn-maritime" data-bs-toggle="modal" data-bs-target="#modalTambahKapal">
                <i class="bi bi-plus-lg"></i> Tambah Kapal
            </button>
        <?php endif; ?>
    </div>

    <?php if (!empty($_GET['success'])): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= $e($_GET['success']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= $e($_GET['error']) ?></div>
    <?php endif; ?>

    <div class="data-card">
        <div class="table-responsive">
            <table class="table maritime-table align-middle mb-0">
                <thead><tr><th>Foto</th><th>Nama Kapal</th><th>Jenis</th><th>Kapten</th><th>Status</th><?php if ($isAdmin): ?><th class="text-end">Aksi</th><?php endif; ?></tr></thead>
                <tbody>
                <?php if ($kapal->num_rows === 0): ?>
                    <tr><td colspan="6"><div class="empty-state"><i class="bi bi-ship"></i><p>Belum ada data kapal.</p></div></td></tr>
                <?php endif; ?>
                <?php while ($row = $kapal->fetch_assoc()):
                    $statusClass = ['Berlayar' => 'status-sailing', 'Bersandar' => 'status-docked', 'Maintenance' => 'status-maintenance'][$row['status']] ?? '';
                ?>
                    <tr>
                        <td>
                            <?php if ($row['foto']): ?>
                                <img class="data-thumbnail" src="uploads/<?= rawurlencode($row['foto']) ?>" alt="Foto <?= $e($row['nama_kapal']) ?>">
                            <?php else: ?>
                                <div class="photo-placeholder"><i class="bi bi-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= $e($row['nama_kapal']) ?></strong><small class="record-id">ID #<?= (int) $row['id'] ?></small></td>
                        <td><?= $e($row['jenis_kapal']) ?></td>
                        <td><?= $e($row['nama_kapten']) ?></td>
                        <td><span class="status-pill <?= $statusClass ?>"><?= $e($row['status']) ?></span></td>
                        <?php if ($isAdmin): ?>
                        <td class="text-end action-buttons">
                            <button class="btn btn-icon btn-edit" title="Edit" data-bs-toggle="modal" data-bs-target="#editKapal<?= (int) $row['id'] ?>"><i class="bi bi-pencil"></i></button>
                            <a class="btn btn-icon btn-delete" title="Hapus" href="?page=hapus-kapal&id=<?= (int) $row['id'] ?>" onclick="return confirm('Hapus kapal ini beserta data terkait?')"><i class="bi bi-trash"></i></a>
                        </td>
                        <?php endif; ?>
                    </tr>

                    <?php if ($isAdmin): ?>
                    <div class="modal fade" id="editKapal<?= (int) $row['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
                            <form action="?page=update-kapal" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <div class="modal-header"><div><span class="modal-kicker">Perbarui armada</span><h5 class="modal-title">Edit Kapal</h5></div><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body"><div class="row g-3">
                                    <div class="col-md-6"><label class="form-label">Nama Kapal</label><input class="form-control" name="nama_kapal" value="<?= $e($row['nama_kapal']) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label">Jenis Kapal</label><input class="form-control" name="jenis_kapal" value="<?= $e($row['jenis_kapal']) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label">Nama Kapten</label><input class="form-control" name="nama_kapten" value="<?= $e($row['nama_kapten']) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status" required><?php foreach (['Berlayar','Bersandar','Maintenance'] as $status): ?><option value="<?= $status ?>" <?= $row['status'] === $status ? 'selected' : '' ?>><?= $status ?></option><?php endforeach; ?></select></div>
                                    <div class="col-12"><label class="form-label">Ganti Foto Kapal <span>(opsional)</span></label><input class="form-control image-input" type="file" name="foto" accept="image/jpeg,image/png,image/webp"><div class="form-hint">JPG, PNG, atau WEBP · maksimal 2 MB</div></div>
                                </div></div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-maritime" type="submit"><i class="bi bi-check-lg"></i> Simpan Perubahan</button></div>
                            </form>
                        </div></div>
                    </div>
                    <?php endif; ?>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php if ($isAdmin): ?>
<div class="modal fade" id="modalTambahKapal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
        <form action="?page=tambah-kapal" method="post" enctype="multipart/form-data">
            <div class="modal-header"><div><span class="modal-kicker">Armada baru</span><h5 class="modal-title">Tambah Kapal</h5></div><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Kapal</label><input class="form-control" name="nama_kapal" placeholder="Contoh: KM Bahari Jaya" required></div>
                <div class="col-md-6"><label class="form-label">Jenis Kapal</label><input class="form-control" name="jenis_kapal" placeholder="Contoh: Penangkap Ikan" required></div>
                <div class="col-md-6"><label class="form-label">Nama Kapten</label><input class="form-control" name="nama_kapten" placeholder="Nama lengkap kapten" required></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status" required><option value="Bersandar">Bersandar</option><option value="Berlayar">Berlayar</option><option value="Maintenance">Maintenance</option></select></div>
                <div class="col-12"><label class="form-label">Foto Kapal <span>(opsional)</span></label><input class="form-control image-input" type="file" name="foto" accept="image/jpeg,image/png,image/webp"><div class="form-hint">JPG, PNG, atau WEBP · maksimal 2 MB</div></div>
            </div></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-maritime" type="submit"><i class="bi bi-plus-lg"></i> Tambah Kapal</button></div>
        </form>
    </div></div>
</div>
<?php endif; ?>

<?php require '../app/views/layouts/footer.php'; ?>
