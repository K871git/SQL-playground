<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQueryHistoryTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'sql_query' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'row_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'execution_time' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,4',
                'default'    => '0.0000',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['success', 'error'],
                'default'    => 'success',
            ],
            'error_message' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('query_history');
    }

    public function down(): void
    {
        $this->forge->dropTable('query_history');
    }
}
