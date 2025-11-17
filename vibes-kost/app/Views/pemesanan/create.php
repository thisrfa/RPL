<!-- Tambahkan di bagian atas form -->
<?php 
// Debug info
if (isset($kamar) && is_array($kamar)): 
?>
<div class="alert alert-info">
    <h6>Debug Info:</h6>
    <p>Kamar ID: <?= $kamar['id'] ?? 'N/A' ?></p>
    <p>Kost: <?= $kamar['nama_kost'] ?? 'N/A' ?></p>
    <p>Nomor Kamar: <?= $kamar['nomor_kamar'] ?? 'N/A' ?></p>
    <p>Harga: Rp <?= number_format($kamar['harga_per_bulan'] ?? 0, 0, ',', '.') ?></p>
    <p>Status: <?= $kamar['status'] ?? 'N/A' ?></p>
</div>
<?php endif; ?>

<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-calendar-plus me-2 text-primary"></i>Pesan Kamar
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Room Info -->
                    <div class="alert alert-info">
                        <h5 class="alert-heading">Informasi Kamar</h5>
                        <p class="mb-1"><strong>Kost:</strong> <?= $kamar['nama_kost'] ?></p>
                        <p class="mb-1"><strong>Kamar:</strong> <?= $kamar['nomor_kamar'] ?></p>
                        <p class="mb-1"><strong>Harga/Bulan:</strong> Rp <?= number_format($kamar['harga_per_bulan'], 0, ',', '.') ?></p>
                        <p class="mb-0"><strong>Alamat:</strong> <?= $kamar['alamat'] ?></p>
                    </div>

                    <!-- Booking Form -->
                    <form action="<?= base_url('pemesanan/create/' . $kamar['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk *</label>
                                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" 
                                           min="<?= $min_date ?>" required>
                                    <div class="form-text">Pilih tanggal ketika Anda akan mulai menempati kamar</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="durasi_sewa" class="form-label">Durasi Sewa (Bulan) *</label>
                                    <select class="form-select" id="durasi_sewa" name="durasi_sewa" required>
                                        <option value="">Pilih Durasi</option>
                                        <option value="1">1 Bulan</option>
                                        <option value="3">3 Bulan</option>
                                        <option value="6">6 Bulan</option>
                                        <option value="12">12 Bulan</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" 
                                      placeholder="Tambahkan catatan khusus untuk pemilik kost..."></textarea>
                        </div>

                        <!-- Price Calculation -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Ringkasan Biaya</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <p class="mb-1">Harga per bulan:</p>
                                        <p class="mb-1">Durasi sewa:</p>
                                        <p class="mb-0 fw-bold">Total biaya:</p>
                                    </div>
                                    <div class="col-6 text-end">
                                        <p class="mb-1" id="harga-per-bulan">Rp <?= number_format($kamar['harga_per_bulan'], 0, ',', '.') ?></p>
                                        <p class="mb-1" id="durasi-text">-</p>
                                        <p class="mb-0 fw-bold text-primary" id="total-biaya">Rp 0</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Konfirmasi Pemesanan
                            </button>
                            <a href="<?= base_url('kost/' . $kamar['kost_id']) ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hargaPerBulan = <?= $kamar['harga_per_bulan'] ?>;
    const durasiSelect = document.getElementById('durasi_sewa');
    const durasiText = document.getElementById('durasi-text');
    const totalBiaya = document.getElementById('total-biaya');

    function calculateTotal() {
        const durasi = parseInt(durasiSelect.value) || 0;
        const total = hargaPerBulan * durasi;
        
        durasiText.textContent = durasi + ' bulan';
        totalBiaya.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    durasiSelect.addEventListener('change', calculateTotal);
    
    // Set min date to tomorrow
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    document.getElementById('tanggal_masuk').min = tomorrow.toISOString().split('T')[0];
});
</script>
<?= $this->endSection() ?>