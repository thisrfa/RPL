<?php

namespace App\Models;

use CodeIgniter\Model;

class KostModel extends Model
{
    protected $table            = 'kosts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pemilik_id', 'nama_kost', 'alamat', 'kecamatan', 'latitude', 
        'longitude', 'deskripsi', 'peraturan', 'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getKostWithPemilik($id = null)
    {
        $builder = $this->db->table('kosts k');
        $builder->select('k.*, u.nama_lengkap as pemilik_nama, u.no_hp as pemilik_hp');
        $builder->join('users u', 'u.id = k.pemilik_id');
        
        if ($id) {
            $builder->where('k.id', $id);
            return $builder->get()->getRowArray();
        }
        
        return $builder->get()->getResultArray();
    }

    public function searchKost($filters = [])
    {
        $builder = $this->db->table('kosts k');
        $builder->select('k.*, COUNT(km.id) as total_kamar, 
                         SUM(CASE WHEN km.status = "tersedia" THEN 1 ELSE 0 END) as kamar_tersedia');
        $builder->join('kamars km', 'km.kost_id = k.id', 'left');
        $builder->where('k.status', 'active');
        $builder->groupBy('k.id');

        // Filter lokasi
        if (!empty($filters['kecamatan'])) {
            $builder->like('k.kecamatan', $filters['kecamatan']);
        }

        // Filter harga
        if (!empty($filters['max_harga'])) {
            $builder->where('km.harga_per_bulan <=', $filters['max_harga']);
        }

        // Filter fasilitas
        if (!empty($filters['fasilitas'])) {
            $builder->like('km.fasilitas', $filters['fasilitas']);
        }

        return $builder->get()->getResultArray();
    }

    public function getKostByPemilik($pemilik_id)
    {
        return $this->where('pemilik_id', $pemilik_id)->findAll();
    }
}