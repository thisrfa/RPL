<?php

namespace App\Controllers;

use App\Models\PemesananModel;
use App\Models\KamarModel;
use App\Models\KostModel;
use App\Models\NotifikasiModel;
use CodeIgniter\API\ResponseTrait;

class PemesananController extends BaseController
{
    use ResponseTrait;

    protected $pemesananModel;
    protected $kamarModel;
    protected $kostModel;
    protected $notifikasiModel;

    public function __construct()
    {
        $this->pemesananModel = new PemesananModel();
        $this->kamarModel = new KamarModel();
        $this->kostModel = new KostModel();
        $this->notifikasiModel = new NotifikasiModel();
        helper(['form', 'number', 'date']);
    }

    public function create($kamar_id)
{
    log_message('info', '=== MEMULAI PROSES PEMESANAN ===');
    log_message('info', 'Kamar ID: ' . $kamar_id);
    log_message('info', 'User ID: ' . session()->get('user_id'));
    log_message('info', 'Role: ' . session()->get('role'));

    // Cek login
    if (!session()->get('logged_in') || session()->get('role') !== 'penyewa') {
        log_message('warning', 'User tidak login atau bukan penyewa');
        return redirect()->to('/login')->with('error', 'Silakan login sebagai penyewa untuk memesan kamar.');
    }

    // Cek ketersediaan kamar
    if (!$this->kamarModel->checkKetersediaan($kamar_id)) {
        log_message('error', 'Kamar tidak tersedia: ' . $kamar_id);
        return redirect()->back()->with('error', 'Kamar tidak tersedia');
    }

    if ($this->request->getMethod() === 'POST') {
        log_message('info', '=== FORM PEMESANAN DISUBMIT ===');
        log_message('info', 'POST Data: ' . print_r($this->request->getPost(), true));

        $rules = [
            'tanggal_masuk' => 'required|valid_date',
            'durasi_sewa' => 'required|integer|greater_than[0]',
            'catatan' => 'permit_empty'
        ];

        if ($this->validate($rules)) {
            $kamar = $this->kamarModel->find($kamar_id);
            
            if (!$kamar) {
                log_message('error', 'Data kamar tidak ditemukan: ' . $kamar_id);
                return redirect()->back()->with('error', 'Data kamar tidak ditemukan');
            }

            log_message('info', 'Data kamar ditemukan: ' . $kamar['nomor_kamar']);

            $total_biaya = $this->pemesananModel->hitungTotalBiaya($kamar_id, $this->request->getPost('durasi_sewa'));
            log_message('info', 'Total biaya dihitung: ' . $total_biaya);

            $pemesananData = [
                'penyewa_id' => session()->get('user_id'),
                'kamar_id' => $kamar_id,
                'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
                'durasi_sewa' => $this->request->getPost('durasi_sewa'),
                'total_biaya' => $total_biaya,
                'catatan' => $this->request->getPost('catatan'),
                'status' => 'menunggu_pembayaran'
            ];

            log_message('info', 'Data pemesanan: ' . print_r($pemesananData, true));

            // Mulai transaction
            $db = \Config\Database::connect();
            $db->transStart();

            try {
                // Create pemesanan
                log_message('info', 'Membuat data pemesanan...');
                $pemesanan_id = $this->pemesananModel->createPemesanan($pemesananData);
                
                if (!$pemesanan_id) {
                    $errors = $this->pemesananModel->errors();
                    log_message('error', 'Gagal membuat pemesanan: ' . print_r($errors, true));
                    throw new \Exception('Gagal membuat data pemesanan');
                }
                
                log_message('info', 'Pemesanan berhasil dibuat dengan ID: ' . $pemesanan_id);
                
                // Update status kamar menjadi "dipesan"
                log_message('info', 'Mengupdate status kamar...');
                $updateKamar = $this->kamarModel->updateStatus($kamar_id, 'dipesan');
                if (!$updateKamar) {
                    throw new \Exception('Gagal mengupdate status kamar');
                }
                
                log_message('info', 'Status kamar berhasil diupdate menjadi: dipesan');

                // Kirim notifikasi ke pemilik kost
                $kost = $this->kostModel->find($kamar['kost_id']);
                
                if ($kost) {
                    $this->notifikasiModel->sendNotifikasiPemesanan(
                        $kost['pemilik_id'],
                        $kost['nama_kost'],
                        $pemesanan_id
                    );
                    log_message('info', 'Notifikasi berhasil dikirim ke pemilik kost: ' . $kost['pemilik_id']);
                }

                $db->transComplete();

                if ($db->transStatus() === FALSE) {
                    throw new \Exception('Transaction failed');
                }

                log_message('info', '=== PEMESANAN BERHASIL ===');
                log_message('info', 'Redirect ke: /pemesanan/' . $pemesanan_id);

                return redirect()->to("/pemesanan/{$pemesanan_id}")->with('success', 'Pemesanan berhasil! Silakan lakukan pembayaran.');

            } catch (\Exception $e) {
                $db->transRollback();
                log_message('error', 'Error dalam transaction pemesanan: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pemesanan: ' . $e->getMessage());
            }
        } else {
            $errors = $this->validator->getErrors();
            log_message('error', 'Validation errors: ' . print_r($errors, true));
            return redirect()->back()->with('errors', $errors);
        }
    }

    $kamar = $this->kamarModel->getKamarWithKost($kamar_id);
    
    if (!$kamar) {
        return redirect()->back()->with('error', 'Data kamar tidak ditemukan');
    }

    $data = [
        'title' => 'Pesan Kamar - ' . $kamar['nomor_kamar'],
        'kamar' => $kamar,
        'min_date' => date('Y-m-d', strtotime('+1 day'))
    ];

    log_message('info', 'Menampilkan form pemesanan untuk kamar: ' . $kamar_id);
    return view('pemesanan/create', $data);
}

