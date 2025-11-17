<?php

namespace App\Models;

use CodeIgniter\Model;

class KamarModel extends Model
{
    protected $table            = 'kamars';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kost_id', 'nomor_kamar', 'harga_per_bulan', 'luas_kamar', 
        'fasilitas', 'deskripsi', 'status', 'foto'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

   public function getKamarWithKost($id = null)
{
    $builder = $this->db->table('kamars k');
    $builder->select('k.*, ko.nama_kost, ko.alamat, ko.kecamatan, u.nama_lengkap as pemilik_nama');
    $builder->join('kosts ko', 'ko.id = k.kost_id');
    $builder->join('users u', 'u.id = ko.pemilik_id');
    
    if ($id) {
        $builder->where('k.id', $id);
        return $builder->get()->getRowArray();
    }
    
    return $builder->get()->getResultArray();
}
    public function checkKetersediaan($kamar_id)
{
    $kamar = $this->find($kamar_id);
    
    if (!$kamar) {
        log_message('error', 'Kamar dengan ID ' . $kamar_id . ' tidak ditemukan');
        return false;
    }
    
    $tersedia = ($kamar['status'] === 'tersedia');
    
    log_message('info', 'Status kamar ' . $kamar_id . ': ' . $kamar['status'] . ' -> Tersedia: ' . ($tersedia ? 'Ya' : 'Tidak'));
    
    return $tersedia;
}

    public function updateStatus($kamar_id, $status)
{
    $allowed_status = ['tersedia', 'dipesan', 'ditempati', 'maintenance', 'akan_ditempati'];
    
    if (!in_array($status, $allowed_status)) {
        log_message('error', 'Status tidak valid: ' . $status);
        return false;
    }
    
    try {
        $result = $this->update($kamar_id, ['status' => $status]);
        
        if ($result) {
            log_message('info', 'Status kamar ' . $kamar_id . ' berhasil diupdate menjadi: ' . $status);
            return true;
        } else {
            log_message('error', 'Gagal update status kamar: ' . print_r($this->errors(), true));
            return false;
        }
    } catch (\Exception $e) {
        log_message('error', 'Error updateStatus: ' . $e->getMessage());
        return false;
    }
}

    public function getKamarTersediaByKost($kost_id)
    {
        return $this->where('kost_id', $kost_id)
                    ->where('status', 'tersedia')
                    ->findAll();
    }
}