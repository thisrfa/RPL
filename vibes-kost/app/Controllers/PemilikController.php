<?php

namespace App\Controllers;

use App\Models\KostModel;
use App\Models\PemesananModel;
use App\Models\PembayaranModel;
use App\Models\NotifikasiModel;
use App\Models\KamarModel;

class PemilikController extends BaseController
{
    protected $kostModel;
    protected $kamarModel;
    protected $pemesananModel;
    protected $pembayaranModel;
    protected $notifikasiModel;

    public function __construct()
    {
        $this->kostModel = new KostModel();
        $this->kamarModel = new KamarModel();
        $this->pemesananModel = new PemesananModel();
        $this->pembayaranModel = new PembayaranModel();
        $this->notifikasiModel = new NotifikasiModel();
        
        helper(['form', 'number']);
    }

    public function dashboard()
    {
        $pemilik_id = session()->get('user_id');

        // Hitung statistik
        $total_kost = $this->kostModel->where('pemilik_id', $pemilik_id)->countAllResults();
        $total_pemesanan = $this->pemesananModel->getPemesananByPemilik($pemilik_id);
        $pembayaran_menunggu = $this->pembayaranModel->getPembayaranMenungguVerifikasi($pemilik_id);
        
        // Hitung total kamar tersedia
        $total_kamar_tersedia = 0;
        $kosts = $this->kostModel->where('pemilik_id', $pemilik_id)->findAll();
        foreach ($kosts as $kost) {
            $kamar_tersedia = $this->kamarModel->where('kost_id', $kost['id'])
                                              ->where('status', 'tersedia')
                                              ->countAllResults();
            $total_kamar_tersedia += $kamar_tersedia;
        }

        $data = [
            'title' => 'Dashboard Pemilik Kost - Vibes Kost',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ],
            'total_kost' => $total_kost,
            'total_kamar_tersedia' => $total_kamar_tersedia,
            'total_pemesanan' => count($total_pemesanan),
            'pembayaran_menunggu' => $pembayaran_menunggu,
            'notifikasis' => $this->notifikasiModel->getNotifikasiByUser($pemilik_id, true)
        ];

        return view('dashboard/pemilik', $data);
    }

    public function kost()
    {
        $pemilik_id = session()->get('user_id');

        $data = [
            'title' => 'Kelola Kost - Vibes Kost',
            'kosts' => $this->kostModel->getKostByPemilik($pemilik_id)
        ];

        return view('pemilik/kost', $data);
    }

    public function pemesanan()
    {
        $pemilik_id = session()->get('user_id');

        $data = [
            'title' => 'Pemesanan - Vibes Kost',
            'pemesanans' => $this->pemesananModel->getPemesananByPemilik($pemilik_id)
        ];

        return view('pemilik/pemesanan', $data);
    }
}