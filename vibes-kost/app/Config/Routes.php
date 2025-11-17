<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Authentication Routes
$routes->get('/', 'Home::index');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

// Dashboard Routes
$routes->get('dashboard', 'DashboardController::index');

// Kost Routes
$routes->get('kost', 'KostController::index');
$routes->get('kost/(:num)', 'KostController::show/$1');
$routes->get('kost/create', 'KostController::create');
$routes->post('kost/create', 'KostController::create');
$routes->get('kost/(:num)/kamar', 'KostController::kamar/$1');
$routes->get('kost/(:num)/kamar/add', 'KostController::addKamar/$1');
$routes->post('kost/(:num)/kamar/add', 'KostController::addKamar/$1');

// Pemesanan Routes
$routes->get('pemesanan/create/(:num)', 'PemesananController::create/$1');
$routes->post('pemesanan/create/(:num)', 'PemesananController::create/$1');
$routes->get('pemesanan/(:num)', 'PemesananController::show/$1');
$routes->get('pemesanan/(:num)/batalkan', 'PemesananController::batalkan/$1');
$routes->get('pemesanan/riwayat', 'PemesananController::riwayat');

// Pembayaran Routes
$routes->get('pembayaran/create/(:num)', 'PembayaranController::create/$1');
$routes->post('pembayaran/create/(:num)', 'PembayaranController::create/$1');
$routes->get('pembayaran/verifikasi', 'PembayaranController::verifikasi');
$routes->get('pembayaran/(:num)', 'PembayaranController::detail/$1');
$routes->post('pembayaran/verifikasi/(:num)', 'PembayaranController::prosesVerifikasi/$1');

// Admin Routes
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('users', 'AdminController::users');
    $routes->get('backup', 'AdminController::backup');
    $routes->post('backup/create', 'AdminController::createBackup');
    $routes->post('backup/restore', 'AdminController::restoreBackup');
});

// Pemilik Kost Routes
// Pemilik Kost Routes
$routes->group('pemilik', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'PemilikController::dashboard');
    $routes->get('kost', 'PemilikController::kost');
    $routes->get('pemesanan', 'PemilikController::pemesanan');
});

// API Routes
$routes->group('api', function($routes) {
    $routes->post('login', 'Api\AuthController::login');
    $routes->post('register', 'Api\AuthController::register');
    $routes->get('kost', 'Api\KostController::index');
    $routes->get('kost/(:num)', 'Api\KostController::show/$1');
    $routes->post('pemesanan', 'Api\PemesananController::create');
    $routes->get('pemesanan/(:num)', 'Api\PemesananController::show/$1');
});

// Notifikasi Routes
$routes->get('notifikasi', 'NotifikasiController::index');
$routes->get('notifikasi/(:num)/read', 'NotifikasiController::markAsRead/$1');
$routes->get('notifikasi/read-all', 'NotifikasiController::markAllAsRead');

