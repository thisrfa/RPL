<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table            = 'notifikasis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'judul', 'pesan', 'tipe', 'is_read', 'related_id'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function createNotifikasi($user_id, $judul, $pesan, $tipe = 'sistem', $related_id = null)
    {
        $data = [
            'user_id' => $user_id,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'related_id' => $related_id,
            'is_read' => false
        ];

        return $this->insert($data);
    }

    public function getNotifikasiByUser($user_id, $unread_only = false)
    {
        $builder = $this->where('user_id', $user_id);
        
        if ($unread_only) {
            $builder->where('is_read', false);
        }
        
        return $builder->orderBy('created_at', 'DESC')->findAll();
    }

    public function markAsRead($notifikasi_id)
    {
        return $this->update($notifikasi_id, ['is_read' => true]);
    }

    public function markAllAsRead($user_id)
    {
        return $this->where('user_id', $user_id)
                    ->where('is_read', false)
                    ->set(['is_read' => true])
                    ->update();
    }

    public function sendNotifikasiPemesanan($pemilik_id, $kost_nama, $pemesanan_id)
    {
        $judul = "Pemesanan Baru";
        $pesan = "Ada pemesanan baru untuk kost {$kost_nama}. Silakan verifikasi pembayaran.";
        
        return $this->createNotifikasi($pemilik_id, $judul, $pesan, 'pemesanan', $pemesanan_id);
    }

    public function sendNotifikasiPembayaran($penyewa_id, $status, $pemesanan_id)
    {
        $status_text = $status === 'diterima' ? 'diterima' : 'ditolak';
        $judul = "Status Pembayaran";
        $pesan = "Pembayaran Anda telah {$status_text}.";
        
        return $this->createNotifikasi($penyewa_id, $judul, $pesan, 'pembayaran', $pemesanan_id);
    }
}