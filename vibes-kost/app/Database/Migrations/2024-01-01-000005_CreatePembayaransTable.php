<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembayaransTable extends Migration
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
            'pemesanan_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'nominal_bayar' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2'
            ],
            'bukti_transfer' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'tanggal_transfer' => [
                'type' => 'DATE'
            ],
            'bank_pengirim' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'nama_pengirim' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['menunggu_verifikasi', 'diterima', 'ditolak'],
                'default' => 'menunggu_verifikasi'
            ],
            'alasan_penolakan' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'verified_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true
            ],
            'verified_at' => [
                'type' => 'DATETIME',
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
        $this->forge->addForeignKey('pemesanan_id', 'pemesanans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pembayarans');
    }

    public function down()
    {
        $this->forge->dropTable('pembayarans');
    }
}