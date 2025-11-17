<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $users = [
            [
                'nama_lengkap' => 'Admin Vibes Kost',
                'email' => 'admin@vibeskost.com',
                'password' => 'admin123',
                'role' => 'admin',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Admin No. 1, Jambi'
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@pemilik.com',
                'password' => 'pemilik123',
                'role' => 'pemilik_kost',
                'no_hp' => '081234567891',
                'alamat' => 'Jl. Pemilik No. 1, Mendalo',
                'nama_bank' => 'BCA',
                'no_rekening' => '1234567890'
            ],
            [
                'nama_lengkap' => 'Sari Indah',
                'email' => 'sari@penyewa.com',
                'password' => 'penyewa123',
                'role' => 'penyewa',
                'no_hp' => '081234567892',
                'alamat' => 'Jl. Penyewa No. 1, Sungai Duren'
            ],
            [
                'nama_lengkap' => 'Ahmad Fauzi',
                'email' => 'ahmad@penyewa.com',
                'password' => 'penyewa123',
                'role' => 'penyewa',
                'no_hp' => '081234567893',
                'alamat' => 'Jl. Mahasiswa No. 5, Mendalo'
            ]
        ];

        foreach ($users as $user) {
            $userModel->save($user);
        }

        echo "Users seeded successfully.\n";
    }
}