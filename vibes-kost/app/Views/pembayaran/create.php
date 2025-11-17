<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-upload me-2 text-success"></i>Upload Bukti Pembayaran
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Booking Info -->
                    <div class="alert alert-info">
                        <h5 class="alert-heading">Informasi Pemesanan</h5>
                        <p class="mb-1"><strong>Kode Booking:</strong> <?= $pemesanan['kode_booking'] ?></p>
                        <p class="mb-1"><strong>Kost:</strong> <?= $pemesanan['nama_kost'] ?> - Kamar <?= $pemesanan['nomor_kamar'] ?></p>
                        <p class="mb-1"><strong>Total Biaya:</strong> Rp <?= number_format($pemesanan['total_biaya'], 0, ',', '.') ?></p>
                        <p class="mb-0"><strong>Tanggal Masuk:</strong> <?= date('d M Y', strtotime($pemesanan['tanggal_masuk'])) ?></p>
                    </div>

                    <!-- Alert Messages -->
                    <?php if (session()->get('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                <?php foreach (session()->get('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->get('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->get('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Payment Form -->
                    <form action="<?= base_url('pembayaran/create/' . $pemesanan['id']) ?>" method="post" enctype="multipart/form-data" id="formPembayaran">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nominal_bayar" class="form-label">Nominal Pembayaran *</label>
                                    <input type="number" class="form-control" id="nominal_bayar" name="nominal_bayar" 
                                           value="<?= $pemesanan['total_biaya'] ?>" required
                                           min="100000" step="1000">
                                    <div class="form-text">Masukkan jumlah yang Anda transfer</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_transfer" class="form-label">Tanggal Transfer *</label>
                                    <input type="date" class="form-control" id="tanggal_transfer" name="tanggal_transfer" 
                                           max="<?= date('Y-m-d') ?>" required>
                                    <div class="form-text">Pilih tanggal transfer</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bank_pengirim" class="form-label">Bank Pengirim *</label>
                                    <select class="form-select" id="bank_pengirim" name="bank_pengirim" required>
                                        <option value="">Pilih Bank</option>
                                        <?php foreach ($bank_list as $bank): ?>
                                            <option value="<?= $bank ?>"><?= $bank ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">Pilih bank yang digunakan</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_pengirim" class="form-label">Nama Pengirim *</label>
                                    <input type="text" class="form-control" id="nama_pengirim" name="nama_pengirim" 
                                           value="<?= session()->get('nama') ?>" required
                                           minlength="3" maxlength="100">
                                    <div class="form-text">Nama sesuai rekening pengirim</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="bukti_transfer" class="form-label">Bukti Transfer *</label>
                            <input type="file" class="form-control" id="bukti_transfer" name="bukti_transfer" 
                                   accept="image/jpeg,image/png,image/jpg" required>
                            <div class="form-text">
                                Format: JPG, JPEG, PNG (Maksimal 2MB). Pastikan bukti transfer jelas terbaca.
                            </div>
                            <div id="previewContainer" class="mt-2" style="display: none;">
                                <img id="previewImage" src="#" alt="Preview Bukti Transfer" class="img-fluid rounded border" style="max-height: 200px;">
                            </div>
                        </div>

                        <!-- Payment Instructions -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Instruksi Pembayaran</h6>
                                <ol class="mb-0">
                                    <li>Transfer sesuai total biaya ke rekening pemilik kost</li>
                                    <li>Upload bukti transfer yang jelas terbaca</li>
                                    <li>Tunggu verifikasi dari pemilik kost (1-2 hari kerja)</li>
                                    <li>Anda akan mendapat notifikasi ketika pembayaran diterima</li>
                                </ol>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                            </button>
                            <a href="<?= base_url('pemesanan/' . $pemesanan['id']) ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail Pemesanan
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
    // Set max date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_transfer').max = today;
    
    // Preview image sebelum upload
    const buktiTransferInput = document.getElementById('bukti_transfer');
    const previewContainer = document.getElementById('previewContainer');
    const previewImage = document.getElementById('previewImage');
    
    buktiTransferInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            previewContainer.style.display = 'none';
        }
    });
    
    // Validasi form sebelum submit
    const form = document.getElementById('formPembayaran');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        const nominal = document.getElementById('nominal_bayar').value;
        const totalBiaya = <?= $pemesanan['total_biaya'] ?>;
        
        if (parseInt(nominal) < totalBiaya) {
            e.preventDefault();
            alert('Nominal pembayaran harus sama atau lebih besar dari total biaya (Rp ' + totalBiaya.toLocaleString('id-ID') + ')');
            return false;
        }
        
        // Disable button selama proses submit
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    });
});
</script>
<?= $this->endSection() ?>