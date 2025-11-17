<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Kelola Kost</h2>
            <p class="text-muted">Kelola semua kost yang Anda miliki</p>
        </div>
        <div class="col-auto">
            <a href="<?= base_url('kost/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Kost
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->get('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->get('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->get('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->get('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (!empty($kosts)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Kost</th>
                                <th>Alamat</th>
                                <th>Kecamatan</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kosts as $kost): ?>
                                <tr>
                                    <td>
                                        <strong><?= $kost['nama_kost'] ?></strong>
                                        <?php if (!empty($kost['deskripsi'])): ?>
                                            <br>
                                            <small class="text-muted"><?= substr($kost['deskripsi'], 0, 50) ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $kost['alamat'] ?></td>
                                    <td>
                                        <span class="badge bg-info"><?= $kost['kecamatan'] ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $kost['status'] == 'active' ? 'success' : 'secondary' ?>">
                                            <?= $kost['status'] == 'active' ? 'Aktif' : 'Nonaktif' ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($kost['created_at'])) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('kost/' . $kost['id'] . '/kamar') ?>" class="btn btn-outline-primary">
                                                <i class="fas fa-door-open"></i> Kamar
                                            </a>
                                            <a href="<?= base_url('kost/' . $kost['id']) ?>" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('kost/create?edit=' . $kost['id']) ?>" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-home fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada kost</h4>
                    <p class="text-muted">Mulai dengan menambahkan kost pertama Anda</p>
                    <a href="<?= base_url('kost/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Kost Pertama
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>