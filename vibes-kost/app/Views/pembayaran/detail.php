<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-receipt me-2 text-primary"></i>Detail Pembayaran
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($pembayaran)): ?>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Informasi Pemesanan</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Kode Booking</strong></td>
                                        <td>: <?= $pembayaran['kode_booking'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kost</strong></td>
                                        <td>: <?= $pembayaran['nama_kost'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kamar</strong></td>
                                        <td>: <?= $pembayaran['nomor_kamar'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Masuk</strong></td>
                                        <td>: <?= date('d M Y', strtotime($pembayaran['tanggal_masuk'])) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Durasi Sewa</strong></td>
                                        <td>: <?= $pembayaran['durasi_sewa'] ?> bulan</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Biaya</strong></td>
                                        <td>: Rp <?= number_format($pembayaran['total_biaya'], 0, ',', '.') ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">Informasi Pembayaran</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Nominal Bayar</strong></td>
                                        <td>: Rp <?= number_format($pembayaran['nominal_bayar'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Transfer</strong></td>
                                        <td>: <?= date('d M Y', strtotime($pembayaran['tanggal_transfer'])) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Bank Pengirim</strong></td>
                                        <td>: <?= $pembayaran['bank_pengirim'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama Pengirim</strong></td>
                                        <td>: <?= $pembayaran['nama_pengirim'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status</strong></td>
                                        <td>
                                            : 
                                            <?php
                                            $status_badge = [
                                                'menunggu_verifikasi' => 'warning',
                                                'diterima' => 'success',
                                                'ditolak' => 'danger'
                                            ];
                                            $status_text = [
                                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                'diterima' => 'Diterima',
                                                'ditolak' => 'Ditolak'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $status_badge[$pembayaran['status']] ?>">
                                                <?= $status_text[$pembayaran['status']] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php if ($pembayaran['status'] === 'ditolak' && !empty($pembayaran['alasan_penolakan'])): ?>
                                        <tr>
                                            <td><strong>Alasan Penolakan</strong></td>
                                            <td>: <?= $pembayaran['alasan_penolakan'] ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if ($pembayaran['status'] === 'diterima'): ?>
                                        <tr>
                                            <td><strong>Diverifikasi Oleh</strong></td>
                                            <td>: <?= $pembayaran['verifier_nama'] ?? 'System' ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Verifikasi</strong></td>
                                            <td>: <?= date('d M Y H:i', strtotime($pembayaran['verified_at'])) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <!-- Bukti Transfer -->
                        <div class="text-center">
                            <h6 class="fw-bold mb-3">Bukti Transfer</h6>
                            <?php if ($pembayaran['bukti_transfer']): ?>
                                <img src="<?= base_url('uploads/bukti_bayar/' . $pembayaran['bukti_transfer']) ?>" 
                                     class="img-fluid rounded border" 
                                     alt="Bukti Transfer"
                                     style="max-height: 400px;">
                                <div class="mt-3">
                                    <a href="<?= base_url('uploads/bukti_bayar/' . $pembayaran['bukti_transfer']) ?>" 
                                       target="_blank" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-expand me-2"></i>Lihat Full Size
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Bukti transfer tidak tersedia
                                </div>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-circle fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Data pembayaran tidak ditemukan</h4>
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-primary">Kembali ke Dashboard</a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <?php if (session()->get('role') === 'pemilik_kost' || session()->get('role') === 'admin'): ?>
                            <?php if ($pembayaran['status'] === 'menunggu_verifikasi'): ?>
                                <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-primary">
                                    <i class="fas fa-check-circle me-2"></i>Verifikasi Pembayaran
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>