<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-plus me-2 text-primary"></i><?= isset($kost) ? 'Edit Kost' : 'Tambah Kost Baru' ?>
                    </h4>
                </div>
                <div class="card-body">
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

                    <form action="<?= isset($kost) ? base_url('kost/update/' . $kost['id']) : base_url('kost/create') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="nama_kost" class="form-label">Nama Kost *</label>
                            <input type="text" class="form-control" id="nama_kost" name="nama_kost" 
                                   value="<?= old('nama_kost', $kost['nama_kost'] ?? '') ?>" required>
                            <div class="form-text">Berikan nama yang menarik untuk kost Anda</div>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Lengkap *</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= old('alamat', $kost['alamat'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kecamatan" class="form-label">Kecamatan *</label>
                                    <select class="form-select" id="kecamatan" name="kecamatan" required>
                                        <option value="">Pilih Kecamatan</option>
                                        <?php foreach ($kecamatan_list as $kec): ?>
                                            <option value="<?= $kec ?>" <?= (old('kecamatan', $kost['kecamatan'] ?? '') == $kec) ? 'selected' : '' ?>>
                                                <?= $kec ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active" <?= (old('status', $kost['status'] ?? 'active') == 'active') ? 'selected' : '' ?>>Aktif</option>
                                        <option value="inactive" <?= (old('status', $kost['status'] ?? '') == 'inactive') ? 'selected' : '' ?>>Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi Kost</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= old('deskripsi', $kost['deskripsi'] ?? '') ?></textarea>
                            <div class="form-text">Jelaskan keunggulan dan fasilitas umum kost Anda</div>
                        </div>

                        <div class="mb-4">
                            <label for="peraturan" class="form-label">Peraturan Kost</label>
                            <textarea class="form-control" id="peraturan" name="peraturan" rows="3"><?= old('peraturan', $kost['peraturan'] ?? '') ?></textarea>
                            <div class="form-text">Tuliskan peraturan yang berlaku di kost Anda</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i><?= isset($kost) ? 'Update Kost' : 'Simpan Kost' ?>
                            </button>
                            <a href="<?= base_url('pemilik/kost') ?>" class="btn btn-outline-secondary">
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