// Debug Routes - Untuk troubleshooting
$routes->get('debug-pemesanan', function() {
    if (!session()->get('logged_in')) {
        return "Silakan login terlebih dahulu";
    }

    $pemesananModel = new \App\Models\PemesananModel();
    $user_id = session()->get('user_id');
    $role = session()->get('role');
    
    echo "<h1>Debug Pemesanan User</h1>";
    echo "<p>User ID: " . $user_id . "</p>";
    echo "<p>Role: " . $role . "</p>";
    
    if ($role === 'penyewa') {
        $pemesanans = $pemesananModel->where('penyewa_id', $user_id)->findAll();
    } else {
        $pemesanans = $pemesananModel->findAll();
    }
    
    echo "<h3>Daftar Pemesanan:</h3>";
    if (empty($pemesanans)) {
        echo "<p>Tidak ada pemesanan</p>";
    } else {
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr style='background-color: #f8f9fa;'><th>ID</th><th>Kode Booking</th><th>Status</th><th>Total Biaya</th><th>Tanggal</th><th>Actions</th></tr>";
        foreach ($pemesanans as $p) {
            echo "<tr>";
            echo "<td>" . $p['id'] . "</td>";
            echo "<td>" . $p['kode_booking'] . "</td>";
            echo "<td>" . $p['status'] . "</td>";
            echo "<td>Rp " . number_format($p['total_biaya'], 0, ',', '.') . "</td>";
            echo "<td>" . date('d M Y', strtotime($p['created_at'])) . "</td>";
            echo "<td>";
            echo "<a href='/pemesanan/" . $p['id'] . "' target='_blank' style='margin-right: 10px;'>View</a>";
            if ($p['status'] == 'menunggu_pembayaran') {
                echo "<a href='/pembayaran/create/" . $p['id'] . "' target='_blank' style='color: green;'>Bayar</a>";
            }
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<hr>";
    echo "<h3>Quick Actions:</h3>";
    echo "<ul>";
    echo "<li><a href='/test-pemesanan-manual'>Test Buat Pemesanan Manual</a></li>";
    echo "<li><a href='/test-simple-pembayaran'>Test Form Pembayaran</a></li>";
    echo "<li><a href='/dashboard'>Kembali ke Dashboard</a></li>";
    echo "</ul>";
});

$routes->get('test-pemesanan-manual', function() {
    if (!session()->get('logged_in') || session()->get('role') !== 'penyewa') {
        return "Silakan login sebagai penyewa terlebih dahulu";
    }

    $kamarModel = new \App\Models\KamarModel();
    $kostModel = new \App\Models\KostModel();
    
    // Cari kamar yang tersedia dengan join ke tabel kosts
    $kamar = $kamarModel->select('kamars.*, kosts.nama_kost, kosts.alamat')
                       ->join('kosts', 'kosts.id = kamars.kost_id')
                       ->where('kamars.status', 'tersedia')
                       ->first();
    
    if (!$kamar) {
        return "Tidak ada kamar tersedia. Buat kamar terlebih dahulu melalui aplikasi.";
    }

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Test Pemesanan Manual</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body>
        <div class='container mt-5'>
            <h1>Test Pemesanan Manual</h1>
            <div class='alert alert-info'>
                <p><strong>Kamar ID:</strong> " . $kamar['id'] . "</p>
                <p><strong>Kamar:</strong> " . $kamar['nomor_kamar'] . " - " . ($kamar['nama_kost'] ?? 'Nama Kost') . "</p>
                <p><strong>Alamat:</strong> " . ($kamar['alamat'] ?? 'Alamat kost') . "</p>
                <p><strong>Harga:</strong> Rp " . number_format($kamar['harga_per_bulan'], 0, ',', '.') . "/bulan</p>
                <p><strong>Status:</strong> " . $kamar['status'] . "</p>
            </div>";
    
    echo "<form action='/pemesanan/create/" . $kamar['id'] . "' method='post'>";
    echo "<input type='hidden' name='" . csrf_token() . "' value='" . csrf_hash() . "' />";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Tanggal Masuk:</label>";
    echo "<input type='date' name='tanggal_masuk' class='form-control' value='" . date('Y-m-d', strtotime('+1 day')) . "' required>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Durasi Sewa (bulan):</label>";
    echo "<select name='durasi_sewa' class='form-control' required>";
    echo "<option value='1'>1 Bulan</option>";
    echo "<option value='3'>3 Bulan</option>";
    echo "<option value='6'>6 Bulan</option>";
    echo "<option value='12'>12 Bulan</option>";
    echo "</select>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Catatan:</label>";
    echo "<textarea name='catatan' class='form-control' rows='3'>Test pemesanan manual</textarea>";
    echo "</div>";
    echo "<button type='submit' class='btn btn-primary'>Buat Pemesanan</button>";
    echo "</form>";
    
    echo "<hr>";
    echo "<h3>Atau gunakan URL langsung:</h3>";
    echo "<a href='/pemesanan/create/" . $kamar['id'] . "' class='btn btn-outline-secondary' target='_blank'>Buka Form Pemesanan untuk Kamar " . $kamar['id'] . "</a>";
    
    echo "</div></body></html>";
});

$routes->get('test-simple-pembayaran', function() {
    if (!session()->get('logged_in') || session()->get('role') !== 'penyewa') {
        return "Silakan login sebagai penyewa terlebih dahulu";
    }

    $pemesananModel = new \App\Models\PemesananModel();
    $user_id = session()->get('user_id');
    
    // Cari pemesanan dengan status 'menunggu_pembayaran'
    $pemesanan = $pemesananModel->where('penyewa_id', $user_id)
                               ->where('status', 'menunggu_pembayaran')
                               ->first();
    
    if (!$pemesanan) {
        return "<div class='container mt-5'>
                <h1>Test Pembayaran</h1>
                <div class='alert alert-warning'>
                    <p>Tidak ada pemesanan dengan status 'menunggu_pembayaran'.</p>
                    <p>Buat pemesanan terlebih dahulu melalui:</p>
                    <ul>
                        <li><a href='/test-pemesanan-manual'>Test Pemesanan Manual</a></li>
                        <li><a href='/kost'>Cari Kost dan Buat Pemesanan</a></li>
                    </ul>
                </div>
            </div>";
    }

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Test Pembayaran</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body>
        <div class='container mt-5'>
            <h1>Test Pembayaran</h1>
            <div class='alert alert-info'>
                <p><strong>Pemesanan ID:</strong> " . $pemesanan['id'] . "</p>
                <p><strong>Kode Booking:</strong> " . $pemesanan['kode_booking'] . "</p>
                <p><strong>Total Biaya:</strong> Rp " . number_format($pemesanan['total_biaya'], 0, ',', '.') . "</p>
                <p><strong>Status:</strong> " . $pemesanan['status'] . "</p>
            </div>";

    echo "<form action='/pembayaran/create/" . $pemesanan['id'] . "' method='post' enctype='multipart/form-data'>";
    echo "<input type='hidden' name='" . csrf_token() . "' value='" . csrf_hash() . "' />";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Nominal Pembayaran</label>";
    echo "<input type='number' class='form-control' name='nominal_bayar' value='" . $pemesanan['total_biaya'] . "' required>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Tanggal Transfer</label>";
    echo "<input type='date' class='form-control' name='tanggal_transfer' value='" . date('Y-m-d') . "' required>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Bank Pengirim</label>";
    echo "<select class='form-control' name='bank_pengirim' required>";
    echo "<option value=''>Pilih Bank</option>";
    echo "<option value='BCA' selected>BCA</option>";
    echo "<option value='BRI'>BRI</option>";
    echo "<option value='BNI'>BNI</option>";
    echo "<option value='Mandiri'>Mandiri</option>";
    echo "</select>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Nama Pengirim</label>";
    echo "<input type='text' class='form-control' name='nama_pengirim' value='Test User' required>";
    echo "</div>";
    echo "<div class='mb-3'>";
    echo "<label class='form-label'>Bukti Transfer</label>";
    echo "<input type='file' class='form-control' name='bukti_transfer' required>";
    echo "<small class='form-text text-muted'>Upload gambar bukti transfer (JPG, PNG, max 2MB)</small>";
    echo "</div>";
    echo "<button type='submit' class='btn btn-success'>Submit Pembayaran</button>";
    echo "</form>";
    
    echo "<hr>";
    echo "<a href='/debug-pemesanan' class='btn btn-outline-primary'>Kembali ke Debug Pemesanan</a>";
    
    echo "</div></body></html>";
});

$routes->get('get-pemesanan-id', function() {
    if (!session()->get('logged_in')) {
        return "Silakan login terlebih dahulu";
    }

    $pemesananModel = new \App\Models\PemesananModel();
    $user_id = session()->get('user_id');
    $role = session()->get('role');
    
    echo "<h1>Cari ID Pemesanan yang Valid</h1>";
    
    if ($role === 'penyewa') {
        $pemesanans = $pemesananModel->where('penyewa_id', $user_id)->findAll();
    } else {
        $pemesanans = $pemesananModel->findAll();
    }
    
    if (empty($pemesanans)) {
        echo "<p>Tidak ada pemesanan ditemukan.</p>";
        echo "<p><a href='/test-pemesanan-manual'>Buat Pemesanan Baru</a></p>";
    } else {
        echo "<h3>Pemesanan yang Tersedia:</h3>";
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr style='background-color: #f8f9fa;'><th>ID</th><th>Kode Booking</th><th>Status</th><th>Total Biaya</th><th>Action</th></tr>";
        foreach ($pemesanans as $p) {
            echo "<tr>";
            echo "<td>" . $p['id'] . "</td>";
            echo "<td>" . $p['kode_booking'] . "</td>";
            echo "<td>" . $p['status'] . "</td>";
            echo "<td>Rp " . number_format($p['total_biaya'], 0, ',', '.') . "</td>";
            echo "<td>";
            if ($p['status'] == 'menunggu_pembayaran') {
                echo "<a href='/pembayaran/create/" . $p['id'] . "' style='color: green;'>Gunakan ID ini untuk Pembayaran</a>";
            } else {
                echo "Status: " . $p['status'];
            }
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
});

$routes->get('create-sample-data', function() {
    if (!session()->get('logged_in') || session()->get('role') !== 'pemilik_kost') {
        return "Silakan login sebagai pemilik kost terlebih dahulu";
    }

    $kostModel = new \App\Models\KostModel();
    $kamarModel = new \App\Models\KamarModel();
    
    // Cek apakah sudah ada kost
    $existingKost = $kostModel->where('pemilik_id', session()->get('user_id'))->first();
    
    if (!$existingKost) {
        // Buat sample kost
        $kostData = [
            'pemilik_id' => session()->get('user_id'),
            'nama_kost' => 'Kost Sample Bahagia',
            'alamat' => 'Jl. Sample No. 123, Mendalo',
            'kecamatan' => 'Mendalo',
            'deskripsi' => 'Kost sample untuk testing',
            'status' => 'active'
        ];
        
        $kostId = $kostModel->insert($kostData);
        echo "Kost sample berhasil dibuat dengan ID: " . $kostId . "<br>";
    } else {
        $kostId = $existingKost['id'];
        echo "Kost sudah ada dengan ID: " . $kostId . "<br>";
    }
    
    // Cek apakah sudah ada kamar
    $existingKamar = $kamarModel->where('kost_id', $kostId)->first();
    
    if (!$existingKamar) {
        // Buat sample kamar
        $kamarData = [
            'kost_id' => $kostId,
            'nomor_kamar' => 'A1',
            'harga_per_bulan' => 1500000,
            'luas_kamar' => '3x4 meter',
            'fasilitas' => 'Kamar mandi dalam, AC, WiFi, Lemari, Kasur',
            'status' => 'tersedia'
        ];
        
        $kamarId = $kamarModel->insert($kamarData);
        echo "Kamar sample berhasil dibuat dengan ID: " . $kamarId . "<br>";
    } else {
        echo "Kamar sudah ada dengan ID: " . $existingKamar['id'] . "<br>";
    }
    
    echo "<hr>";
    echo "<a href='/test-pemesanan-manual' class='btn btn-primary'>Test Pemesanan Manual</a>";
});

$routes->get('setup-data', function() {
    $db = \Config\Database::connect();
    
    echo "<h1>Setup Data Sample</h1>";
    
    try {
        // Reset auto increment
        $db->query('SET FOREIGN_KEY_CHECKS=0');
        $tables = ['users', 'kosts', 'kamars', 'pemesanans', 'pembayarans', 'notifikasis'];
        
        foreach ($tables as $table) {
            $db->query("TRUNCATE TABLE $table");
            echo "Table $table truncated<br>";
        }
        $db->query('SET FOREIGN_KEY_CHECKS=1');
        
        // Insert sample users
        $users = [
            [
                'nama_lengkap' => 'Admin Vibes Kost',
                'email' => 'admin@vibeskost.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Admin No. 1, Jambi'
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@pemilik.com', 
                'password' => password_hash('pemilik123', PASSWORD_DEFAULT),
                'role' => 'pemilik_kost',
                'no_hp' => '081234567891',
                'alamat' => 'Jl. Pemilik No. 1, Mendalo',
                'nama_bank' => 'BCA',
                'no_rekening' => '1234567890'
            ],
            [
                'nama_lengkap' => 'Sari Indah',
                'email' => 'sari@penyewa.com',
                'password' => password_hash('penyewa123', PASSWORD_DEFAULT),
                'role' => 'penyewa',
                'no_hp' => '081234567892',
                'alamat' => 'Jl. Penyewa No. 1, Sungai Duren'
            ]
        ];
        
        foreach ($users as $user) {
            $db->table('users')->insert($user);
            echo "User {$user['nama_lengkap']} created<br>";
        }
        
        // Get user IDs
        $pemilik = $db->table('users')->where('email', 'budi@pemilik.com')->get()->getRowArray();
        $penyewa = $db->table('users')->where('email', 'sari@penyewa.com')->get()->getRowArray();
        
        // Insert sample kost
        $kosts = [
            [
                'pemilik_id' => $pemilik['id'],
                'nama_kost' => 'Kost Putra Bahagia',
                'alamat' => 'Jl. Mendalo Darat No. 15',
                'kecamatan' => 'Mendalo',
                'deskripsi' => 'Kost putra yang nyaman dan strategis dekat kampus',
                'peraturan' => 'Dilarang membawa wanita, Dilarang merokok di dalam kamar',
                'status' => 'active'
            ],
            [
                'pemilik_id' => $pemilik['id'],
                'nama_kost' => 'Kost Putri Sejahtera', 
                'alamat' => 'Jl. Sungai Duren No. 25',
                'kecamatan' => 'Sungai Duren',
                'deskripsi' => 'Kost putri dengan keamanan 24 jam dan lingkungan yang asri',
                'peraturan' => 'Wajib lapor jika pulang larut, Dilarang menerima tamu di kamar',
                'status' => 'active'
            ]
        ];
        
        foreach ($kosts as $kost) {
            $db->table('kosts')->insert($kost);
            echo "Kost {$kost['nama_kost']} created<br>";
        }
        
        // Get kost IDs
        $kost1 = $db->table('kosts')->where('nama_kost', 'Kost Putra Bahagia')->get()->getRowArray();
        $kost2 = $db->table('kosts')->where('nama_kost', 'Kost Putri Sejahtera')->get()->getRowArray();
        
        // Insert sample kamar
        $kamars = [
            [
                'kost_id' => $kost1['id'],
                'nomor_kamar' => 'A1',
                'harga_per_bulan' => 1200000,
                'luas_kamar' => '3x4 meter',
                'fasilitas' => 'Kamar mandi dalam, AC, WiFi, Lemari, Kasur',
                'status' => 'tersedia'
            ],
            [
                'kost_id' => $kost1['id'],
                'nomor_kamar' => 'A2',
                'harga_per_bulan' => 1500000,
                'luas_kamar' => '4x4 meter', 
                'fasilitas' => 'Kamar mandi dalam, AC, WiFi, Lemari, Kasur, Meja belajar',
                'status' => 'tersedia'
            ],
            [
                'kost_id' => $kost2['id'],
                'nomor_kamar' => 'B1',
                'harga_per_bulan' => 1000000,
                'luas_kamar' => '3x3 meter',
                'fasilitas' => 'Kamar mandi dalam, Kipas angin, WiFi, Lemari, Kasur',
                'status' => 'tersedia'
            ]
        ];
        
        foreach ($kamars as $kamar) {
            $db->table('kamars')->insert($kamar);
            echo "Kamar {$kamar['nomor_kamar']} created<br>";
        }
        
        echo "<h2>Setup Berhasil!</h2>";
        echo "<p><strong>Login Info:</strong></p>";
        echo "<ul>";
        echo "<li>Admin: admin@vibeskost.com / admin123</li>";
        echo "<li>Pemilik: budi@pemilik.com / pemilik123</li>";
        echo "<li>Penyewa: sari@penyewa.com / penyewa123</li>";
        echo "</ul>";
        echo "<a href='/login' class='btn btn-primary'>Login Sekarang</a>";
        
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage();
    }
});