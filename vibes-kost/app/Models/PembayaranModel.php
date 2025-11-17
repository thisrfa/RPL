<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayarans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pemesanan_id', 'nominal_bayar', 'bukti_transfer', 'tanggal_transfer',
        'bank_pengirim', 'nama_pengirim', 'status', 'alasan_penolakan', 'verified_by', 'verified_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getPembayaranWithDetail($id = null)
    {
        $builder = $this->db->table('pembayarans pb');
        $builder->select('pb.*, p.kode_booking, p.tanggal_masuk, p.durasi_sewa, p.total_biaya,
                         u.nama_lengkap as penyewa_nama, u.email as penyewa_email,
                         k.nomor_kamar, ko.nama_kost, ko.pemilik_id,
                         verifier.nama_lengkap as verifier_nama');
        $builder->join('pemesanans p', 'p.id = pb.pemesanan_id');
        $builder->join('users u', 'u.id = p.penyewa_id');
        $builder->join('kamars k', 'k.id = p.kamar_id');
        $builder->join('kosts ko', 'ko.id = k.kost_id');
        $builder->join('users verifier', 'verifier.id = pb.verified_by', 'left');
        
        if ($id) {
            $builder->where('pb.id', $id);
            return $builder->get()->getRowArray();
        }
        
        return $builder->get()->getResultArray();
    }

    public function getPembayaranMenungguVerifikasi($pemilik_id = null)
    {
        $builder = $this->db->table('pembayarans pb');
        $builder->select('pb.*, p.kode_booking, u.nama_lengkap as penyewa_nama, 
                         k.nomor_kamar, ko.nama_kost');
        $builder->join('pemesanans p', 'p.id = pb.pemesanan_id');
        $builder->join('users u', 'u.id = p.penyewa_id');
        $builder->join('kamars k', 'k.id = p.kamar_id');
        $builder->join('kosts ko', 'ko.id = k.kost_id');
        $builder->where('pb.status', 'menunggu_verifikasi');
        
        if ($pemilik_id) {
            $builder->where('ko.pemilik_id', $pemilik_id);
        }
        
        $builder->orderBy('pb.created_at', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    public function verifikasiPembayaran($pembayaran_id, $admin_id, $diterima = true, $alasan = null)
    {
        $data = [
            'status' => $diterima ? 'diterima' : 'ditolak',
            'verified_by' => $admin_id,
            'verified_at' => date('Y-m-d H:i:s')
        ];

        if (!$diterima && $alasan) {
            $data['alasan_penolakan'] = $alasan;
        }

        return $this->update($pembayaran_id, $data);
    }
}