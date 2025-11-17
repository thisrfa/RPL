<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\KostModel;

class KostSeeder extends Seeder
{
    public function run()
    {
        $kostModel = new KostModel();

        $kosts = [
            [
                'pemilik_id' => 2, // Budi Santoso
                'nama_kost' => 'Kost Putra Bahagia',
                'alamat' => 'Jl. Mendalo Darat No. 15',
                'kecamatan' => 'Mendalo',
                'deskripsi' => 'Kost putra yang nyaman dan strategis dekat kampus',
                'peraturan' => 'Dilarang membawa wanita, Dilarang merokok di dalam kamar',
                'status' => 'active'
            ],
            [
                'pemilik_id' => 2,
                'nama_kost' => 'Kost Putri Sejahtera',
                'alamat' => 'Jl. Sungai Duren No. 25',
                'kecamatan' => 'Sungai Duren',
                'deskripsi' => 'Kost putri dengan keamanan 24 jam dan lingkungan yang asri',
                'peraturan' => 'Wajib lapor jika pulang larut, Dilarang menerima tamu di kamar',
                'status' => 'active'
            ],
            [
                'pemilik_id' => 2,
                'nama_kost' => 'Kost Campur Harmoni',
                'alamat' => 'Jl. Pendidikan No. 10',
                'kecamatan' => 'Mendalo',
                'deskripsi' => 'Kost campur dengan fasilitas lengkap dan harga terjangkau',
                'peraturan' => 'Jam malam 22:00, Wajib menjaga kebersihan',
                'status' => 'active'
            ]
        ];

        foreach ($kosts as $kost) {
            $kostModel->save($kost);
        }

        echo "Kosts seeded successfully.\n";
    }
}