   public function show($pemesanan_id)
{
    if (!session()->get('logged_in')) {
        return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $pemesanan = $this->pemesananModel->getPemesananDetail($pemesanan_id);
    
    if (!$pemesanan) {
        log_message('error', 'Pemesanan tidak ditemukan: ' . $pemesanan_id);
        return redirect()->to('/dashboard')->with('error', 'Pemesanan tidak ditemukan.');
    }

    // Validasi akses
    $user_id = session()->get('user_id');
    $role = session()->get('role');
    
    log_message('info', 'User access - Role: ' . $role . ', User ID: ' . $user_id . ', Penyewa ID: ' . $pemesanan['penyewa_id']);
    
    if ($role === 'penyewa' && $pemesanan['penyewa_id'] != $user_id) {
        log_message('error', 'Akses ditolak untuk penyewa: ' . $user_id);
        return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki akses ke pemesanan ini.');
    }

    if ($role === 'pemilik_kost') {
        // Cek apakah pemilik kost memiliki kost ini
        $kamar = $this->kamarModel->find($pemesanan['kamar_id']);
        if (!$kamar) {
            return redirect()->to('/dashboard')->with('error', 'Data kamar tidak ditemukan.');
        }
        
        $kost = $this->kostModel->find($kamar['kost_id']);
        if (!$kost || $kost['pemilik_id'] != $user_id) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Anda bukan pemilik kost ini.');
        }
    }

    $data = [
        'title' => 'Detail Pemesanan - ' . $pemesanan['kode_booking'],
        'pemesanan' => $pemesanan
    ];

    log_message('info', 'Menampilkan detail pemesanan: ' . $pemesanan_id);
    return view('pemesanan/detail', $data);
}

    public function batalkan($pemesanan_id)
    {
        $pemesanan = $this->pemesananModel->find($pemesanan_id);
        
        if (!$pemesanan || $pemesanan['penyewa_id'] != session()->get('user_id')) {
            return redirect()->back()->with('error', 'Pemesanan tidak ditemukan');
        }

        if (!in_array($pemesanan['status'], ['menunggu_pembayaran', 'menunggu_verifikasi'])) {
            return redirect()->back()->with('error', 'Pemesanan tidak dapat dibatalkan');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Update status pemesanan
            $this->pemesananModel->update($pemesanan_id, ['status' => 'dibatalkan']);
            
            // Kembalikan status kamar menjadi "tersedia"
            $this->kamarModel->updateStatus($pemesanan['kamar_id'], 'tersedia');

            $db->transComplete();

            return redirect()->to('/dashboard')->with('success', 'Pemesanan berhasil dibatalkan');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membatalkan pemesanan');
        }
    }

    public function riwayat()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'penyewa') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Riwayat Pemesanan - Vibes Kost',
            'pemesanans' => $this->pemesananModel->getRiwayatPemesanan(session()->get('user_id'))
        ];

        return view('pemesanan/riwayat', $data);
    }
}