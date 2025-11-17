<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKamarsTable extends Migration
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
            'kost_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'nomor_kamar' => [
                'type' => 'VARCHAR',
                'constraint' => 10
            ],
            'harga_per_bulan' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2'
            ],
            'luas_kamar' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true
            ],
            'fasilitas' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['tersedia', 'dipesan', 'ditempati', 'maintenance'],
                'default' => 'tersedia'
            ],
            'foto' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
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
        $this->forge->addForeignKey('kost_id', 'kosts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kamars');
    }

    public function down()
    {
        $this->forge->dropTable('kamars');
    }
}