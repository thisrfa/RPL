<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder');
        $this->call('KostSeeder');
        $this->call('KamarSeeder');
        $this->call('PemesananSeeder');
    }
}