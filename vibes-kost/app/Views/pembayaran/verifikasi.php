<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Verifikasi Pembayaran</h2>
            <p class="text-muted">Verifikasi bukti pembayaran dari penyewa</p>
        </div>
    </div>

    <!-- Alert Messages -->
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

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (!empty($pembayarans)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Penyewa</th>
                                <th>Kost & Kamar</th>
                                <th>Nominal</th>
                                <th>Tanggal Transfer</th>
                                <th>Bank Pengirim</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pembayarans as $pembayaran): ?>
                                <tr>
                                    <td>
                                        <strong><?= $pembayaran['kode_booking'] ?></strong>
                                    </td>
                                    <td>
                                        <div><?= $pembayaran['penyewa_nama'] ?></div>
                                        <small class="text-muted"><?= $pembayaran['penyewa_email'] ?></small>
                                    </td>
                                    <td>
                                        <div><?= $pembayaran['nama_kost'] ?></div>
                                        <small class="text-muted">Kamar <?= $pembayaran['nomor_kamar'] ?></small>
                                    </td>
                                    <td>
                                        <strong class="text-primary">
                                            Rp <?= number_format($pembayaran['nominal_bayar'], 0, ',', '.') ?>
                                        </strong>
                                    </td>
                                    <td><?= date('d M Y', strtotime($pembayaran['tanggal_transfer'])) ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= $pembayaran['bank_pengirim'] ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">Menunggu Verifikasi</span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal<?= $pembayaran['id'] ?>">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                            <button type="button" class="btn btn-sm btn-success" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#verifikasiModal<?= $pembayaran['id'] ?>">
                                                <i class="fas fa-check"></i> Verifikasi
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Detail Modal -->
                                <div class="modal fade" id="detailModal<?= $pembayaran['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Pembayaran - <?= $pembayaran['kode_booking'] ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Informasi Penyewa</h6>
                                                        <p><strong>Nama:</strong> <?= $pembayaran['penyewa_nama'] ?></p>
                                                        <p><strong>Email:</strong> <?= $pembayaran['penyewa_email'] ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Informasi Kost</h6>
                                                        <p><strong>Kost:</strong> <?= $pembayaran['nama_kost'] ?></p>
                                                        <p><strong>Kamar:</strong> <?= $pembayaran['nomor_kamar'] ?></p>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Detail Pembayaran</h6>
                                                        <p><strong>Nominal:</strong> Rp <?= number_format($pembayaran['nominal_bayar'], 0, ',', '.') ?></p>
                                                        <p><strong>Tanggal Transfer:</strong> <?= date('d M Y', strtotime($pembayaran['tanggal_transfer'])) ?></p>
                                                        <p><strong>Bank Pengirim:</strong> <?= $pembayaran['bank_pengirim'] ?></p>
                                                        <p><strong>Nama Pengirim:</strong> <?= $pembayaran['nama_pengirim'] ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Bukti Transfer</h6>
                                                        <?php if ($pembayaran['bukti_transfer']): ?>
                                                            <img src="<?= base_url('uploads/bukti_bayar/' . $pembayaran['bukti_transfer']) ?>" 
                                                                 class="img-fluid rounded border" 
                                                                 alt="Bukti Transfer"
                                                                 style="max-height: 200px;">
                                                            <div class="mt-2">
                                                                <a href="<?= base_url('uploads/bukti_bayar/' . $pembayaran['bukti_transfer']) ?>" 
                                                                   target="_blank" 
                                                                   class="btn btn-sm btn-outline-primary">
                                                                    <i class="fas fa-expand"></i> Lihat Full Size
                                                                </a>
                                                            </div>
                                                        <?php else: ?>
                                                            <p class="text-muted">Bukti transfer tidak tersedia</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Verifikasi Modal -->
                                <div class="modal fade" id="verifikasiModal<?= $pembayaran['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Verifikasi Pembayaran</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="<?= base_url('pembayaran/verifikasi/' . $pembayaran['id']) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <div class="modal-body">
                                                    <p>Verifikasi pembayaran untuk:</p>
                                                    <ul>
                                                        <li><strong>Kode Booking:</strong> <?= $pembayaran['kode_booking'] ?></li>
                                                        <li><strong>Penyewa:</strong> <?= $pembayaran['penyewa_nama'] ?></li>
                                                        <li><strong>Nominal:</strong> Rp <?= number_format($pembayaran['nominal_bayar'], 0, ',', '.') ?></li>
                                                    </ul>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label">Status Verifikasi</label>
                                                        <div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="action" id="terima<?= $pembayaran['id'] ?>" value="terima" checked>
                                                                <label class="form-check-label text-success" for="terima<?= $pembayaran['id'] ?>">
                                                                    <i class="fas fa-check-circle"></i> Terima
                                                                </label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="action" id="tolak<?= $pembayaran['id'] ?>" value="tolak">
                                                                <label class="form-check-label text-danger" for="tolak<?= $pembayaran['id'] ?>">
                                                                    <i class="fas fa-times-circle"></i> Tolak
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3" id="alasanContainer<?= $pembayaran['id'] ?>" style="display: none;">
                                                        <label for="alasan_penolakan<?= $pembayaran['id'] ?>" class="form-label">Alasan Penolakan</label>
                                                        <textarea class="form-control" id="alasan_penolakan<?= $pembayaran['id'] ?>" name="alasan_penolakan" rows="3" placeholder="Masukkan alasan penolakan..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Proses Verifikasi</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Tidak ada pembayaran yang menunggu verifikasi</h4>
                    <p class="text-muted">Semua pembayaran sudah diverifikasi</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle alasan penolakan berdasarkan pilihan
    const modalElements = document.querySelectorAll('[id^="verifikasiModal"]');
    
    modalElements.forEach(modalElement => {
        const pembayaranId = modalElement.id.replace('verifikasiModal', '');
        const terimaRadio = document.getElementById('terima' + pembayaranId);
        const tolakRadio = document.getElementById('tolak' + pembayaranId);
        const alasanContainer = document.getElementById('alasanContainer' + pembayaranId);
        
        function toggleAlasan() {
            if (tolakRadio.checked) {
                alasanContainer.style.display = 'block';
            } else {
                alasanContainer.style.display = 'none';
            }
        }
        
        terimaRadio.addEventListener('change', toggleAlasan);
        tolakRadio.addEventListener('change', toggleAlasan);
        
        // Initialize state
        toggleAlasan();
    });
});
</script>
<?= $this->endSection() ?>