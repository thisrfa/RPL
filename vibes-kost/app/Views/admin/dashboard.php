<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="card-title">Selamat Datang, <?= $user['nama'] ?>!</h3>
                            <p class="card-text mb-0">Dashboard Administrator - Kelola sistem Vibes Kost</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cog fa-3x opacity-50"></i>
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
                    <i class="fas fa-users fa-2x text-primary mb-3"></i>
                    <h3><?= $total_users ?? 0 ?></h3>
                    <p class="text-muted mb-0">Total Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-home fa-2x text-success mb-3"></i>
                    <h3><?= $total_kosts ?? 0 ?></h3>
                    <p class="text-muted mb-0">Total Kost</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-check fa-2x text-warning mb-3"></i>
                    <h3><?= $total_pemesanans ?? 0 ?></h3>
                    <p class="text-muted mb-0">Total Pemesanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave fa-2x text-info mb-3"></i>
                    <h3><?= count($pembayarans ?? []) ?></h3>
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
                    <h5 class="card-title mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Admin Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-users me-2"></i>Kelola User
                        </a>
                        <a href="<?= base_url('admin/backup') ?>" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-database me-2"></i>Backup Data
                        </a>
                        <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-outline-info btn-lg">
                            <i class="fas fa-check-circle me-2"></i>Verifikasi Pembayaran
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Payments Waiting -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-clock me-2 text-warning"></i>Pembayaran Menunggu Verifikasi</h5>
                    <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($pembayarans)): ?>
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
                                    <?php foreach ($pembayarans as $pembayaran): ?>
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