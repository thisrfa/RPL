<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKostsTable extends Migration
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
            'pemilik_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'nama_kost' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'alamat' => [
                'type' => 'TEXT'
            ],
            'kecamatan' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'latitude' => [
                'type' => 'DECIMAL',
                'constraint' => '10,8',
                'null' => true
            ],
            'longitude' => [
                'type' => 'DECIMAL',
                'constraint' => '11,8',
                'null' => true
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'peraturan' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active'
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
        $this->forge->addForeignKey('pemilik_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kosts');
    }

    public function down()
    {
        $this->forge->dropTable('kosts');
    }
}