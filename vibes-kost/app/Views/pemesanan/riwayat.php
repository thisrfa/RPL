<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Riwayat Pemesanan</h2>
            <p class="text-muted">Lihat semua riwayat pemesanan kost Anda</p>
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
                                <th>Kost</th>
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
                                    <td><strong><?= $pemesanan['kode_booking'] ?></strong></td>
                                    <td>
                                        <?php 
                                        $kamar = $this->kamarModel->find($pemesanan['kamar_id']);
                                        $kost = $this->kostModel->find($kamar['kost_id']);
                                        echo $kost['nama_kost'] . ' - ' . $kamar['nomor_kamar']; 
                                        ?>
                                    </td>
                                    <td><?= date('d M Y', strtotime($pemesanan['tanggal_masuk'])) ?></td>
                                    <td><?= $pemesanan['durasi_sewa'] ?> bulan</td>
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
                                    <td><?= date('d M Y H:i', strtotime($pemesanan['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('pemesanan/' . $pemesanan['id']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <?php if ($pemesanan['status'] == 'menunggu_pembayaran'): ?>
                                            <a href="<?= base_url('pembayaran/create/' . $pemesanan['id']) ?>" class="btn btn-sm btn-success">
                                                <i class="fas fa-upload"></i> Bayar
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada riwayat pemesanan</h4>
                    <p class="text-muted">Mulai pesan kost pertama Anda</p>
                    <a href="<?= base_url('kost') ?>" class="btn btn-primary">Cari Kost</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>