<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('pemilik/kost') ?>">Kelola Kost</a></li>
            <li class="breadcrumb-item active">Kamar - <?= $kost['nama_kost'] ?></li>
        </ol>
    </nav>

    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Kelola Kamar</h2>
            <p class="text-muted">Kelola kamar untuk <?= $kost['nama_kost'] ?></p>
        </div>
        <div class="col-auto">
            <a href="<?= base_url('kost/' . $kost['id'] . '/kamar/add') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Kamar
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

    <div class="row">
        <?php if (!empty($kamars)): ?>
            <?php foreach ($kamars as $kamar): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover shadow-sm h-100">
                        <img src="<?= base_url('uploads/kamar/' . ($kamar['foto'] ?? 'default.jpg')) ?>" 
                             class="card-img-top" alt="Kamar <?= $kamar['nomor_kamar'] ?>" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Kamar <?= $kamar['nomor_kamar'] ?></h5>
                            
                            <div class="mb-2">
                                <span class="badge bg-<?= $kamar['status'] == 'tersedia' ? 'success' : ($kamar['status'] == 'dipesan' ? 'warning' : 'secondary') ?>">
                                    <?= ucfirst($kamar['status']) ?>
                                </span>
                            </div>

                            <p class="card-text text-muted flex-grow-1">
                                <?php if (!empty($kamar['fasilitas'])): ?>
                                    <small><i class="fas fa-list me-1"></i><?= substr($kamar['fasilitas'], 0, 50) ?>...</small>
                                <?php endif; ?>
                            </p>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">
                                        Rp <?= number_format($kamar['harga_per_bulan'], 0, ',', '.') ?>/bulan
                                    </span>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-door-closed fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada kamar</h4>
                    <p class="text-muted">Tambahkan kamar pertama untuk kost ini</p>
                    <a href="<?= base_url('kost/' . $kost['id'] . '/kamar/add') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Kamar
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>