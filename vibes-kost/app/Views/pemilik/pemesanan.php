<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Pemesanan Kost</h2>
            <p class="text-muted">Kelola semua pemesanan kost Anda</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (!empty($pemesanans)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Penyewa</th>
                                <th>Kost & Kamar</th>
                                <th>Tanggal Masuk</th>
                                <th>Durasi</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Tanggal Pemesanan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pemesanans as $pemesanan): ?>
                                <tr>
                                    <td>
                                        <strong><?= $pemesanan['kode_booking'] ?></strong>
                                    </td>
                                    <td>
                                        <div><?= $pemesanan['penyewa_nama'] ?></div>
                                        <small class="text-muted"><?= $pemesanan['penyewa_email'] ?? '' ?></small>
                                    </td>
                                    <td>
                                        <div><?= $pemesanan['nama_kost'] ?></div>
                                        <small class="text-muted">Kamar <?= $pemesanan['nomor_kamar'] ?></small>
                                    </td>
                                    <td><?= date('d M Y', strtotime($pemesanan['tanggal_masuk'])) ?></td>
                                    <td><?= $pemesanan['durasi_sewa'] ?> bulan</td>
                                    <td>
                                        <strong class="text-primary">
                                            Rp <?= number_format($pemesanan['total_biaya'], 0, ',', '.') ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?php
                                        $status_badge = [
                                            'menunggu_pembayaran' => 'warning',
                                            'menunggu_verifikasi' => 'info',
                                            'lunas' => 'success',
                                            'ditolak' => 'danger',
                                            'dibatalkan' => 'secondary'
                                        ];
                                        $status_text = [
                                            'menunggu_pembayaran' => 'Menunggu Bayar',
                                            'menunggu_verifikasi' => 'Verifikasi',
                                            'lunas' => 'Lunas',
                                            'ditolak' => 'Ditolak',
                                            'dibatalkan' => 'Batal'
                                        ];
                                        ?>
                                        <span class="badge bg-<?= $status_badge[$pemesanan['status']] ?>">
                                            <?= $status_text[$pemesanan['status']] ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y H:i', strtotime($pemesanan['created_at'])) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('pemesanan/' . $pemesanan['id']) ?>" class="btn btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($pemesanan['status'] == 'menunggu_verifikasi'): ?>
                                                <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-outline-success">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada pemesanan</h4>
                    <p class="text-muted">Belum ada yang memesan kost Anda</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>