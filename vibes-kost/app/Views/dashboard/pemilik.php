<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="card-title">Selamat Datang, <?= $user['nama'] ?>!</h3>
                            <p class="card-text mb-0">Dashboard Pemilik Kost - Kelola properti Anda dengan mudah</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Stats -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-home fa-2x text-primary mb-3"></i>
                    <h3><?= $total_kost ?? 0 ?></h3>
                    <p class="text-muted mb-0">Total Kost</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-door-open fa-2x text-success mb-3"></i>
                    <h3><?= $total_kamar_tersedia ?? 0 ?></h3>
                    <p class="text-muted mb-0">Kamar Tersedia</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-check fa-2x text-warning mb-3"></i>
                    <h3><?= $total_pemesanan ?? 0 ?></h3>
                    <p class="text-muted mb-0">Total Pemesanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave fa-2x text-info mb-3"></i>
                    <h3><?= count($pembayaran_menunggu ?? []) ?></h3>
                    <p class="text-muted mb-0">Pembayaran Menunggu</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('pemilik/kost') ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Kelola Kost
                        </a>
                        <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-check-circle me-2"></i>Verifikasi Pembayaran
                        </a>
                        <a href="<?= base_url('pemilik/pemesanan') ?>" class="btn btn-outline-info btn-lg">
                            <i class="fas fa-list me-2"></i>Lihat Pemesanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <?php if (!empty($notifikasis)): ?>
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-bell me-2 text-primary"></i>Notifikasi Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach (array_slice($notifikasis, 0, 3) as $notif): ?>
                            <div class="border-start border-3 border-primary ps-3 mb-3">
                                <h6 class="mb-1"><?= $notif['judul'] ?></h6>
                                <p class="text-muted small mb-1"><?= $notif['pesan'] ?></p>
                                <small class="text-muted"><?= date('d M Y H:i', strtotime($notif['created_at'])) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Payments Waiting -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-clock me-2 text-warning"></i>Pembayaran Menunggu Verifikasi</h5>
                    <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($pembayaran_menunggu)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Penyewa</th>
                                        <th>Kost</th>
                                        <th>Nominal</th>
                                        <th>Tanggal Transfer</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pembayaran_menunggu as $pembayaran): ?>
                                        <tr>
                                            <td><strong><?= $pembayaran['kode_booking'] ?></strong></td>
                                            <td><?= $pembayaran['penyewa_nama'] ?></td>
                                            <td><?= $pembayaran['nama_kost'] ?> - <?= $pembayaran['nomor_kamar'] ?></td>
                                            <td>Rp <?= number_format($pembayaran['nominal_bayar'], 0, ',', '.') ?></td>
                                            <td><?= date('d M Y', strtotime($pembayaran['tanggal_transfer'])) ?></td>
                                            <td>
                                                <a href="<?= base_url('pembayaran/' . $pembayaran['id']) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-sm btn-success">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada pembayaran yang menunggu verifikasi</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>