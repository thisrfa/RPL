<?php

namespace App\Models;

use CodeIgniter\Model;

class PemesananModel extends Model
{
    protected $table            = 'pemesanans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_booking', 'penyewa_id', 'kamar_id', 'tanggal_masuk', 
        'durasi_sewa', 'total_biaya', 'status', 'catatan'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generateKodeBooking()
    {
        $prefix = 'VB';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return $prefix . $date . $random;
    }

    public function createPemesanan($data)
{
    // Generate kode booking unik
    do {
        $kode_booking = $this->generateKodeBooking();
    } while ($this->where('kode_booking', $kode_booking)->countAllResults() > 0);

    $data['kode_booking'] = $kode_booking;
    
    // Debug: Cek data yang akan disimpan
    log_message('info', 'Data pemesanan: ' . print_r($data, true));
    
    try {
        $result = $this->insert($data);
        
        if ($result) {
            $pemesanan_id = $this->getInsertID();
            log_message('info', 'Pemesanan berhasil dibuat dengan ID: ' . $pemesanan_id);
            return $pemesanan_id;
        } else {
            log_message('error', 'Gagal membuat pemesanan: ' . print_r($this->errors(), true));
            return false;
        }
    } catch (\Exception $e) {
        log_message('error', 'Error createPemesanan: ' . $e->getMessage());
        return false;
    }
}

    public function getPemesananDetail($pemesanan_id)
    {
        $builder = $this->db->table('pemesanans p');
        $builder->select('p.*, u.nama_lengkap as penyewa_nama, u.email as penyewa_email, 
                         k.nomor_kamar, k.harga_per_bulan, ko.nama_kost, ko.alamat, 
                         pem.nama_lengkap as pemilik_nama');
        $builder->join('users u', 'u.id = p.penyewa_id');
        $builder->join('kamars k', 'k.id = p.kamar_id');
        $builder->join('kosts ko', 'ko.id = k.kost_id');
        $builder->join('users pem', 'pem.id = ko.pemilik_id');
        $builder->where('p.id', $pemesanan_id);
        
        return $builder->get()->getRowArray();
    }

    public function getPemesananByPenyewa($penyewa_id)
    {
        $builder = $this->db->table('pemesanans p');
        $builder->select('p.*, k.nomor_kamar, ko.nama_kost');
        $builder->join('kamars k', 'k.id = p.kamar_id');
        $builder->join('kosts ko', 'ko.id = k.kost_id');
        $builder->where('p.penyewa_id', $penyewa_id);
        $builder->orderBy('p.created_at', 'DESC');
        
        return $builder->get()->getResultArray();
    }

    public function getPemesananByPemilik($pemilik_id)
    {
        $builder = $this->db->table('pemesanans p');
        $builder->select('p.*, u.nama_lengkap as penyewa_nama, k.nomor_kamar, ko.nama_kost');
        $builder->join('users u', 'u.id = p.penyewa_id');
        $builder->join('kamars k', 'k.id = p.kamar_id');
        $builder->join('kosts ko', 'ko.id = k.kost_id');
        $builder->where('ko.pemilik_id', $pemilik_id);
        $builder->orderBy('p.created_at', 'DESC');
        
        return $builder->get()->getResultArray();
    }

    public function hitungTotalBiaya($kamar_id, $durasi_sewa)
    {
        $kamarModel = new KamarModel();
        $kamar = $kamarModel->find($kamar_id);
        
        if ($kamar) {
            return $kamar['harga_per_bulan'] * $durasi_sewa;
        }
        return 0;
    }

    // Tambahkan method ini di PemesananModel
    public function getRiwayatPemesanan($penyewa_id)
    {
    return $this->where('penyewa_id', $penyewa_id)
        ->orderBy('created_at', 'DESC')
        ->findAll();
    }
}