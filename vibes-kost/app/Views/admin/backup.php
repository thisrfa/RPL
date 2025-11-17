<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Backup & Restore Data</h2>
            <p class="text-muted">Kelola backup dan restore database sistem</p>
        </div>
    </div>

    <div class="row">
        <!-- Backup Section -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0"><i class="fas fa-database me-2 text-success"></i>Backup Data</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Buat backup database sistem. File backup akan disimpan di server.</p>
                    <form action="<?= base_url('admin/backup/create') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-download me-2"></i>Buat Backup Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Restore Section -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0"><i class="fas fa-upload me-2 text-primary"></i>Restore Data</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Restore database dari file backup. Hanya file SQL yang didukung.</p>
                    <form action="<?= base_url('admin/backup/restore') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <input type="file" class="form-control" name="backup_file" accept=".sql" required>
                            <div class="form-text">Pilih file backup SQL</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-upload me-2"></i>Restore dari File
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Backup Files List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0"><i class="fas fa-history me-2 text-info"></i>File Backup Tersedia</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($backup_files)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama File</th>
                                <th>Ukuran</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($backup_files as $file): ?>
                                <tr>
                                    <td><?= $file['name'] ?></td>
                                    <td><?= number_format($file['size'] / 1024, 2) ?> KB</td>
                                    <td><?= date('d M Y H:i', $file['modified']) ?></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-database fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada file backup</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>