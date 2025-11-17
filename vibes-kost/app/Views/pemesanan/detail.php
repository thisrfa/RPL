<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-receipt me-2 text-primary"></i>Detail Pemesanan
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($pemesanan)): ?>
                        <!-- Alert Success -->
                        <?php if (session()->get('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= session()->get('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->get('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= session()->get('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Debug Info -->
                        <div class="alert alert-info">
                            <h6>Debug Info:</h6>
                            <p class="mb-1">Pemesanan ID: <strong><?= $pemesanan['id'] ?></strong></p>
                            <p class="mb-1">Status: <strong><?= $pemesanan['status'] ?></strong></p>
                            <p class="mb-1">User Role: <strong><?= session()->get('role') ?></strong></p>
                            <p class="mb-0">Penyewa ID: <strong><?= $pemesanan['penyewa_id'] ?></strong> | Session User ID: <strong><?= session()->get('user_id') ?></strong></p>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Informasi Pemesanan</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Kode Booking</strong></td>
                                        <td>: <span class="badge bg-primary"><?= $pemesanan['kode_booking'] ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kost</strong></td>
                                        <td>: <?= $pemesanan['nama_kost'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kamar</strong></td>
                                        <td>: <?= $pemesanan['nomor_kamar'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Masuk</strong></td>
                                        <td>: <?= date('d M Y', strtotime($pemesanan['tanggal_masuk'])) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Durasi Sewa</strong></td>
                                        <td>: <?= $pemesanan['durasi_sewa'] ?> bulan</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">Status & Pembayaran</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Status</strong></td>
                                        <td>
                                            : 
                                            <?php
                                            $status_badge = [
                                                'menunggu_pembayaran' => 'warning',
                                                'menunggu_verifikasi' => 'info',
                                                'lunas' => 'success',
                                                'ditolak' => 'danger',
                                                'dibatalkan' => 'secondary'
                                            ];
                                            $status_text = [
                                                'menunggu_pembayaran' => 'Menunggu Pembayaran',
                                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                'lunas' => 'Lunas',
                                                'ditolak' => 'Ditolak',
                                                'dibatalkan' => 'Dibatalkan'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $status_badge[$pemesanan['status']] ?>">
                                                <?= $status_text[$pemesanan['status']] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Biaya</strong></td>
                                        <td>: <span class="fw-bold text-primary">Rp <?= number_format($pemesanan['total_biaya'], 0, ',', '.') ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Pemesanan</strong></td>
                                        <td>: <?= date('d M Y H:i', strtotime($pemesanan['created_at'])) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <?php if (!empty($pemesanan['catatan'])): ?>
                            <hr>
                            <div class="mb-3">
                                <strong>Catatan:</strong>
                                <p class="mb-0"><?= $pemesanan['catatan'] ?></p>
                            </div>
                        <?php endif; ?>

                        <!-- Actions berdasarkan status -->
                        <div class="mt-4">
                            <?php if ($pemesanan['status'] == 'menunggu_pembayaran'): ?>
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-info-circle me-2"></i>Langkah Selanjutnya</h6>
                                    <p class="mb-3">Silakan lakukan pembayaran untuk mengkonfirmasi pemesanan Anda.</p>
                                    <div class="d-grid gap-2 d-md-flex">
                                        <a href="<?= base_url('pembayaran/create/' . $pemesanan['id']) ?>" class="btn btn-success btn-lg">
                                            <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                                        </a>
                                        <a href="<?= base_url('pemesanan/' . $pemesanan['id'] . '/batalkan') ?>" class="btn btn-outline-danger btn-lg" onclick="return confirm('Yakin ingin membatalkan pemesanan?')">
                                            <i class="fas fa-times me-2"></i>Batalkan Pemesanan
                                        </a>
                                    </div>
                                </div>
                            <?php elseif ($pemesanan['status'] == 'menunggu_verifikasi'): ?>
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-clock me-2"></i>Menunggu Verifikasi</h6>
                                    <p class="mb-0">Pembayaran Anda sedang menunggu verifikasi dari pemilik kost. Biasanya membutuhkan waktu 1-2 hari kerja.</p>
                                    <div class="mt-2">
                                        <a href="<?= base_url('pembayaran/verifikasi') ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Lihat Status Verifikasi
                                        </a>
                                    </div>
                                </div>
                            <?php elseif ($pemesanan['status'] == 'lunas'): ?>
                                <div class="alert alert-success">
                                    <h6><i class="fas fa-check-circle me-2"></i>Pemesanan Dikonfirmasi</h6>
                                    <p class="mb-0">Pembayaran Anda telah diverifikasi. Silakan menempati kamar sesuai tanggal yang telah ditentukan.</p>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-secondary">
                                    <h6><i class="fas fa-info-circle me-2"></i>Status: <?= $pemesanan['status'] ?></h6>
                                    <p class="mb-0">Pemesanan dalam status <?= $pemesanan['status'] ?>.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-circle fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Data pemesanan tidak ditemukan</h4>
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-primary">Kembali ke Dashboard</a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                        <a href="<?= base_url('kost') ?>" class="btn btn-outline-primary">
                            <i class="fas fa-home me-2"></i>Cari Kost Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>