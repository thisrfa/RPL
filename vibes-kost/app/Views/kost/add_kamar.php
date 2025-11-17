<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('pemilik/kost') ?>">Kelola Kost</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('kost/' . $kost['id'] . '/kamar') ?>">Kamar - <?= $kost['nama_kost'] ?></a></li>
            <li class="breadcrumb-item active">Tambah Kamar</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-plus me-2 text-primary"></i>Tambah Kamar Baru
                    </h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">Kost: <strong><?= $kost['nama_kost'] ?></strong></p>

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

                    <form action="<?= base_url('kost/' . $kost['id'] . '/kamar/add') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomor_kamar" class="form-label">Nomor Kamar *</label>
                                    <input type="text" class="form-control" id="nomor_kamar" name="nomor_kamar" 
                                           value="<?= old('nomor_kamar') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="harga_per_bulan" class="form-label">Harga per Bulan *</label>
                                    <input type="number" class="form-control" id="harga_per_bulan" name="harga_per_bulan" 
                                           value="<?= old('harga_per_bulan') ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="luas_kamar" class="form-label">Luas Kamar</label>
                                    <input type="text" class="form-control" id="luas_kamar" name="luas_kamar" 
                                           value="<?= old('luas_kamar') ?>" placeholder="Contoh: 3x4 meter">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="tersedia" selected>Tersedia</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="fasilitas" class="form-label">Fasilitas Kamar</label>
                            <textarea class="form-control" id="fasilitas" name="fasilitas" rows="3" placeholder="Contoh: AC, WiFi, Kamar Mandi Dalam, Lemari, Kasur"><?= old('fasilitas') ?></textarea>
                            <div class="form-text">Pisahkan dengan koma</div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi Kamar</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= old('deskripsi') ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label">Foto Kamar</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            <div class="form-text">Format: JPG, JPEG, PNG (Maksimal 2MB)</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Simpan Kamar
                            </button>
                            <a href="<?= base_url('kost/' . $kost['id'] . '/kamar') ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>