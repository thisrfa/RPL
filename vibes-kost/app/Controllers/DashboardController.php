<?php

namespace App\Controllers;

use App\Models\KostModel;
use App\Models\KamarModel;
use App\Models\PemesananModel;
use App\Models\PembayaranModel;
use App\Models\NotifikasiModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    protected $kostModel;
    protected $kamarModel;
    protected $pemesananModel;
    protected $pembayaranModel;
    protected $notifikasiModel;
    protected $userModel;

    public function __construct()
    {
        $this->kostModel = new KostModel();
        $this->kamarModel = new KamarModel();
        $this->pemesananModel = new PemesananModel();
        $this->pembayaranModel = new PembayaranModel();
        $this->notifikasiModel = new NotifikasiModel();
        $this->userModel = new UserModel();
        
        helper(['form', 'number']);
    }

    public function index()
    {
        // Cek login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Dashboard - Vibes Kost',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        // Data berdasarkan role
        $role = session()->get('role');
        $user_id = session()->get('user_id');

        switch ($role) {
            case 'penyewa':
                $data['pemesanans'] = $this->pemesananModel->getPemesananByPenyewa($user_id);
                $data['notifikasis'] = $this->notifikasiModel->getNotifikasiByUser($user_id, true);
                return view('dashboard/penyewa', $data);

            case 'pemilik_kost':
                // Redirect ke dashboard pemilik khusus
                return redirect()->to('/pemilik/dashboard');

            case 'admin':
                // Redirect ke dashboard admin khusus
                return redirect()->to('/admin/dashboard');

            default:
                return redirect()->to('/login');
        }
    }
}