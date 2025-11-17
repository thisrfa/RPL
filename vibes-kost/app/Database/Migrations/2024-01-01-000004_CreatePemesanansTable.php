<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePemesanansTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'kode_booking' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'unique' => true
            ],
            'penyewa_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'kamar_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'tanggal_masuk' => [
                'type' => 'DATE'
            ],
            'durasi_sewa' => [
                'type' => 'INT',
                'constraint' => 3,
                'comment' => 'Dalam bulan'
            ],
            'total_biaya' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2'
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['menunggu_pembayaran', 'menunggu_verifikasi', 'lunas', 'ditolak', 'dibatalkan'],
                'default' => 'menunggu_pembayaran'
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('penyewa_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kamar_id', 'kamars', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pemesanans');
    }

    public function down()
    {
        $this->forge->dropTable('pemesanans');
    }
}