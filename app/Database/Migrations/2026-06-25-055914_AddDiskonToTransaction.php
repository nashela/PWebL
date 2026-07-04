<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDiskonToTransaction extends Migration
{
    public function up()
    {
        $fields = [
            'diskon_persen' => [
                'type'       => 'INT',
                'constraint' => 3,
                'default'    => 0,
                'after'      => 'total_harga'
            ],
            'total_diskon' => [
                'type'       => 'DOUBLE',
                'default'    => 0,
                'after'      => 'diskon_persen'
            ],
        ];
        // Menambahkan kolom ke tabel transaction
        $this->forge->addColumn('transaction', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', 'diskon_persen');
        $this->forge->dropColumn('transaction', 'total_diskon');
    }
}