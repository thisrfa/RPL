<?php

namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\PemesananModel;
use App\Models\KamarModel;
use App\Models\NotifikasiModel;
use CodeIgniter\API\ResponseTrait;

class PembayaranController extends BaseController
{
    use ResponseTrait;

    protected $pembayaranModel;
    protected $pemesananModel;
    protected $kamarModel;
    protected $notifikasiModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
        $this->pemesananModel = new PemesananModel();
        $this->kamarModel = new KamarModel();
        $this->notifikasiModel = new NotifikasiModel();
        $this->pembayaranModel = new PembayaranModel();
        helper(['form', 'number', 'date']);
    }

   public function create($pemesanan_id)
{
    log_message('info', '=== PEMBAYARAN CREATE METHOD DIPANGGIL ===');
    log_message('info', 'Pemesanan ID: ' . $pemesanan_id);
    log_message('info', 'Request Method: ' . $this->request->getMethod());
    log_message('info', 'User ID: ' . session()->get('user_id'));
    log_message('info', 'Role: ' . session()->get('role'));

    // Cek login
    if (!session()->get('logged_in') || session()->get('role') !== 'penyewa') {
        log_message('warning', 'User tidak login atau bukan penyewa');
        return redirect()->to('/login')->with('error', 'Silakan login sebagai penyewa untuk mengupload pembayaran.');
    }

    $pemesanan = $this->pemesananModel->getPemesananDetail($pemesanan_id);
    
    // Validasi
    if (!$pemesanan) {
        log_message('error', 'Pemesanan tidak ditemukan: ' . $pemesanan_id);
        return redirect()->back()->with('error', 'Pemesanan tidak ditemukan');
    }

    if ($pemesanan['penyewa_id'] != session()->get('user_id')) {
        log_message('error', 'Akses ditolak untuk user: ' . session()->get('user_id'));
        return redirect()->back()->with('error', 'Akses ditolak');
    }

    log_message('info', 'Status pemesanan: ' . $pemesanan['status']);

    if ($this->request->getMethod() === 'POST') {
        log_message('info', '=== FORM SUBMITTED ===');
        log_message('info', 'POST Data: ' . print_r($this->request->getPost(), true));
        
        $rules = [
            'nominal_bayar' => 'required|numeric',
            'tanggal_transfer' => 'required|valid_date',
            'bank_pengirim' => 'required',
            'nama_pengirim' => 'required',
            'bukti_transfer' => 'uploaded[bukti_transfer]|max_size[bukti_transfer,2048]|is_image[bukti_transfer]'
        ];

        log_message('info', 'Validating form...');
        
        if ($this->validate($rules)) {
            log_message('info', 'Form validation SUCCESS');
            
            // Handle file upload bukti transfer
            $buktiTransfer = $this->request->getFile('bukti_transfer');
            log_message('info', 'File info: ' . ($buktiTransfer ? 'File object created' : 'No file object'));
            
            if ($buktiTransfer && $buktiTransfer->isValid()) {
                log_message('info', 'File is valid: ' . $buktiTransfer->getName());
                
                // Validasi file
                if ($buktiTransfer->getSize() > 2097152) {
                    log_message('error', 'File too large: ' . $buktiTransfer->getSize());
                    return redirect()->back()->with('error', 'Ukuran file maksimal 2MB');
                }

                $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!in_array($buktiTransfer->getMimeType(), $allowedTypes)) {
                    log_message('error', 'Invalid file type: ' . $buktiTransfer->getMimeType());
                    return redirect()->back()->with('error', 'Format file harus JPG, JPEG, atau PNG');
                }

                $newName = $buktiTransfer->getRandomName();
                
                // Pastikan folder uploads/bukti_bayar ada
                $uploadPath = ROOTPATH . 'public/uploads/bukti_bayar/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                    log_message('info', 'Created upload directory: ' . $uploadPath);
                }

                // Pindahkan file
                if ($buktiTransfer->move($uploadPath, $newName)) {
                    log_message('info', 'File berhasil diupload: ' . $newName);
                } else {
                    log_message('error', 'Gagal memindahkan file');
                    return redirect()->back()->with('error', 'Gagal mengupload bukti transfer');
                }
            } else {
                log_message('error', 'File tidak valid atau tidak diupload');
                return redirect()->back()->with('error', 'Bukti transfer harus diupload');
            }

            $pembayaranData = [
                'pemesanan_id' => $pemesanan_id,
                'nominal_bayar' => $this->request->getPost('nominal_bayar'),
                'bukti_transfer' => $newName,
                'tanggal_transfer' => $this->request->getPost('tanggal_transfer'),
                'bank_pengirim' => $this->request->getPost('bank_pengirim'),
                'nama_pengirim' => $this->request->getPost('nama_pengirim'),
                'status' => 'menunggu_verifikasi'
            ];

            log_message('info', 'Data pembayaran: ' . print_r($pembayaranData, true));

            $db = \Config\Database::connect();
            $db->transStart();

            try {
                // Simpan data pembayaran
                log_message('info', 'Menyimpan data pembayaran...');
                $pembayaranSaved = $this->pembayaranModel->save($pembayaranData);
                
                if (!$pembayaranSaved) {
                    $errors = $this->pembayaranModel->errors();
                    log_message('error', 'Gagal menyimpan pembayaran: ' . print_r($errors, true));
                    throw new \Exception('Gagal menyimpan data pembayaran: ' . print_r($errors, true));
                }
                
                $pembayaran_id = $this->pembayaranModel->getInsertID();
                log_message('info', 'Data pembayaran berhasil disimpan dengan ID: ' . $pembayaran_id);
                
                // Update status pemesanan
                log_message('info', 'Mengupdate status pemesanan...');
                $pemesananUpdated = $this->pemesananModel->update($pemesanan_id, [
                    'status' => 'menunggu_verifikasi'
                ]);

                if (!$pemesananUpdated) {
                    $errors = $this->pemesananModel->errors();
                    log_message('error', 'Gagal update pemesanan: ' . print_r($errors, true));
                    throw new \Exception('Gagal mengupdate status pemesanan: ' . print_r($errors, true));
                }
                
                log_message('info', 'Status pemesanan berhasil diupdate menjadi menunggu_verifikasi');

                $db->transComplete();

                if ($db->transStatus() === FALSE) {
                    throw new \Exception('Transaction failed');
                }

                log_message('info', '=== PEMBAYARAN BERHASIL ===');
                return redirect()->to('/dashboard')->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi.');

            } catch (\Exception $e) {
                $db->transRollback();
                // Hapus file yang sudah diupload jika gagal
                if (isset($newName) && file_exists($uploadPath . $newName)) {
                    unlink($uploadPath . $newName);
                }
                log_message('error', 'Error dalam transaction pembayaran: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Terjadi kesalahan saat mengupload bukti pembayaran: ' . $e->getMessage());
            }
        } else {
            $validationErrors = $this->validator->getErrors();
            log_message('error', 'Validation errors: ' . print_r($validationErrors, true));
            return redirect()->back()->with('errors', $validationErrors);
        }
    }

    log_message('info', 'Menampilkan form pembayaran');
    $data = [
        'title' => 'Upload Bukti Pembayaran - ' . $pemesanan['kode_booking'],
        'pemesanan' => $pemesanan,
        'bank_list' => ['BCA', 'BRI', 'BNI', 'Mandiri', 'BSI', 'Bank Jambi']
    ];

    return view('pembayaran/create', $data);
}

    public function verifikasi()
    {
        // Hanya pemilik kost dan admin yang bisa verifikasi
        $role = session()->get('role');
        if (!in_array($role, ['pemilik_kost', 'admin'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $pemilik_id = $role === 'pemilik_kost' ? session()->get('user_id') : null;
        $pembayarans = $this->pembayaranModel->getPembayaranMenungguVerifikasi($pemilik_id);

        $data = [
            'title' => 'Verifikasi Pembayaran - Vibes Kost',
            'pembayarans' => $pembayarans,
            'role' => $role
        ];

        return view('pembayaran/verifikasi', $data);
    }

    public function prosesVerifikasi($pembayaran_id)
    {
        if ($this->request->getMethod() === 'POST') {
            $action = $this->request->getPost('action');
            $alasan = $this->request->getPost('alasan_penolakan');

            $pembayaran = $this->pembayaranModel->getPembayaranWithDetail($pembayaran_id);
            
            // Validasi akses
            $role = session()->get('role');
            if ($role === 'pemilik_kost' && $pembayaran['pemilik_id'] != session()->get('user_id')) {
                return redirect()->back()->with('error', 'Akses ditolak');
            }

            $db = \Config\Database::connect();
            $db->transStart();

            try {
                $diterima = ($action === 'terima');
                
                // Verifikasi pembayaran
                $this->pembayaranModel->verifikasiPembayaran(
                    $pembayaran_id, 
                    session()->get('user_id'), 
                    $diterima, 
                    $alasan
                );

                if ($diterima) {
                    // Update status pemesanan menjadi "lunas"
                    $this->pemesananModel->update($pembayaran['pemesanan_id'], [
                        'status' => 'lunas'
                    ]);

                    // Update status kamar menjadi "akan ditempati"
                    $this->kamarModel->updateStatus($pembayaran['kamar_id'], 'akan_ditempati');

                    $pesan = 'Pembayaran diterima';
                } else {
                    // Update status pemesanan menjadi "ditolak"
                    $this->pemesananModel->update($pembayaran['pemesanan_id'], [
                        'status' => 'ditolak'
                    ]);

                    // Kembalikan status kamar menjadi "tersedia"
                    $this->kamarModel->updateStatus($pembayaran['kamar_id'], 'tersedia');

                    $pesan = 'Pembayaran ditolak';
                }

                // Kirim notifikasi ke penyewa
                $this->notifikasiModel->sendNotifikasiPembayaran(
                    $pembayaran['penyewa_id'],
                    $diterima ? 'diterima' : 'ditolak',
                    $pembayaran['pemesanan_id']
                );

                $db->transComplete();

                return redirect()->to('/pembayaran/verifikasi')->with('success', $pesan);

            } catch (\Exception $e) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Terjadi kesalahan saat memverifikasi pembayaran');
            }
        }

        return redirect()->back();
    }

    public function detail($pembayaran_id)
    {
        $pembayaran = $this->pembayaranModel->getPembayaranWithDetail($pembayaran_id);
        
        if (!$pembayaran) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan');
        }

        // Validasi akses
        $role = session()->get('role');
        $user_id = session()->get('user_id');
        
        if ($role === 'penyewa' && $pembayaran['penyewa_id'] != $user_id) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        if ($role === 'pemilik_kost' && $pembayaran['pemilik_id'] != $user_id) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Detail Pembayaran - ' . $pembayaran['kode_booking'],
            'pembayaran' => $pembayaran
        ];

        return view('pembayaran/detail', $data);
    }
}