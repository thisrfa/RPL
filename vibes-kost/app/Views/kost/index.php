<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2 fw-bold">Cari Kost</h1>
            <p class="text-muted">Temukan kost impian Anda di sekitar Mendalo - Sungai Duren</p>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= base_url('kost') ?>" method="get">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="kecamatan" class="form-label">Lokasi</label>
                        <select class="form-select" id="kecamatan" name="kecamatan">
                            <option value="">Semua Kecamatan</option>
                            <?php foreach ($kecamatan_list as $kec): ?>
                                <option value="<?= $kec ?>" <?= ($filters['kecamatan'] ?? '') == $kec ? 'selected' : '' ?>>
                                    <?= $kec ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="max_harga" class="form-label">Maksimal Harga/Bulan</label>
                        <input type="number" class="form-control" id="max_harga" name="max_harga" 
                               value="<?= $filters['max_harga'] ?? '' ?>" placeholder="Contoh: 1500000">
                    </div>
                    <div class="col-md-4">
                        <label for="fasilitas" class="form-label">Fasilitas</label>
                        <input type="text" class="form-control" id="fasilitas" name="fasilitas" 
                               value="<?= $filters['fasilitas'] ?? '' ?>" placeholder="Contoh: WiFi, AC">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Cari
                        </button>
                        <a href="<?= base_url('kost') ?>" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Count -->
    <div class="row mb-3">
        <div class="col">
            <p class="text-muted">
                Menampilkan <strong><?= count($kosts) ?></strong> hasil
                <?php if (!empty($filters['kecamatan'])): ?>
                    di <strong><?= $filters['kecamatan'] ?></strong>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- Results -->
    <div class="row">
        <?php if (!empty($kosts)): ?>
            <?php foreach ($kosts as $kost): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover shadow-sm h-100">
                        <img src="<?= base_url('uploads/kost/default.jpg') ?>" 
                             class="card-img-top" alt="<?= $kost['nama_kost'] ?>" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $kost['nama_kost'] ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <i class="fas fa-map-marker-alt me-1"></i><?= $kost['alamat'] ?>
                            </p>
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-door-closed me-1"></i>
                                    <?= $kost['kamar_tersedia'] ?? 0 ?> Kamar Tersedia
                                </small>
                            </div>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">
                                        Mulai Rp <?= number_format($kost['min_harga'] ?? 0, 0, ',', '.') ?>
                                    </span>
                                    <a href="<?= base_url('kost/' . $kost['id']) ?>" class="btn btn-sm btn-primary">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-home fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Tidak ada kost ditemukan</h4>
                    <p class="text-muted">Coba ubah filter pencarian Anda</p>
                    <a href="<?= base_url('kost') ?>" class="btn btn-primary">Reset Pencarian</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>