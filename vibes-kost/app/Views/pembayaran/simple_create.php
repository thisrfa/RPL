<!DOCTYPE html>
<html>
<head>
    <title>Test Pembayaran Sederhana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Test Pembayaran - Form Sederhana</h1>
        
        <?php 
        // Ambil pemesanan_id dari URL segment
        $pemesanan_id = $pemesanan_id ?? 1;
        ?>
        
        <?php if (session()->get('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach (session()->get('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->get('error')): ?>
            <div class="alert alert-danger">
                <?= session()->get('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->get('success')): ?>
            <div class="alert alert-success">
                <?= session()->get('success') ?>
            </div>
        <?php endif; ?>

        <form action="/pembayaran/create/<?= $pemesanan_id ?>" method="post" enctype="multipart/form-data">
            <!-- CSRF Token -->
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            
            <div class="mb-3">
                <label for="nominal_bayar" class="form-label">Nominal Pembayaran</label>
                <input type="number" class="form-control" id="nominal_bayar" name="nominal_bayar" value="1000000" required>
            </div>

            <div class="mb-3">
                <label for="tanggal_transfer" class="form-label">Tanggal Transfer</label>
                <input type="date" class="form-control" id="tanggal_transfer" name="tanggal_transfer" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="mb-3">
                <label for="bank_pengirim" class="form-label">Bank Pengirim</label>
                <select class="form-control" id="bank_pengirim" name="bank_pengirim" required>
                    <option value="">Pilih Bank</option>
                    <option value="BCA" selected>BCA</option>
                    <option value="BRI">BRI</option>
                    <option value="BNI">BNI</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="nama_pengirim" class="form-label">Nama Pengirim</label>
                <input type="text" class="form-control" id="nama_pengirim" name="nama_pengirim" value="Test User" required>
            </div>

            <div class="mb-3">
                <label for="bukti_transfer" class="form-label">Bukti Transfer</label>
                <input type="file" class="form-control" id="bukti_transfer" name="bukti_transfer" required>
                <small class="form-text text-muted">Upload gambar bukti transfer (JPG, PNG, max 2MB)</small>
            </div>

            <button type="submit" class="btn btn-primary">Submit Pembayaran</button>
        </form>

        <div class="mt-4">
            <h3>Debug Info:</h3>
            <p>Pemesanan ID: <strong><?= $pemesanan_id ?></strong></p>
            <p>Current URL: <span id="currentUrl"></span></p>
            <p><a href="/get-pemesanan-id" target="_blank">Cek ID Pemesanan yang Valid</a></p>
        </div>
    </div>

    <script>
        document.getElementById('currentUrl').textContent = window.location.href;
    </script>
</body>
</html>