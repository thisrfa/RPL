<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('kost') ?>">Cari Kost</a></li>
            <li class="breadcrumb-item active"><?= $kost['nama_kost'] ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Kost Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h1 class="h2 fw-bold mb-2"><?= $kost['nama_kost'] ?></h1>
                            <p class="text-muted mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i><?= $kost['alamat'] ?>
                            </p>
                            <div class="mb-3">
                                <span class="badge bg-primary me-2"><?= $kost['kecamatan'] ?></span>
                                <span class="badge bg-success"><?= $kost['status'] ?></span>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="d-grid gap-2">
                                <?php if (session()->get('logged_in') && session()->get('role') === 'penyewa'): ?>
                                    <a href="#kamar" class="btn btn-primary btn-lg">Pesan Kamar</a>
                                <?php elseif (!session()->get('logged_in')): ?>
                                    <a href="<?= base_url('login') ?>" class="btn btn-primary btn-lg">Login untuk Pesan</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Kost Images -->
                    <div class="mb-4">
                        <img src="<?= base_url('uploads/kost/default.jpg') ?>" 
                             class="img-fluid rounded" 
                             alt="<?= $kost['nama_kost'] ?>" 
                             style="width: 100%; height: 400px; object-fit: cover;">
                    </div>

                    <!-- Kost Description -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">Deskripsi Kost</h4>
                        <p class="text-muted"><?= $kost['deskripsi'] ?? 'Tidak ada deskripsi tersedia.' ?></p>
                    </div>

                    <!-- Kost Rules -->
                    <?php if (!empty($kost['peraturan'])): ?>
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">Peraturan Kost</h4>
                        <div class="bg-light p-3 rounded">
                            <?= nl2br(htmlspecialchars($kost['peraturan'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Contact Info -->
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">Kontak Pemilik</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <i class="fas fa-user me-2 text-primary"></i>
                                    <strong>Nama:</strong> <?= $kost['pemilik_nama'] ?>
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-phone me-2 text-primary"></i>
                                    <strong>Telepon:</strong> <?= $kost['pemilik_hp'] ?? 'Tidak tersedia' ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Available Rooms -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-door-open me-2 text-success"></i>Kamar Tersedia
                    </h5>
                </div>
                <div class="card-body" id="kamar">
                    <?php if (!empty($kamars)): ?>
                        <?php foreach ($kamars as $kamar): ?>
                            <div class="card mb-3 border">
                                <div class="card-body">
                                    <h6 class="card-title">Kamar <?= $kamar['nomor_kamar'] ?></h6>
                                    <p class="card-text text-muted small mb-2">
                                        <i class="fas fa-ruler-combined me-1"></i>
                                        Luas: <?= $kamar['luas_kamar'] ?? 'Tidak diketahui' ?>
                                    </p>
                                    <?php if (!empty($kamar['fasilitas'])): ?>
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fas fa-list me-1"></i>
                                            Fasilitas: <?= $kamar['fasilitas'] ?>
                                        </p>
                                    <?php endif; ?>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-primary">
                                            Rp <?= number_format($kamar['harga_per_bulan'], 0, ',', '.') ?>/bulan
                                        </span>
                                        <?php if (session()->get('logged_in') && session()->get('role') === 'penyewa'): ?>
                                            <a href="<?= base_url('pemesanan/create/' . $kamar['id']) ?>" 
                                               class="btn btn-sm btn-success">
                                                <i class="fas fa-calendar-plus me-1"></i>Pesan
                                            </a>
                                        <?php elseif (!session()->get('logged_in')): ?>
                                            <a href="<?= base_url('login') ?>" class="btn btn-sm btn-outline-primary">
                                                Login untuk Pesan
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-door-closed fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Tidak ada kamar tersedia</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2 text-info"></i>Informasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Kamar:</span>
                        <strong><?= count($kamars) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Kecamatan:</span>
                        <strong><?= $kost['kecamatan'] ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <strong class="text-capitalize"><?= $kost['status'] ?></strong>
                    </div>
                    <hr>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Terakhir diperbarui: <?= date('d M Y', strtotime($kost['updated_at'])) ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>