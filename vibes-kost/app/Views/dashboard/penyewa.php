<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="card-title">Selamat Datang, <?= $user['nama'] ?>!</h3>
                            <p class="card-text mb-0">Apa yang ingin Anda lakukan hari ini?</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-home fa-3x opacity-50"></i>
                        </div>
                    </div>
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
                        <a href="<?= base_url('kost') ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-search me-2"></i>Cari Kost
                        </a>
                        <a href="<?= base_url('pemesanan/riwayat') ?>" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-history me-2"></i>Riwayat Pemesanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-bell me-2 text-primary"></i>Notifikasi</h5>
                    <?php if (!empty($notifikasis)): ?>
                        <span class="badge bg-primary"><?= count($notifikasis) ?> baru</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if (!empty($notifikasis)): ?>
                        <?php foreach (array_slice($notifikasis, 0, 5) as $notif): ?>
                            <div class="border-start border-3 border-primary ps-3 mb-3">
                                <h6 class="mb-1"><?= $notif['judul'] ?></h6>
                                <p class="text-muted small mb-1"><?= $notif['pesan'] ?></p>
                                <small class="text-muted"><?= date('d M Y H:i', strtotime($notif['created_at'])) ?></small>
                            </div>
                        <?php endforeach; ?>
                        <div class="text-center">
                            <a href="<?= base_url('notifikasi') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">Tidak ada notifikasi</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-calendar-check me-2 text-success"></i>Pemesanan Terbaru</h5>
                    <a href="<?= base_url('pemesanan/riwayat') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($pemesanans)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Kost</th>
                                        <th>Tanggal Masuk</th>
                                        <th>Total Biaya</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pemesanans as $pemesanan): ?>
                                        <tr>
                                            <td><strong><?= $pemesanan['kode_booking'] ?></strong></td>
                                            <td><?= $pemesanan['nama_kost'] ?> - <?= $pemesanan['nomor_kamar'] ?></td>
                                            <td><?= date('d M Y', strtotime($pemesanan['tanggal_masuk'])) ?></td>
                                            <td>Rp <?= number_format($pemesanan['total_biaya'], 0, ',', '.') ?></td>
                                            <td>
                                                <?php
                                                $status_badge = [
                                                    'menunggu_pembayaran' => 'warning',
                                                    'menunggu_verifikasi' => 'info',
                                                    'lunas' => 'success',
                                                    'ditolak' => 'danger',
                                                    'dibatalkan' => 'secondary'
                                                ];
                                                ?>
                                                <span class="badge bg-<?= $status_badge[$pemesanan['status']] ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $pemesanan['status'])) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('pemesanan/' . $pemesanan['id']) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($pemesanan['status'] == 'menunggu_pembayaran'): ?>
                                                    <a href="<?= base_url('pembayaran/create/' . $pemesanan['id']) ?>" class="btn btn-sm btn-success">
                                                        <i class="fas fa-upload"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada pemesanan</p>
                            <a href="<?= base_url('kost') ?>" class="btn btn-primary">Cari Kost Sekarang</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>