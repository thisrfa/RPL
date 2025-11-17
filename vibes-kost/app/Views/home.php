<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Temukan Kost Impian Anda</h1>
                <p class="lead mb-4">Sistem informasi kost-kostan terbaik di sekitar Mendalo - Sungai Duren. Cari, pesan, dan bayar secara online dengan mudah.</p>
                <a href="<?= base_url('kost') ?>" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-search me-2"></i>Cari Kost
                </a>
                <?php if (!session()->get('logged_in')): ?>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                    </a>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-home" style="font-size: 300px; opacity: 0.8;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="fw-bold">Mengapa Memilih Vibes Kost?</h2>
                <p class="text-muted">Kami menyediakan pengalaman mencari kost yang mudah dan terpercaya</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm card-hover h-100">
                    <div class="card-body text-center p-4">
                        <div class="text-primary mb-3">
                            <i class="fas fa-search fa-3x"></i>
                        </div>
                        <h5 class="card-title">Pencarian Mudah</h5>
                        <p class="card-text">Cari kost berdasarkan lokasi, harga, dan fasilitas dengan filter yang lengkap</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm card-hover h-100">
                    <div class="card-body text-center p-4">
                        <div class="text-success mb-3">
                            <i class="fas fa-mobile-alt fa-3x"></i>
                        </div>
                        <h5 class="card-title">Booking Online</h5>
                        <p class="card-text">Pesan kamar kost secara online kapan saja dan di mana saja</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm card-hover h-100">
                    <div class="card-body text-center p-4">
                        <div class="text-warning mb-3">
                            <i class="fas fa-shield-alt fa-3x"></i>
                        </div>
                        <h5 class="card-title">Pembayaran Aman</h5>
                        <p class="card-text">Sistem pembayaran yang aman dengan verifikasi yang terpercaya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Kost Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <h3 class="fw-bold">Kost Terbaru</h3>
                <p class="text-muted">Temukan kost-kost terbaru di sekitar Anda</p>
            </div>
            <div class="col-auto">
                <a href="<?= base_url('kost') ?>" class="btn btn-primary">Lihat Semua</a>
            </div>
        </div>
        <div class="row">
            <?php if (!empty($recent_kosts)): ?>
                <?php foreach ($recent_kosts as $kost): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card card-hover shadow-sm">
                            <img src="<?= base_url('uploads/kost/' . ($kost['foto'] ?? 'default.jpg')) ?>" class="card-img-top" alt="<?= $kost['nama_kost'] ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= $kost['nama_kost'] ?></h5>
                                <p class="card-text text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i><?= $kost['kecamatan'] ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">Rp <?= number_format($kost['min_harga'] ?? 0, 0, ',', '.') ?></span>
                                    <a href="<?= base_url('kost/' . $kost['id']) ?>" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-4">
                    <p class="text-muted">Belum ada kost yang tersedia</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>